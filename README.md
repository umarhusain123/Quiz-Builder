# AI-Powered Knowledge Quiz Builder

A web-based MVP that generates multiple-choice quizzes from a user-provided topic using an AI model, with optional retrieval (Wikipedia) for better factual accuracy and persistence of quiz results.

---

## Summary (per submission guidelines)

### System architecture and technical decisions

- **Stack:** PHP backend (XAMPP/Apache + PDO-backed DB), vanilla JavaScript frontend. No framework dependency to keep setup simple and the codebase easy to review.

- **Request flow:**
  1. User enters a topic on the single-page UI.
  2. Frontend `POST`s to `/generate-quiz` with `{ topic }`.
  3. **QuizController** receives the request, loads config via **Env**, and builds the pipeline:
     - **AIProviderFactory** instantiates the configured AI provider (OpenAI or Gemini).
     - **QuizService** fetches context from **WikipediaService** (Wikipedia REST API summary), then calls the provider’s `generateQuiz(topic, context)`.
  4. The AI returns 5 questions (4 options A–D, one correct answer, plus explanation per question). Response is parsed and returned as JSON.
  5. User answers in the browser and submits; frontend `POST`s to `/submit-quiz` with questions, answers, and topic.
  6. **QuizService** computes the score; **QuizRepository** persists the result to `quiz_history`; API returns `{ score }`.
  7. UI shows score (e.g. 3/5), correct answers, and explanations.

- **Design choices:**
  - **Provider abstraction:** `AIProviderInterface` + **AIProviderFactory** so OpenAI and Gemini are swappable via `.env` (`AI_PROVIDER=openai` or `gemini`) without changing app logic.
  - **Context injection:** Wikipedia summary is passed into the AI prompt to improve factual accuracy (bonus requirement).
  - **Persistence:** Quiz results (topic, score, total questions) are stored in MySQL for review/history (bonus).
  - **Flexible DB connection (Singleton):** `Database::connection()` centralizes a single PDO connection for the app. The DSN is built from `.env` (driver/host/port/db/charset) so the codebase is not hard-tied to MySQL and you don’t repeat connection strings across repositories.
  - **Operational logging:** A lightweight JSON-lines logger writes to `logs/app.log`. Global PHP error/exception handlers capture runtime failures, and the HTTP + AI layers log request/parse issues (with secret redaction) to make debugging easier.
  - **Explanations:** Prompts ask for an `explanation` per question; the UI can show why an answer is correct or incorrect (bonus).
  - **Routing:** Single `routes.php` with explicit `/`, `/generate-quiz`, `/submit-quiz`; `index.php` strips the project base path and delegates to `route($uri, $method)`.

- **Project layout:**
  - `index.php`, `routes.php`, `view.php` — entry, routing, and HTML.
  - `app/Controllers/QuizController.php` — HTTP handling and orchestration.
  - `app/Services/QuizService.php`, `app/Services/WikipediaService.php` — quiz logic and retrieval.
  - `app/Providers/OpenAIProvider.php`, `app/Providers/GeminiProvider.php` — AI integrations.
  - `app/Interfaces/AIProviderInterface.php`, `app/Factories/AIProviderFactory.php` — provider abstraction.
  - `app/Repositories/QuizRepository.php` — DB access for quiz history.
  - `app/Utils/Env.php`, `app/Utils/Database.php`, `app/Utils/HttpClient.php` — config, DB singleton, and HTTP.
  - `database/migrations.sql` — schema for `quiz_history`.

### AI tool(s) selected and reasoning

- **Primary option — Google Gemini (`gemini-flash-latest`):**
  - Default provider for this project; configured via `.env` (`AI_PROVIDER=gemini`).
  - Good quality + latency tradeoff for generating small, structured quizzes.
  - Handles occasional extra text/Markdown wrappers by extracting the first JSON array block (`[ ... ]`) and falling back to `[]` on parse failure.

- **Alternative — OpenAI (`gpt-4o-mini`):**
  - Kept as a swappable provider option to avoid dependency on a single vendor.
  - Strong instruction-following for “valid JSON only, no Markdown,” which reduces parsing edge cases.
  - Uses the same `AIProviderInterface`, so switching is only an env change.

- **Why retrieval (Wikipedia):**
  - Improves factual accuracy by grounding questions in a real summary of the topic (bonus requirement).
  - If the summary is missing or empty, the AI still generates from the topic alone, so the app remains usable.

---

## MVP requirements covered

| Requirement | Implementation |
|-------------|----------------|
| Web-based interface | Single page: `view.php` + `assets/app.js`; Apache serves the app. |
| User inputs a topic | Text input + “Generate quiz”; topic sent to `/generate-quiz`. |
| AI generates 5 MCQs, 4 options (A–D), one correct | Prompt + JSON parsing in OpenAI/Gemini providers; options and `correctAnswer` in response. |
| Display questions and allow selecting answers | Rendered in `#quiz`; radio-style selection; “Submit” sends answers to `/submit-quiz`. |
| After submit: show score and correct answers | API returns score; frontend shows “X/5 correct” and which answers were correct; explanations available in data. |

---

## Run locally (XAMPP)

1. Copy the project into `xampp/htdocs/` (e.g. as `ai_quiz_builder`).
2. Rename `.env.example` to `.env`.
3. Configure:
   - **OpenAI:** set `OPENAI_API_KEY` and `AI_PROVIDER=openai`.
   - **Gemini:** set `GEMINI_API_KEY` and `AI_PROVIDER=gemini`.
4. Create the database: `quiz_ai`.
5. Run the migration: execute `database/migrations.sql` (creates `quiz_history` table).
6. Start Apache and MySQL in XAMPP.
7. Open: `http://localhost/ai_quiz_builder` (adjust path if you used a different folder name).

---

## Environment variables (.env)

| Variable | Description |
|----------|-------------|
| `OPENAI_API_KEY` | Required when `AI_PROVIDER=openai`. |
| `GEMINI_API_KEY` | Required when `AI_PROVIDER=gemini`. |
| `AI_PROVIDER` | `openai` or `gemini`. |
| `TIMEZONE` | PHP timezone ID used by the app (default `UTC`). Example: `Asia/Kolkata`. |
| `LOG_LEVEL` | `debug`, `info` (default), `warn`, `error`. |
| `LOG_PATH` | Optional custom log file path (default: `logs/app.log`). |
| `DB_DRIVER` | DB driver for PDO DSN. Supported: `mysql` (default), `pgsql`, `sqlite`. |
| `DB_HOST` | DB host (used for `mysql`/`pgsql`). |
| `DB_PORT` | Optional DB port (used for `mysql`/`pgsql`). |
| `DB_NAME` | DB name (or for `sqlite`, can be a file path if `DB_PATH` is not set). |
| `DB_USER`, `DB_PASS` | DB credentials (used for `mysql`/`pgsql`). |
| `DB_CHARSET` | MySQL charset (default `utf8mb4`). |
| `DB_PATH` | SQLite database path (only used when `DB_DRIVER=sqlite`). |

---

*Built as a working prototype for the AI-Powered Knowledge Quiz Builder challenge. Architecture and tradeoffs are intended for discussion in a technical review.*
