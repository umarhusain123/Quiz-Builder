<?php
function route($uri,$method){

    if($uri === '/' || $uri === ''){
        header('Content-Type: text/html; charset=utf-8');
        require __DIR__.'/view.php';
        return;
    }

    if($uri === '/generate-quiz'){
        if($method === 'POST'){
            require_once __DIR__ . '/app/Controllers/QuizController.php';
            $controller = new QuizController();
            $controller->generateQuiz();
            return;
        }
        http_response_code(405);
        echo "Method not allowed";
        return;
    }

    if($uri === '/submit-quiz'){
        if($method === 'POST'){
            require_once __DIR__ . '/app/Controllers/QuizController.php';
            $controller = new QuizController();
            $controller->submitQuiz();
            return;
        }
        http_response_code(405);
        echo "Method not allowed";
        return;
    }

    http_response_code(404);
    echo "Route not found";
}
