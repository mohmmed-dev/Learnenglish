<?php

namespace App\Services;

use Alaouy\Youtube\Facades\Youtube;

class YouTubeService
{
    /**
     * Extract video ID from a YouTube URL or return the ID as-is.
     */
    public function extractVideoId(string $urlOrId): ?string
    {
        $urlOrId = trim($urlOrId);

        // If it's already just an ID (11 characters)
        if (preg_match('/^[\w-]{11}$/', $urlOrId)) {
            return $urlOrId;
        }

        // Parse various YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $urlOrId, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Extract playlist ID from a YouTube playlist URL or return the ID as-is.
     */
    public function extractPlaylistId(string $urlOrId): ?string
    {
        $urlOrId = trim($urlOrId);

        if ($urlOrId === '') {
            return null;
        }

        // Common playlist IDs start with PL/UU/LL/FL/OLAK5uy etc.
        if (preg_match('/^[A-Za-z0-9_-]{10,}$/', $urlOrId) && ! preg_match('/^[\w-]{11}$/', $urlOrId)) {
            return $urlOrId;
        }

        $parts = parse_url($urlOrId);
        if (is_array($parts) && isset($parts['query'])) {
            parse_str($parts['query'], $query);
            $list = $query['list'] ?? null;
            if (is_string($list) && preg_match('/^[A-Za-z0-9_-]{10,}$/', $list)) {
                return $list;
            }
        }

        if (preg_match('/[?&]list=([A-Za-z0-9_-]{10,})/', $urlOrId, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Fetch video details from YouTube API.
     *
     * @return array{title: string, description: string, thumbnail: string, youtube_url: string, youtube_id: string, duration: string, duration_seconds: int, youtube_channel_id: string}|null
     */
    public function getVideoDetails(string $urlOrId): ?array
    {
        $videoId = $this->extractVideoId($urlOrId);

        if (! $videoId) {
            return null;
        }

        try {
            $video = Youtube::getVideoInfo($videoId, ['snippet', 'contentDetails']);

            if (! $video) {
                return null;
            }

            $snippet = $video->snippet;
            $thumbnails = $snippet->thumbnails;

            // Pick best thumbnail available
            $thumbnail = $thumbnails->maxres->url
                ?? $thumbnails->high->url
                ?? $thumbnails->medium->url
                ?? $thumbnails->default->url
                ?? '';

            $rawDuration = (string) ($video->contentDetails->duration ?? '');

            return [
                'title' => $snippet->title ?? '',
                'description' => $snippet->description ?? '',
                'thumbnail' => $thumbnail,
                'youtube_url' => "https://www.youtube.com/watch?v={$videoId}",
                'youtube_id' => $videoId,
                'duration' => $this->parseDuration($rawDuration),
                'duration_seconds' => $this->parseDurationSeconds($rawDuration),
                'youtube_channel_id' => (string) ($snippet->channelId ?? ''),
            ];
        } catch (\Exception $e) {
            report($e);

            return null;
        }
    }

    /**
     * Fetch all videos from a YouTube playlist.
     *
     * @return array{playlist_id:string,title:string,description:string,youtube_channel_id:string,items:array<int,array{title:string,description:string,thumbnail:string,youtube_url:string,youtube_id:string,duration:string,position:int}>}|null
     */
    public function getPlaylistVideos(string $urlOrId): ?array
    {
        $playlistId = $this->extractPlaylistId($urlOrId);

        if (! $playlistId) {
            return null;
        }

        try {
            $playlist = Youtube::getPlaylistById($playlistId);
            if (! $playlist) {
                return null;
            }

            $items = [];
            $pageToken = '';
            $seenVideoIds = [];

            do {
                $response = Youtube::getPlaylistItemsByPlaylistId($playlistId, $pageToken, 50);
                $results = $response['results'] ?? [];

                if (! is_array($results) || $results === []) {
                    break;
                }

                $videoIds = [];
                foreach ($results as $item) {
                    $videoId = $item->contentDetails->videoId ?? $item->snippet->resourceId->videoId ?? null;
                    if (! is_string($videoId) || $videoId === '' || isset($seenVideoIds[$videoId])) {
                        continue;
                    }

                    $seenVideoIds[$videoId] = true;
                    $videoIds[] = $videoId;
                }

                foreach ($this->getVideosDetailsByIds($videoIds) as $video) {
                    $items[] = $video;
                }

                $pageToken = $response['info']['nextPageToken'] ?? '';
            } while (is_string($pageToken) && $pageToken !== '');

            // Channel ID: prefer the playlist snippet, then fall back to the first video.
            $channelId = (string) ($playlist->snippet->channelId ?? '');
            if ($channelId === '') {
                foreach ($items as $item) {
                    if (! empty($item['youtube_channel_id'])) {
                        $channelId = (string) $item['youtube_channel_id'];

                        break;
                    }
                }
            }

            return [
                'playlist_id' => $playlistId,
                'title' => $playlist->snippet->title ?? '',
                'description' => $playlist->snippet->description ?? '',
                'youtube_channel_id' => $channelId,
                'items' => array_values($items),
            ];
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * @param  array<int, string>  $videoIds
     * @return array<int, array{title:string,description:string,thumbnail:string,youtube_url:string,youtube_id:string,duration:string,duration_seconds:int,youtube_channel_id:string,position:int}>
     */
    protected function getVideosDetailsByIds(array $videoIds): array
    {
        $videoIds = array_values(array_filter($videoIds, fn ($id) => is_string($id) && $id !== ''));
        if ($videoIds === []) {
            return [];
        }

        $detailsById = [];

        foreach (array_chunk($videoIds, 50) as $chunk) {
            $videos = Youtube::getVideoInfo($chunk, ['snippet', 'contentDetails']);
            if (! $videos) {
                continue;
            }

            // Package returns single object for one ID, array for multiple.
            if (! is_array($videos)) {
                $videos = [$videos];
            }

            foreach ($videos as $video) {
                $snippet = $video->snippet ?? null;
                $videoId = $video->id ?? null;
                if (! $snippet || ! is_string($videoId) || $videoId === '') {
                    continue;
                }

                $thumbnails = $snippet->thumbnails ?? null;
                $thumbnail = $thumbnails->maxres->url
                    ?? $thumbnails->high->url
                    ?? $thumbnails->medium->url
                    ?? $thumbnails->default->url
                    ?? '';

                $rawDuration = (string) ($video->contentDetails->duration ?? '');

                $detailsById[$videoId] = [
                    'title' => $snippet->title ?? '',
                    'description' => $snippet->description ?? '',
                    'thumbnail' => $thumbnail,
                    'youtube_url' => "https://www.youtube.com/watch?v={$videoId}",
                    'youtube_id' => $videoId,
                    'duration' => $this->parseDuration($rawDuration),
                    'duration_seconds' => $this->parseDurationSeconds($rawDuration),
                    'youtube_channel_id' => (string) ($snippet->channelId ?? ''),
                    'position' => 0,
                ];
            }
        }

        $details = [];
        foreach (array_values($videoIds) as $position => $videoId) {
            if (! isset($detailsById[$videoId])) {
                continue;
            }

            $item = $detailsById[$videoId];
            $item['position'] = $position;
            $details[] = $item;
        }

        return $details;
    }

    /**
     * Convert ISO 8601 duration to human-readable format.
     */
    protected function parseDuration(string $isoDuration): string
    {
        $totalSeconds = $this->parseDurationSeconds($isoDuration);
        $hours = intdiv($totalSeconds, 3600);
        $minutes = intdiv($totalSeconds % 3600, 60);
        $seconds = $totalSeconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    protected function parseDurationSeconds(string $isoDuration): int
    {
        if (empty($isoDuration)) {
            return 0;
        }

        try {
            $interval = new \DateInterval($isoDuration);

            return ($interval->d * 86400) + ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
        } catch (\Exception) {
            return 0;
        }
    }
}
