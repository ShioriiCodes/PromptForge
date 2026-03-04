# PromptForge

AI-powered SaaS platform for generating content: blog posts, product descriptions, social media captions, marketing copy, and emails.

## Tech stack

- **Backend:** Laravel (latest)
- **Frontend:** Blade, TailwindCSS, Alpine.js
- **Database:** SQLite (default) / MySQL
- **Auth:** Laravel Breeze
- **AI:** OpenAI API

## Setup

1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set your database in `.env` (SQLite by default). For MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=promptforge
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Add your OpenAI API key:
   ```env
   OPENAI_API_KEY=sk-...
   ```

3. **Migrations**
   ```bash
   php artisan migrate
   ```

4. **Build assets**
   ```bash
   npm run dev
   ```
   In another terminal:
   ```bash
   php artisan serve
   ```
   Open http://localhost:8000 — register, then use Dashboard and AI Tools.

## Project structure (SaaS)

- **`app/Models`** — Eloquent models (User, Generation, Template).
- **`app/Services`** — `AIService`: wraps OpenAI client and `generate()`.
- **`app/Actions`** — `GenerateContentAction`: builds prompt, calls AI, saves generation.
- **`app/Repositories`** — `GenerationRepository`, `TemplateRepository`: query layer for dashboard and history.

Controllers stay thin; business logic lives in Services/Actions/Repositories for testability and scalability.

## Features

- **Dashboard** — Total generations, most used tool, generations by tool (bar), recent activity.
- **AI Tools** — Blog, Instagram captions, Product descriptions, Email writer. Each has topic, tone, length; optional template.
- **Generate** — POST `/generate` (JSON) calls OpenAI and saves to `generations`.
- **History** — Paginated list of past generations.
- **Templates** — CRUD prompt templates with placeholders `{topic}`, `{tone}`, `{length}`.

## OpenAI

Set `OPENAI_API_KEY` in `.env`. Optional: `OPENAI_MODEL` (default `gpt-4o-mini`), `OPENAI_MAX_TOKENS` (default `2048`).
