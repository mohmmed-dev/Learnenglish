<?php

namespace App\Services;

/**
 * Strict transcript-driven listening quiz generator.
 *
 * Builds the quiz ONLY from the supplied transcript segments:
 * - HTML entities are decoded and displayed text is cleaned.
 * - Punctuation is normalized only when checking answers.
 * - Original word order is never altered for cloze / mcq.
 * - "select" mode uses strictly the requested target_items.
 * - "random" mode diversifies segments and never repeats a hidden word.
 * - Exact start / end timings from the transcript are preserved.
 */
class TranscriptQuizGenerator
{
    private const ALLOWED_TYPES = ['mcq', 'scramble', 'cloze'];

    /** @var array<string, true> */
    private const STOPWORDS = [
        'a' => true, 'an' => true, 'the' => true, 'and' => true, 'or' => true,
        'but' => true, 'of' => true, 'to' => true, 'in' => true, 'on' => true,
        'at' => true, 'for' => true, 'with' => true, 'by' => true, 'from' => true,
        'is' => true, 'am' => true, 'are' => true, 'was' => true, 'were' => true,
        'be' => true, 'been' => true, 'it' => true, 'its' => true, 'this' => true,
        'that' => true, 'these' => true, 'those' => true, 'i' => true, 'me' => true,
        'my' => true, 'you' => true, 'your' => true, 'he' => true, 'him' => true,
        'his' => true, 'she' => true, 'her' => true, 'we' => true, 'us' => true,
        'our' => true, 'they' => true, 'them' => true, 'their' => true, 'as' => true,
        'so' => true, 'if' => true, 'then' => true, 'than' => true, 'up' => true,
        'out' => true, 'no' => true, 'not' => true, 'yes' => true, 'do' => true,
        'does' => true, 'did' => true, 'have' => true, 'has' => true, 'had' => true,
        'will' => true, 'would' => true, 'can' => true, 'could' => true,
        'just' => true, 'very' => true, 'really' => true, 'about' => true,
        "i'm" => true, "i've" => true, "i'll" => true, "i'd" => true,
        "we're" => true, "we've" => true, "we'll" => true, "you're" => true,
        "you've" => true, "you'll" => true, "it's" => true, "that's" => true,
        "there's" => true, "here's" => true, "what's" => true, "who's" => true,
        "don't" => true, "doesn't" => true, "didn't" => true, "can't" => true,
        "won't" => true, "isn't" => true, "aren't" => true, "wasn't" => true,
        "couldn't" => true, "wouldn't" => true, "shouldn't" => true,
        "let's" => true, "they're" => true, "they've" => true, "he's" => true, "she's" => true,
    ];

    /**
     * Generate a strict JSON-ready quiz array from transcript input.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function generate(array $input): array
    {
        $mode = (($input['mode'] ?? 'random') === 'select') ? 'select' : 'random';
        $level = (($input['learner_level'] ?? 'beginner') === 'intermediate') ? 'intermediate' : 'beginner';

        $allowedTypes = array_values(array_unique(array_values(array_intersect(
            array_map('strval', (array) ($input['allowed_types'] ?? self::ALLOWED_TYPES)),
            self::ALLOWED_TYPES
        ))));
        if ($allowedTypes === []) {
            $allowedTypes = ['cloze'];
        }

        $transcript = self::normalizeTranscript((array) ($input['transcript'] ?? []));
        if ($transcript === []) {
            return self::result([], $mode);
        }

        $segments = $mode === 'select'
            ? self::selectSegments($transcript, $input['target_items'] ?? [])
            : self::randomSegments($transcript, (int) ($input['target_items'] ?? 5));

        // Vocabulary from the same transcript only: no invented words for distractors.
        $vocabulary = self::collectVocabulary($transcript);

        // Rotate allowed types so generated questions are varied.
        $typeOrder = $allowedTypes;
        shuffle($typeOrder);

        /** @var array<string, true> $usedHiddenWords */
        $usedHiddenWords = [];
        /** @var array<string, true> $usedSentences */
        $usedSentences = [];
        $questions = [];

