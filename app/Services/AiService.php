<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.openai.key', env('OPENAI_API_KEY', ''));
    }

    /**
     * Generate 10 course titles for a given category using OpenAI.
     *
     * @param  string  $category
     * @return array<string>
     */
    public function generateCourseTitles(string $category): array
    {
        if (empty($this->apiKey)) {
            Log::warning('AiService: OPENAI_API_KEY is not set. Returning fallback titles.');
            return $this->fallbackTitles($category);
        }

        try {
            $response = Http::timeout(30)
                ->withToken($this->apiKey)
                ->post($this->apiUrl, [
                    'model'       => 'gpt-3.5-turbo',
                    'temperature' => 0.7,
                    'messages'    => [
                        [
                            'role'    => 'system',
                            'content' => 'You are an educational content expert.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => "Generate 10 popular educational course titles for the category: {$category}. Return only a JSON array of strings with no extra text.",
                        ],
                    ],
                ]);

            if ($response->failed()) {
                Log::error('AiService HTTP error', ['status' => $response->status(), 'body' => $response->body()]);
                return $this->fallbackTitles($category);
            }

            $data    = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '[]';

            // Strip markdown code fences if present
            $content = preg_replace('/^```json\s*/i', '', trim($content));
            $content = preg_replace('/\s*```$/', '', $content);

            $titles = json_decode($content, true);

            if (! is_array($titles) || empty($titles)) {
                Log::warning('AiService: Could not parse JSON titles.', ['content' => $content]);
                return $this->fallbackTitles($category);
            }

            return array_values(array_filter(array_map('strval', $titles)));
        } catch (\Throwable $e) {
            Log::error('AiService exception: ' . $e->getMessage());
            return $this->fallbackTitles($category);
        }
    }

    /**
     * Fallback titles when API is unavailable.
     */
    protected function fallbackTitles(string $category): array
    {
        return [
            "{$category} for Beginners",
            "Complete {$category} Course",
            "Advanced {$category} Tutorial",
            "{$category} Masterclass",
            "Learn {$category} from Scratch",
            "{$category} Full Course",
            "{$category} Crash Course",
            "Professional {$category} Training",
            "{$category} Step by Step",
            "Ultimate {$category} Guide",
        ];
    }
}
