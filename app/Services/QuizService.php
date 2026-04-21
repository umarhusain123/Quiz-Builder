
<?php
require_once __DIR__ . '/../Interfaces/AIProviderInterface.php';
require_once __DIR__ . '/WikipediaService.php';

class QuizService{

    private $provider;
    private $wiki;

    public function __construct(AIProviderInterface $provider){
        $this->provider=$provider;
        $this->wiki=new WikipediaService();
    }

    public function createQuiz($topic){
        $context=$this->wiki->getSummary($topic);
        return $this->provider->generateQuiz($topic,$context);
    }

    public function calculateScore($questions,$answers){

        $score=0;

        foreach($questions as $i=>$q){
            if(isset($answers[$i]) && $answers[$i]===$q['correctAnswer']){
                $score++;
            }
        }

        return $score;
    }
}
?>
