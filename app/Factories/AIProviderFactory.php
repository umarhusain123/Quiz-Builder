
<?php
require_once __DIR__ . '/../Providers/OpenAIProvider.php';
require_once __DIR__ . '/../Providers/GeminiProvider.php';

class AIProviderFactory{

    public static function create($provider){

        switch($provider){
            case 'openai':
                return new OpenAIProvider();
            case 'gemini':
                return new GeminiProvider();
            default:
                throw new Exception("Unsupported provider");
        }
    }
}
?>
