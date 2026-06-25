# NMG Forge 2 · Edition 1 Qualifier

Agentic Kanban platform for the NMG Forge qualifier stack:

- Laravel 12 + SQLite backend
- React + Vite frontend
- OpenClaw agent tools
- Hermes kanban adapter
- Slack notifications
- Gemini, Groq, and Ollama AI providers

## Features

- Boards, Lists, Cards
- Tags and Members
- Due dates with overdue highlighting
- Drag-and-drop card moves
- AI card summaries and board planning
- Agent API for OpenClaw and Hermes
- Slack digest notifications

## Quick Start

### 1. Backend

```bash
cd backend
cp ../.env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

API base URL: `http://127.0.0.1:8000/api`

### 2. Frontend

```bash
cd frontend
npm install
npm run dev
```

UI: `http://127.0.0.1:5173`

### 3. OpenClaw

```bash
cd openclaw-plugin
npm install
openclaw plugins install .
openclaw plugins enable nmg-forge-kanban
```

### 4. Hermes

```bash
cd plugins/forge-hermes
pip install -e .
```

## Environment Variables

Copy `.env.example` to `backend/.env` and fill in:

| Variable | Purpose |
| --- | --- |
| `GEMINI_API_KEY` | Google Gemini summaries and planning |
| `GROQ_API_KEY` | Groq LLM fallback |
| `OLLAMA_BASE_URL` | Local Ollama endpoint |
| `SLACK_WEBHOOK_URL` | Slack incoming webhook |
| `SLACK_BOT_TOKEN` | Optional Slack bot integration |
| `FORGE_API_TOKEN` | Optional API auth token |

## AI Provider Notes

Verified on **2026-06-25**:

- **Ollama** was not running locally during verification (`http://127.0.0.1:11434` unreachable).
- The project defaults to **`AI_PROVIDER=gemini`** in `backend/.env`.
- The React UI calls Gemini for card summaries when Ollama is unavailable.
- Cloud AI routes return **503** with a clear message until `GEMINI_API_KEY` or `GROQ_API_KEY` is set.
- To use Groq instead, set `AI_PROVIDER=groq` and add `GROQ_API_KEY`.

Slack and cloud AI keys are optional for local development. The app runs with SQLite seed data without them.

## API Highlights

- `GET /api/boards`
- `GET /api/boards/{id}`
- `POST /api/lists/{list}/cards`
- `GET /api/agent/boards/{id}/status-report`
- `POST /api/cards/{card}/ai/summarize`

See `ARCHITECTURE.md` for the full system map.

## Project Layout

```text
backend/              Laravel 12 API + SQLite
frontend/             React + Vite Kanban UI
openclaw-plugin/      OpenClaw tool adapter
plugins/forge-hermes/ Hermes kanban plugin
skills/status-report/ Cursor skill for board reports
```

## Verification

Run the automated API check:

```bash
php scripts/verify-api.php
```

See `VERIFICATION.md` for the latest full verification summary.

## Qualifier Notes

This repo implements the Edition 1 Kanban qualifier with multi-agent surfaces on one shared SQLite-backed runtime. Configure Slack, Gemini, Groq, or production deployment credentials when you are ready to demo live integrations.
