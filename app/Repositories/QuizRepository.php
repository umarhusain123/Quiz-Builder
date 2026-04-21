
<?php
require_once __DIR__ . '/../Utils/Env.php';
require_once __DIR__ . '/../Utils/Database.php';

class QuizRepository{

    private $pdo;

    public function __construct(){
        $this->pdo = Database::connection();
    }

    public function saveResult($topic,$score,$total){

        $stmt=$this->pdo->prepare(
            "INSERT INTO quiz_history(topic,score,total_questions) VALUES(?,?,?)"
        );

        $stmt->execute([$topic,$score,$total]);
    }
}
?>
