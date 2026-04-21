<!DOCTYPE html>
<html>

<head>
    <title>AI Quiz Builder</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b1220;
            color: #e8eefc;
            margin: 0;
            padding: 24px;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
        }

        .card {
            background: #111b33;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }

        h2 {
            margin-top: 0;
        }

        input[type="text"] {
            width: 320px;
            max-width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.04);
            color: #e8eefc;
            outline: none;
        }

        button {
            padding: 10px 14px;
            border: 0;
            border-radius: 10px;
            background: #4f7cff;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #quiz h3,
        #results h3 {
            margin: 0 0 8px 0;
            font-size: 16px;
        }

        .question {
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.12);
        }

        .option {
            display: block;
            margin: 6px 0;
            cursor: pointer;
        }

        .muted {
            color: rgba(232, 238, 252, 0.75);
        }

        .message {
            padding: 10px 12px;
            border-radius: 10px;
            margin-top: 12px;
            display: none;
        }

        .message.error {
            background: rgba(255, 99, 71, 0.12);
            border: 1px solid rgba(255, 99, 71, 0.35);
        }

        .message.ok {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.35);
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .loaderBox {
            background: #0f1a35;
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 14px;
            padding: 22px 24px;
            text-align: center;
            min-width: 280px;
        }

        .spinner {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.18);
            border-top-color: #4f7cff;
            animation: spin 0.9s linear infinite;
            margin: 0 auto 10px auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .resultsHeader {
            display: flex;
            gap: 12px;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .pill {
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(79, 124, 255, 0.15);
            border: 1px solid rgba(79, 124, 255, 0.35);
            font-weight: 700;
        }

        .answerRow {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 6px 0 10px 0;
        }

        .tag {
            padding: 4px 8px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
        }

        .tag.correct {
            background: rgba(34, 197, 94, 0.14);
            border-color: rgba(34, 197, 94, 0.45);
        }

        .tag.wrong {
            background: rgba(255, 99, 71, 0.14);
            border-color: rgba(255, 99, 71, 0.45);
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>AI Quiz Builder</h2>

        <div class="card">
            <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                <input id="topic" type="text" placeholder="Enter topic">
                <button id="generateBtn" onclick="generateQuiz()">Generate Quiz</button>
                <button id="submitBtn" onclick="submitQuiz()" disabled>Submit</button>
            </div>
            <div id="quizMeta" class="muted" style="margin-top:10px;"></div>
            <div id="message" class="message error"></div>
        </div>

        <div id="quiz" class="card"></div>
        <div id="results" class="card" style="display:none;"></div>
    </div>

    <div id="loader" class="overlay" role="dialog" aria-modal="true">
        <div class="loaderBox">
            <div class="spinner"></div>
            <div id="loaderText" class="muted">Loading...</div>
        </div>
    </div>

    <script src="/ai_quiz_builder/assets/app.js"></script>

</body>

</html>