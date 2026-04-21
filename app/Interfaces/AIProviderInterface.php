
<?php
interface AIProviderInterface{
    public function generateQuiz(string $topic,string $context):array;
}
?>
