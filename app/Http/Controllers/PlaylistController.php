<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Services\AiService;
use App\Services\YouTubeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function __construct(
        protected AiService      $aiService,
        protected YouTubeService $youTubeService,
    ) {}

    /**
     * Show the main page.
     */
    public function index(): View
    {
        $playlists          = Playlist::orderBy('category')->orderBy('created_at', 'desc')->get();
        $groupedPlaylists   = $playlists->groupBy('category');
        $categories         = $groupedPlaylists->keys()->sort()->values();

        return view('home', compact('groupedPlaylists', 'categories'));
    }

    /**
     * Fetch playlists for given categories via AI + YouTube.
     */
    public function fetch(Request $request): RedirectResponse
    {
        $request->validate([
            'categories' => ['required', 'string'],
        ]);

        $rawCategories = $request->input('categories', '');
        $categories    = collect(explode("\n", $rawCategories))
            ->map(fn ($c) => trim($c))
            ->filter(fn ($c) => $c !== '')
            ->unique()
            ->values()
            ->all();

        if (empty($categories)) {
            return redirect()->route('home')->with('error', 'الرجاء إدخال تصنيف واحد على الأقل.');
        }

        $totalSaved = 0;
        $errors     = [];

        foreach ($categories as $category) {
            try {
                $titles = $this->aiService->generateCourseTitles($category);

                foreach ($titles as $title) {
                    try {
                        $playlists = $this->youTubeService->searchPlaylists($title, 2);

                        foreach ($playlists as $playlistData) {
                            $videoCount = $this->youTubeService->getPlaylistDetails($playlistData['playlist_id']);

                            Playlist::updateOrCreate(
                                ['playlist_id' => $playlistData['playlist_id']],
                                [
                                    'title'        => $playlistData['title'],
                                    'description'  => $playlistData['description'],
                                    'thumbnail'    => $playlistData['thumbnail'],
                                    'channel_name' => $playlistData['channel_name'],
                                    'category'     => $category,
                                    'video_count'  => $videoCount,
                                ]
                            );

                            $totalSaved++;
                        }
                    } catch (\Throwable $e) {
                        Log::error("PlaylistController: Error fetching YouTube for title \"{$title}\": " . $e->getMessage());
                        $errors[] = "خطأ في جلب: {$title}";
                    }
                }
            } catch (\Throwable $e) {
                Log::error("PlaylistController: Error processing category \"{$category}\": " . $e->getMessage());
                $errors[] = "خطأ في تصنيف: {$category}";
            }
        }

        $message = "تم حفظ {$totalSaved} قائمة تشغيل بنجاح.";

        if (! empty($errors)) {
            $message .= ' بعض العناصر واجهت أخطاء.';
        }

        return redirect()->route('home')->with('success', $message);
    }
}
