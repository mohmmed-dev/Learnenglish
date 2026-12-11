<?php

namespace Tests\Unit;

use App\Services\YouTubeService;
use PHPUnit\Framework\TestCase;

class YouTubeServiceTest extends TestCase
{
    public function test_it_extracts_playlist_id_from_playlist_url(): void
    {
        $service = new YouTubeService;

        $this->assertSame('PL1234567890abcd', $service->extractPlaylistId('https://www.youtube.com/playlist?list=PL1234567890abcd'));
        $this->assertSame('PL1234567890abcd', $service->extractPlaylistId('https://www.youtube.com/watch?v=abc123DEF45&list=PL1234567890abcd&index=2'));
        $this->assertSame('PL1234567890abcd', $service->extractPlaylistId('PL1234567890abcd'));
        $this->assertNull($service->extractPlaylistId('https://www.youtube.com/watch?v=abc123DEF45'));
    }
}