        foreach ($segments as $segment) {
            $sentenceKey = self::normalizeForCheck($segment['text']);
            if ($sentenceKey === '') {
                continue;
            }

            $buildingTypes = $typeOrder;
            // Start with a different type for each segment.
            $rotation = count($questions) % max(1, count($buildingTypes));
            if ($rotation > 0) {
                $buildingTypes = array_merge(array_slice($buildingTypes, $rotation), array_slice($buildingTypes, 0, $rotation));
            }

            $built = null;
            foreach ($buildingTypes as $type) {
                $built = match ($type) {
                    'mcq' => self::buildMcq($segment, $vocabulary, $usedHiddenWords, $level),
                    'scramble' => self::buildScramble($segment, $usedSentences),
                    'cloze' => self::buildCloze($segment, $usedHiddenWords, $level),
                    default => null,
                };

                if ($built !== null) {
                    break;
                }
            }

            if ($built === null) {
                continue;
            }

            $built['question_id'] = 'q' . (count($questions) + 1);
            $built['source_segment_id'] = $segment['id'];
            $built['start'] = $segment['start'];
            $built['end'] = $segment['end'];
            $built['explanation_short'] = self::explanation($built);
            $built['feedback'] = self::feedback($built['type']);

            // Keep only the fields allowed by the strict schema.
            $questions[] = [
                'question_id' => $built['question_id'],
                'source_segment_id' => $built['source_segment_id'],
                'start' => $built['start'],
                'end' => $built['end'],
                'type' => $built['type'],
                'prompt_masked' => $built['prompt_masked'],
                ...(isset($built['options']) ? ['options' => $built['options']] : []),
                ...(isset($built['tokens']) ? ['tokens' => $built['tokens']] : []),
                'correct_answer' => $built['correct_answer'],
                'explanation_short' => $built['explanation_short'],
                'feedback' => $built['feedback'],
            ];

            if (isset($built['hidden_word'])) {
                $usedHiddenWords[self::normalizeForCheck($built['hidden_word'])] = true;
            } else {
                $usedSentences[$sentenceKey] = true;
            }
        }

