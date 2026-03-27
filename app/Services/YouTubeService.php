<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeService
{
    protected string $apiKey;
    protected string $searchUrl  = 'https://www.googleapis.com/youtube/v3/search';
    protected string $playlistUrl = 'https://www.googleapis.com/youtube/v3/playlists';

    public function __construct()
    {
        $this->apiKey = config('services.youtube.key', env('YOUTUBE_API_KEY', ''));
    }

    /**
     * Search YouTube for playlists matching $query.
     *
     * @param  string  $query
     * @param  int     $maxResults
     * @return array<array{playlist_id:string,title:string,description:string,thumbnail:string,channel_name:string}>
     */
    public function searchPlaylists(string $query, int $maxResults = 2): array
    {
        if (empty($this->apiKey)) {
            Log::warning('YouTubeService: YOUTUBE_API_KEY is not set.');
            return [];
        }

        try {
            $response = Http::timeout(15)->get($this->searchUrl, [
                'part'       => 'snippet',
                'type'       => 'playlist',
                'q'          => $query,
                'maxResults' => $maxResults,
                'key'        => $this->apiKey,
            ]);

            if ($response->failed()) {
                Log::error('YouTubeService search HTTP error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return [];
            }

            $items    = $response->json('items', []);
            $playlists = [];

            foreach ($items as $item) {
                $playlistId = $item['id']['playlistId'] ?? null;
                if (! $playlistId) {
                    continue;
                }

                $snippet = $item['snippet'] ?? [];

                $playlists[] = [
                    'playlist_id'  => $playlistId,
                    'title'        => $snippet['title'] ?? 'Untitled',
                    'description'  => $snippet['description'] ?? '',
                    'thumbnail'    => $snippet['thumbnails']['high']['url']
                                   ?? $snippet['thumbnails']['medium']['url']
                                   ?? $snippet['thumbnails']['default']['url']
                                   ?? null,
                    'channel_name' => $snippet['channelTitle'] ?? '',
                ];
            }

            return $playlists;
        } catch (\Throwable $e) {
            Log::error('YouTubeService searchPlaylists exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch the video count (itemCount) for a playlist.
     *
     * @param  string  $playlistId
     * @return int
     */
    public function getPlaylistDetails(string $playlistId): int
    {
        if (empty($this->apiKey)) {
            return 0;
        }

        try {
            $response = Http::timeout(10)->get($this->playlistUrl, [
                'part' => 'snippet,contentDetails',
                'id'   => $playlistId,
                'key'  => $this->apiKey,
            ]);

            if ($response->failed()) {
                Log::error('YouTubeService details HTTP error', ['status' => $response->status()]);
                return 0;
            }

            $items = $response->json('items', []);

            return (int) ($items[0]['contentDetails']['itemCount'] ?? 0);
        } catch (\Throwable $e) {
            Log::error('YouTubeService getPlaylistDetails exception: ' . $e->getMessage());
            return 0;
        }
    }
}
