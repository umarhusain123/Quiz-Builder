
<?php
require_once __DIR__ . '/../Interfaces/AIProviderInterface.php';
require_once __DIR__ . '/../Utils/HttpClient.php';
require_once __DIR__ . '/../Utils/Env.php';
require_once __DIR__ . '/../Utils/Logger.php';

class OpenAIProvider implements AIProviderInterface{

    private $key;

    public function __construct(){
        Env::load();
        $this->key=Env::get('OPENAI_API_KEY');
    }

    public function generateQuiz(string $topic,string $context):array{

        $prompt="Using context create 5 MCQ questions about $topic.
        Context:$context
        Each question must include an `explanation` field with a short 1-2 sentence explanation.
        Return JSON array with question, options A-D, correctAnswer, and explanation. Output valid JSON only (no Markdown).";

        $data=[
            "model"=>"gpt-5-nano",
            "input"=>$prompt
        ];

        $headers=[
            "Content-Type: application/json",
            "Authorization: Bearer ".$this->key
        ];

        $response=HttpClient::post(
            "https://api.openai.com/v1/responses",
            $data,$headers
        );
        if ($response === false) {
            Logger::error('OpenAI request failed');
            return [];
        }
        $result=json_decode($response,true);
        $content = is_array($result) ? ($result["choices"][0]["message"]["content"] ?? "[]") : "[]";
        $content = is_string($content) ? trim($content) : "[]";

        $decoded = json_decode($content,true);
        if(is_array($decoded)){
            return $decoded;
        }

        // If the model returns extra text around JSON, extract the first JSON array block.
        if(preg_match('/\[[\s\S]*\]/', $content, $matches)){
            $candidate = $matches[0];
            $decoded = json_decode($candidate,true);
            if(is_array($decoded)){
                return $decoded;
            }
        }

        Logger::warn('OpenAI decode failed', [
            'jsonError' => json_last_error_msg(),
            'textSnippet' => substr($content, 0, 500),
        ]);
        return [];
    }
}
?>
