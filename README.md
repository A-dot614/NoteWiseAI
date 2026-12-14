# NoteWise — AI Notes Summarizer

An AI-based web application that helps students summarize lengthy study notes, save revision time, and spot important information — powered entirely by a custom TF-IDF natural-language processor written in PHP.

Paste your notes → the system runs TF-IDF → picks the most important sentences and extracts keywords → shows a short summary + keywords → choose the summary length and download the result.

## Features

1. **Notes input** — Large textarea with live word + character counter (min 50 words, max 20,000 characters).
2. **Summary length selector** — Short (~20%), Medium (~35%), Long (~50%) of sentences, with a minimum of 2 sentences.
3. **AJAX summarization** — "Summarize" via `fetch` (no page reload) with a loading spinner and error handling. Falls back to a normal form post when JavaScript is unavailable.
4. **Results section** —
   - Summary with sentences kept in their **original order**.
   - Top 8–12 keywords as badges, each with its TF-IDF score.
   - Stats: original words, summary words, compression %, reading time saved.
5. **Copy to clipboard** — One-click copy of the generated summary.
6. **Download results** — `.txt`, `.md`, and PDF (`barryvdh/laravel-dompdf`) downloads.
7. **History** — Authenticated users see their past summaries (title, date, length type), can view details, delete, and download again. Users only ever see their own summaries (policy enforced).
8. **Guest mode** — Summarize without logging in (result not saved). Logged-in users get history saved to SQLite.
9. **Responsive UI** — Tailwind CSS, dark mode toggle persisted in `localStorage`, empty states, landing section, and a "Try example" button with a sample study note.
10. **Rate limiting** — Throttled `/summarize` endpoint.

## Tech Stack

- **Backend:** Laravel (latest stable, PHP 8.3+)
- **Frontend:** Blade + HTML + Tailwind CSS (via Vite) + vanilla JavaScript (no React/Vue)
- **Database:** SQLite
- **AI / NLP:** Pure PHP custom TF-IDF service (`app/Services/Nlp/`) — no Python, no paid API
- **Auth:** Laravel Breeze (Blade stack)
- **Testing:** PHPUnit

## How the TF-IDF algorithm works

NoteWise treats every sentence as a "document" and the whole note as the corpus.

### Pipeline
1. `TextCleaner` — normalizes whitespace and line endings, strips junk/control characters, keeps sentence punctuation.
2. `SentenceTokenizer` — splits into sentences safely (handles `e.g.`, `Dr.`, `i.e.`, decimals like `3.14`, bullets, line breaks).
3. `WordTokenizer` — lowercases and extracts Unicode letters (`[\p{L}\p{M}]+`) so scripts like Urdu work later.
4. `StopWords` — language-specific stopword lists (`resources/nlp/stopwords/en.php`; drop in `ur.php` later).
5. `TfIdfCalculator` — computes TF-IDF per term per sentence.
6. `SentenceScorer` — scores each sentence (TF-IDF density + position/keyword/definition bonuses + length penalties).
7. `KeywordExtractor` — top terms by aggregate TF-IDF, with bigram detection (e.g. "machine learning").
8. `SummarizerService` — orchestrates everything and returns summary, keywords, stats, and sentence scores.

### Formulas

- **Term Frequency (normalized):**
  ```
  tf(t, d) = count(t in d) / total terms in d
  ```

- **Inverse Document Frequency (smoothed):**
  ```
  idf(t) = log((1 + N) / (1 + df(t))) + 1
  ```
  where `N` = number of sentences (documents) and `df(t)` = number of sentences containing term `t`.

- **TF-IDF:**
  ```
  tfidf(t, d) = tf(t, d) × idf(t)
  ```

A sentence's base score is the sum of its terms' TF-IDF divided by its length. Bonuses are applied for the first/last sentence, sentences containing top keywords, and definition-like phrases ("is defined as", "refers to", "means"). Short and very long sentences are penalized. The top-scoring sentences are selected and emitted in their original order.

## Setup (Ubuntu)

```bash
# 1. Clone / open the project
cd /path/to/NoteWise

# 2. Install PHP dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Database (SQLite)
touch database/database.sqlite
php artisan migrate --seed

# 5. Frontend
npm install
npm run dev        # for development (Vite)
# or
npm run build      # for production assets

# 6. Serve
php artisan serve

# Then visit http://localhost:8000
```

### Demo credentials (after seeding)

- Email: `demo@notewise.local`
- Password: `password`

The seeder creates three sample summaries so you can explore the history UI immediately.

## Screenshots

<!--
Add screenshots here:
1. Landing page + summarizer form
2. Summary result with keywords, stats, and download buttons
3. History page
4. Dark mode
-->

## Roadmap

See [`docs/ROADMAP.md`](docs/ROADMAP.md) for the planned extension points:
- PDF upload (`DocumentExtractorInterface`)
- Urdu language support (`ur.php` stopwords + RTL CSS)
- MCQ generation (`McqGeneratorInterface`)
- Flashcards (`FlashcardGeneratorInterface`)

Each is prepared as a swappable service contract so it can be added later without changing existing controllers.

## License

MIT
