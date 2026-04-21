
<?php
require_once __DIR__ . '/../Factories/AIProviderFactory.php';
require_once __DIR__ . '/../Services/QuizService.php';
require_once __DIR__ . '/../Repositories/QuizRepository.php';
require_once __DIR__ . '/../Utils/Env.php';
require_once __DIR__ . '/../Utils/Logger.php';

class QuizController{

    private $service;

    public function __construct(){

        Env::load();

        $provider=AIProviderFactory::create(Env::get('AI_PROVIDER'));

        $this->service=new QuizService($provider);
    }

    public function generateQuiz(){
        try {
            $input=json_decode(file_get_contents("php://input"),true);
            $topic = is_array($input) ? ($input['topic'] ?? '') : '';
            $topic = is_string($topic) ? trim($topic) : '';

            if ($topic === '') {
                http_response_code(422);
                header("Content-Type: application/json; charset=utf-8");
                echo json_encode(['error' => 'topic is required']);
                return;
            }

            $quiz=$this->service->createQuiz($topic);

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode($quiz);
        } catch (Throwable $e) {
            Logger::exception($e, ['endpoint' => 'generate-quiz']);
            http_response_code(500);
            header("Content-Type: application/json; charset=utf-8");
            echo json_encode(['error' => 'Failed to generate quiz']);
        }
    }

    public function submitQuiz(){
        try {
            $input=json_decode(file_get_contents("php://input"),true);
            if (!is_array($input)) {
                http_response_code(400);
                header("Content-Type: application/json; charset=utf-8");
                echo json_encode(['error' => 'Invalid JSON body']);
                return;
            }

            $questions=$input['questions'] ?? [];
            $answers=$input['answers'] ?? [];
            $topic=$input['topic'] ?? '';

            if (!is_array($questions) || !is_array($answers)) {
                http_response_code(422);
                header("Content-Type: application/json; charset=utf-8");
                echo json_encode(['error' => 'questions and answers must be arrays']);
                return;
            }

            $topic = is_string($topic) ? trim($topic) : '';

            $score=$this->service->calculateScore($questions,$answers);

            $repo=new QuizRepository();
            $repo->saveResult($topic,$score,count($questions));

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode(["score"=>$score]);
        } catch (Throwable $e) {
            Logger::exception($e, ['endpoint' => 'submit-quiz']);
            http_response_code(500);
            header("Content-Type: application/json; charset=utf-8");
            echo json_encode(['error' => 'Failed to submit quiz']);
        }
    }
}
?>
