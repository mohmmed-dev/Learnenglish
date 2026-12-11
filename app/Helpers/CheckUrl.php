<?php

namespace App\Helpers;

class CheckUrl
{
    public static function getYoutubePlaylistID($url)
    {
        if (preg_match('/(?:list=)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        return false;
    }

    public static function getYoutubeVideoID($url)
    {
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e|embed)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            if (static::getYoutubePlaylistID($url)) {
                return false;
            }

            return $matches[1];
        }

        return false;
    }

    public static function urlCheck($url)
    {
        $playlistID = static::getYoutubePlaylistID($url);
        $videoID = static::getYoutubeVideoID($url);
        if (! empty($playlistID)) {
            return [
                'url' => $playlistID,
                'isVideo' => false,
            ];
        } elseif (! empty($videoID)) {
            return [
                'url' => $videoID,
                'isVideo' => true,
            ];
        } else {
            return ['url' => false,
                'isVideo' => false];
        }
    }
}