        return self::result($questions, $mode);
    }

    /**
     * Decode HTML entities, clean display text, and expose exact numeric timings.
     *
     * @param  array<int, mixed>  $rows
     * @return array<int, array{id: int|string, start: float, end: float, text: string}>
     */
    public static function normalizeTranscript(array $rows): array
    {
        $segments = [];
        foreach (array_values($rows) as $index => $row) {
            if (! is_array($row)) {
                continue;
            }
            $text = self::cleanText((string) ($row['text'] ?? $row['t'] ?? ''));
            if ($text === '') {
                continue;
            }

            $segments[] = [
                'id' => $row['id'] ?? ($index + 1),
                'start' => self::toSeconds($row['start'] ?? $row['s'] ?? 0),
                'end' => self::toSeconds($row['end'] ?? $row['e'] ?? 0),
                'text' => $text,
            ];
        }

        return $segments;
    }

    /**
     * Decode HTML entities, strip YouTube non-speech sound cues (e.g. [Music], (laughs), ♪, >>),
     * and normalize whitespace. Returns '' when nothing spoken remains (caller drops the line).
     */
    public static function cleanText(string $text): string
    {
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace(
            ["\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{2013}", "\u{2014}", "\u{00A0}"],
            ["'", "'", '"', '"', '-', '-', ' '],
            $text
        );

        // Non-speech sound descriptions in brackets/parentheses added by YouTube / SDH captions:
        // [Music], [Applause], [موسيقى], (laughs), (upbeat music)... (pure numeric tags like [1] kept).
        $text = preg_replace('/\[(?!\d+\])[^\[\]]*\]/u', ' ', $text) ?? $text;
        $text = preg_replace('/\((?!\d+\))[^()]*\)/u', ' ', $text) ?? $text;

        // Speaker-change chevrons (>>) and musical notes (♪ ♫ ♩ ♬ ...).
        $text = preg_replace('/>{2,}/u', ' ', $text) ?? $text;
        $text = preg_replace('/[\x{2669}-\x{266F}\x{1D100}-\x{1D1FF}]/u', ' ', $text) ?? $text;

        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+([.,!?;:])/u', '$1', $text) ?? $text;
        $text = trim($text);

        // A caption row with no spoken words/numbers left (e.g. was only "[Music]") has no learning value.
        if ($text === '' || ! preg_match('/[\p{L}\p{N}]/u', $text)) {
            return '';
        }

        return $text;
    }

    /** Normalize punctuation/case ONLY when comparing answers. */
    public static function normalizeForCheck(string $value): string
    {
        $value = self::cleanText(mb_strtolower($value, 'UTF-8'));
        $value = str_replace(["’", '`'], "'", $value);
        $value = preg_replace('/[^\p{L}\p{N}\s\']/u', ' ', $value) ?? $value;
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return trim($value);
    }

    /** Convert numeric seconds or "mm:ss.mmm" timestamps into exact seconds. */
    public static function toSeconds(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        $string = trim((string) $value);
        if ($string === '') {
            return 0.0;
        }
        if (str_contains($string, ':')) {
            $parts = array_map('floatval', explode(':', $string));
            $seconds = 0.0;
            foreach ($parts as $part) {
                $seconds = $seconds * 60 + $part;
            }

            return $seconds;
        }

        return (float) $string;
    }

    /**
     * @param  array<int, array{id: int|string, start: float, end: float, text: string}>  $transcript
     * @return array<int, array{id: int|string, start: float, end: float, text: string}>
     */
    private static function selectSegments(array $transcript, mixed $targetItems): array
    {
        $targets = is_array($targetItems) ? $targetItems : array_filter(array_map('trim', explode(',', (string) $targetItems)));
        if ($targets === []) {
            return [];
        }

        $byId = [];
        foreach ($transcript as $segment) {
            $byId[(string) $segment['id']] = $segment;
        }

        $selected = [];
        $seen = [];
        foreach ($targets as $target) {
            $key = is_array($target) ? (string) ($target['id'] ?? '') : (string) $target;
            if ($key === '' || ! isset($byId[$key])) {
                continue;
            }
            $segment = $byId[$key];
            $fingerprint = (string) $segment['id'];
            if (isset($seen[$fingerprint])) {
                continue;
            }
            $seen[$fingerprint] = true;
            $selected[] = $segment;
        }

        return $selected;
    }

    /**
     * @param  array<int, array{id: int|string, start: float, end: float, text: string}>  $transcript
     * @return array<int, array{id: int|string, start: float, end: float, text: string}>
     */
    private static function randomSegments(array $transcript, int $count): array
    {
        $total = count($transcript);
        $count = max(0, min($count, 30, $total));
        if ($count === 0) {
            return [];
        }

        // Stratified spread across the lesson, shuffled within each slice for diversity.
        $bucketCount = min($count, $total);
        $size = (int) ceil($total / $bucketCount);
        $buckets = array_chunk($transcript, max(1, $size));
        foreach ($buckets as &$bucket) {
            shuffle($bucket);
        }
        unset($bucket);

        $picked = [];
        foreach ($buckets as $bucket) {
            if (count($picked) >= $count) {
                break;
            }
            $picked[] = array_shift($bucket);
        }

        $remaining = [];
        foreach ($buckets as $bucket) {
            foreach ($bucket as $segment) {
                $remaining[] = $segment;
            }
        }
        shuffle($remaining);
        while (count($picked) < $count && $remaining !== []) {
            $picked[] = array_shift($remaining);
        }

        shuffle($picked);

        return $picked;
    }

    /**
     * @param  array<int, array{id: int|string, start: float, end: float, text: string}>  $transcript
     * @return array<string, string>  normalized word => display word
     */
    private static function collectVocabulary(array $transcript): array
    {
        $vocabulary = [];
        foreach ($transcript as $segment) {
            foreach (preg_split('/\s+/u', $segment['text']) ?: [] as $token) {
                $parts = self::splitToken($token);
                if ($parts['core'] === '' || mb_strlen($parts['core'], 'UTF-8') < 3) {
                    continue;
                }
                $normalized = self::normalizeForCheck($parts['core']);
                if ($normalized === '' || isset(self::STOPWORDS[$normalized])) {
                    continue;
                }
                if (! isset($vocabulary[$normalized])) {
                    $vocabulary[$normalized] = $parts['core'];
                }
            }
        }

        return $vocabulary;
    }

    /**
     * @param  array<string, true>  $usedHiddenWords
     * @return array<string, mixed>|null
     */
    private static function buildCloze(array $segment, array &$usedHiddenWords, string $level): ?array
    {
        $chosen = self::chooseHiddenWord($segment['text'], $usedHiddenWords, $level);
        if ($chosen === null) {
            return null;
        }

        return [
            'type' => 'cloze',
            'prompt_masked' => $chosen['masked'],
            'correct_answer' => $chosen['core'],
            'hidden_word' => $chosen['core'],
        ];
    }

    /**
     * @param  array<string, string>  $vocabulary
     * @param  array<string, true>  $usedHiddenWords
     * @return array<string, mixed>|null
     */
    private static function buildMcq(array $segment, array $vocabulary, array &$usedHiddenWords, string $level): ?array
    {
        $chosen = self::chooseHiddenWord($segment['text'], $usedHiddenWords, $level);
        if ($chosen === null) {
            return null;
        }

        $answerKey = self::normalizeForCheck($chosen['core']);
        $distractors = [];
        foreach ($vocabulary as $key => $word) {
            if ($key === $answerKey) {
                continue;
            }
            $distractors[] = $word;
        }
        if (count($distractors) < 1) {
            return null;
        }

        shuffle($distractors);
        $options = array_slice($distractors, 0, 3);
        $options[] = $chosen['core'];
        shuffle($options);

        return [
            'type' => 'mcq',
            'prompt_masked' => $chosen['masked'],
            'options' => $options,
            'correct_answer' => $chosen['core'],
            'hidden_word' => $chosen['core'],
        ];
    }

    /**
     * @param  array<string, true>  $usedSentences
     * @return array<string, mixed>|null
     */
    private static function buildScramble(array $segment, array &$usedSentences): ?array
    {
        $tokens = preg_split('/\s+/u', $segment['text']) ?: [];
        if (count($tokens) < 4) {
            return null;
        }

        $original = implode(' ', $tokens);
        if (isset($usedSentences[self::normalizeForCheck($original)])) {
            return null;
        }

        $shuffled = $tokens;
        for ($attempt = 0; $attempt < 8; $attempt++) {
            shuffle($shuffled);
            if (implode(' ', $shuffled) !== $original) {
                break;
            }
        }
        if (implode(' ', $shuffled) === $original) {
            return null;
        }

        return [
            'type' => 'scramble',
            'prompt_masked' => implode(' ', $shuffled),
            'tokens' => $shuffled,
            'correct_answer' => $original,
        ];
    }

    /**
     * Pick a content word from the sentence and mask it WITHOUT changing word order.
     *
     * @param  array<string, true>  $usedHiddenWords
     * @return array{masked: string, core: string}|null
     */
    private static function chooseHiddenWord(string $sentence, array &$usedHiddenWords, string $level): ?array
    {
        $rawTokens = preg_split('/\s+/u', $sentence) ?: [];
        $candidates = [];
        foreach ($rawTokens as $index => $token) {
            $parts = self::splitToken($token);
            $core = $parts['core'];
            if ($core === '' || ! preg_match('/^[\p{L}][\p{L}\']*$/u', $core)) {
                continue;
            }
            $len = mb_strlen($core, 'UTF-8');
            if ($len < 3 || ($level === 'intermediate' && $len < 4)) {
                continue;
            }
            $key = self::normalizeForCheck($core);
            if ($key === '' || isset(self::STOPWORDS[$key]) || isset($usedHiddenWords[$key])) {
                continue;
            }
            $candidates[] = [
                'index' => $index,
                'core' => $core,
                'leading' => $parts['leading'],
                'trailing' => $parts['trailing'],
                'weight' => $level === 'intermediate' ? $len : max(1, 7 - abs($len - 5)),
            ];
        }

        if ($candidates === []) {
            return null;
        }

        // Weighted random pick: richer words for intermediate, natural length for beginner.
        $totalWeight = array_sum(array_column($candidates, 'weight'));
        $pick = mt_rand(1, (int) max(1, $totalWeight));
        $chosen = $candidates[0];
        foreach ($candidates as $candidate) {
            $pick -= $candidate['weight'];
            if ($pick <= 0) {
                $chosen = $candidate;
                break;
            }
        }

        $maskedTokens = $rawTokens;
        $maskedTokens[$chosen['index']] = $chosen['leading'] . '___' . $chosen['trailing'];

        return [
            'masked' => implode(' ', $maskedTokens),
            'core' => $chosen['core'],
        ];
    }

    /** @return array{leading: string, core: string, trailing: string} */
    private static function splitToken(string $token): array
    {
        if (! preg_match('/^([^\p{L}\p{N}]*)([\p{L}\p{N}][\p{L}\p{N}\']*)([^\p{L}\p{N}]*)$/u', $token, $matches)) {
            return ['leading' => '', 'core' => '', 'trailing' => ''];
        }

        return [
            'leading' => $matches[1],
            'core' => rtrim($matches[2], "'"),
            'trailing' => rtrim($matches[3], "'") . (str_ends_with($matches[2], "'") ? "'" : ''),
        ];
    }

    /** @param  array<string, mixed>  $question */
    private static function explanation(array $question): string
    {
        $answer = $question['correct_answer'];
        $english = match ($question['type']) {
            'mcq' => "The word '{$answer}' matches what was spoken and fits the grammar here.",
            'scramble' => "The original transcript order is '{$answer}'; this order keeps the sentence grammatical.",
            default => "The missing word is '{$answer}', exactly as heard in this segment.",
        };

        $simplified = __('quiz_explanation_' . $question['type'], ['answer' => $answer]);

        return $english . ' | ' . $simplified;
    }

    /** @return array{on_correct: string, on_wrong: string} */
    private static function feedback(string $type): array
    {
        return [
            'on_correct' => $type === 'scramble'
                ? __('quiz_feedback_correct_order')
                : __('quiz_feedback_correct_word'),
            'on_wrong' => match ($type) {
                'mcq' => __('quiz_feedback_wrong_form'),
                'scramble' => __('quiz_feedback_wrong_order'),
                default => __('quiz_feedback_wrong_spelling'),
            },
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @return array<string, mixed>
     */
    private static function result(array $questions, string $mode): array
    {
        $progress = [
            'total' => count($questions),
            'current_index' => 0,
            'correct_count' => 0,
            'streak' => 0,
            'percent' => 0,
        ];

        return [
            'mode' => $mode,
            'progress_schema' => $progress,
            'progress' => $progress,
            'questions' => $questions,
            'completion_messages' => [
                'high' => __('quiz_completion_high'),
                'mid' => __('quiz_completion_mid'),
                'low' => __('quiz_completion_low'),
            ],
        ];
    }
}
