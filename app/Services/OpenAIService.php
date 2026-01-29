<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAIService
{
    /**
     * Detect language from text
     */
    public function detectLanguage(string $text): string
    {
        // Simple language detection - check for Arabic characters
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return 'ar';
        }
        return 'en';
    }

    /**
     * Generate content as a platform consultant
     */
    public function generateConsultantResponse(string $request, string $platform, string $language = 'en'): array
    {
        $prompt = "You are an expert social media and marketing consultant specializing in {$platform}. " .
                  "A client has the following request: \"{$request}\". " .
                  "\n\nBased on your expertise, please provide:" .
                  "\n1. The optimized content for {$platform}." .
                  "\n2. 3-5 strategic suggestions to improve engagement or reach on {$platform}." .
                  "\n3. 3-5 topic or conversion suggestions related to this request." .
                  "\n4. Relevant keywords and tags." .
                  "\n\nRespond in " . ($language === 'ar' ? 'Arabic' : 'English') . " in JSON format with the following keys: " .
                  "'content', 'suggestions', 'topic_suggestions', 'keywords', 'tags'.";

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4-turbo-preview', // Using a newer model if available, or stick to gpt-4
            'messages' => [
                ['role' => 'system', 'content' => "You are a professional marketing consultant for {$platform}."],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
            'response_format' => ['type' => 'json_object'],
        ]);

        $data = json_decode($response->choices[0]->message->content, true);

        return [
            'content' => $data['content'] ?? '',
            'suggestions' => is_array($data['suggestions'] ?? null) ? implode("\n", $data['suggestions']) : ($data['suggestions'] ?? ''),
            'topic_suggestions' => is_array($data['topic_suggestions'] ?? null) ? implode("\n", $data['topic_suggestions']) : ($data['topic_suggestions'] ?? ''),
            'keywords' => $data['keywords'] ?? [],
            'tags' => $data['tags'] ?? [],
            'language' => $language,
        ];
    }

    /**
     * Generate social media post content
     */
    public function generatePostContent(string $request, string $platform, string $language = 'en'): array
    {
        $platformPrompts = [
            'facebook' => 'Create an engaging Facebook post',
            'twitter' => 'Create a concise Twitter/X post (max 280 characters)',
            'instagram' => 'Create an Instagram post with relevant hashtags',
            'linkedin' => 'Create a professional LinkedIn post',
            'snapchat' => 'Create a short, casual Snapchat story',
            'pinterest' => 'Create a Pinterest pin description',
            'tiktok' => 'Create a TikTok video caption',
            'mastodon' => 'Create a Mastodon post',
            'reddit' => 'Create a Reddit post',
            'tumblr' => 'Create a Tumblr post',
        ];

        $prompt = ($platformPrompts[$platform] ?? 'Create a social media post') . 
                  " based on the following request: {$request}. " .
                  "Make it engaging, relevant, and optimized for {$platform}. " .
                  ($language === 'ar' ? 'Respond in Arabic.' : 'Respond in English.');

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a social media content expert. Create engaging, platform-optimized content.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        $content = $response->choices[0]->message->content;

        // Generate suggestions
        $suggestions = $this->generateSuggestions($request, $platform, $language);

        return [
            'content' => $content,
            'suggestions' => $suggestions,
            'language' => $language,
        ];
    }

    /**
     * Generate SEO content
     */
    public function generateSEOContent(string $request, string $language = 'en'): array
    {
        $prompt = "Generate SEO-optimized content based on: {$request}. " .
                  "Provide: 1) A compelling title (max 60 characters), " .
                  "2) A meta description (max 160 characters), " .
                  "3) 5-10 relevant keywords, " .
                  "4) 5-10 relevant tags. " .
                  ($language === 'ar' ? 'Respond in Arabic in JSON format.' : 'Respond in English in JSON format.');

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => [
                ['role' => 'system', 'content' => 'You are an SEO expert. Provide structured SEO data in JSON format.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.5,
            'response_format' => ['type' => 'json_object'],
        ]);

        $data = json_decode($response->choices[0]->message->content, true);

        return [
            'title' => $data['title'] ?? '',
            'description' => $data['description'] ?? '',
            'keywords' => $data['keywords'] ?? [],
            'tags' => $data['tags'] ?? [],
            'language' => $language,
        ];
    }

    /**
     * Generate Google Ads content
     */
    public function generateGoogleAdsContent(string $request, string $language = 'en'): array
    {
        $prompt = "Generate Google Ads content based on: {$request}. " .
                  "Provide: 1) A short headline (max 30 characters), " .
                  "2) A long headline (max 90 characters), " .
                  "3) 10-15 relevant keywords, " .
                  "4) 5-10 tags, " .
                  "5) Conversion optimization suggestions, " .
                  "6) Topic suggestions for ad groups. " .
                  ($language === 'ar' ? 'Respond in Arabic in JSON format.' : 'Respond in English in JSON format.');

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a Google Ads expert. Provide structured ad content in JSON format.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.6,
            'response_format' => ['type' => 'json_object'],
        ]);

        $data = json_decode($response->choices[0]->message->content, true);

        return [
            'short_header' => $data['short_headline'] ?? '',
            'long_header' => $data['long_headline'] ?? '',
            'keywords' => $data['keywords'] ?? [],
            'tags' => $data['tags'] ?? [],
            'conversion_suggestions' => $data['conversion_suggestions'] ?? '',
            'topic_suggestions' => $data['topic_suggestions'] ?? '',
            'language' => $language,
        ];
    }

    /**
     * Generate content suggestions
     */
    private function generateSuggestions(string $request, string $platform, string $language): string
    {
        $prompt = "Provide 3-5 content suggestions for a {$platform} post based on: {$request}. " .
                  ($language === 'ar' ? 'Respond in Arabic.' : 'Respond in English.');

        $response = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.8,
        ]);

        return $response->choices[0]->message->content;
    }
}
