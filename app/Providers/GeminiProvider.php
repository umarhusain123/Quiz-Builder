<?php

require_once __DIR__ . '/../Interfaces/AIProviderInterface.php';
require_once __DIR__ . '/../Utils/Env.php';
require_once __DIR__ . '/../Utils/Logger.php';

class GeminiProvider implements AIProviderInterface
{
    private $apiKey;

    public function __construct()
    {
        Env::load();
        $this->apiKey = Env::get('GEMINI_API_KEY');
    }

    public function generateQuiz(string $topic, string $context): array
    {
        $prompt = "
        Create 5 multiple choice questions about $topic.

        Context:
        $context

        Return JSON format (valid JSON only, no Markdown):
        Each question must include an `explanation` field with a short 1-2 sentence explanation.
        [
          {
            question: '',
            options: {A:'',B:'',C:'',D:''},
            correctAnswer:'A',
            explanation: '' 
          }
        ]
        ";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=".$this->apiKey;

        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ];

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($response === false) {
            Logger::error('Gemini request failed', [
                'httpCode' => $httpCode,
                'curlError' => $curlError,
            ]);
            return [];
        }

        $result = json_decode($response, true);

        $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? "[]";

        // Gemini responses sometimes include extra text or a Markdown code block.
        // Since this method has a strict `: array` return type, always fall back to [].
        $text = is_string($text) ? trim($text) : "[]";

        $decoded = json_decode($text, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Attempt to extract the first JSON array block: [ ... ]
        if (preg_match('/\[[\s\S]*\]/', $text, $matches)) {
            $candidate = $matches[0];
            $decoded = json_decode($candidate, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        Logger::warn('Gemini decode failed', [
            'httpCode' => $httpCode,
            'jsonError' => json_last_error_msg(),
            'textSnippet' => substr($text, 0, 500),
        ]);
        return [];
    }
}