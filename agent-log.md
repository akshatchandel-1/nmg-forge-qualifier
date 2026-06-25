# Agent Log · NMG Forge 2 Edition 1

## Session Summary

Built the complete qualifier workspace from an empty repository.

## Completed

1. Installed PHP 8.3 and Composer locally on Windows
2. Scaffolded Laravel 12 backend with SQLite
3. Implemented Kanban domain:
   - Boards
   - Lists
   - Cards
   - Tags
   - Members
   - Due dates
4. Added REST API and agent API endpoints
5. Added AI provider services for Gemini, Groq, and Ollama
6. Added Slack digest and card event notifications
7. Scaffolded React + Vite frontend with drag-and-drop Kanban UI
8. Created OpenClaw plugin package
9. Created Hermes Python plugin package
10. Generated README, ARCHITECTURE, `.env.example`, and status-report skill

## Commands Run

```bash
winget install PHP.PHP.8.3
php composer-setup.php
php composer.phar create-project laravel/laravel backend "^12.0"
npm create vite@latest frontend -- --template react-ts
npm install
php artisan make:model ...
php artisan migrate --seed
npm run build
```

## Verification Complete · 2026-06-25

- Laravel backend running at `http://127.0.0.1:8000`
- React frontend running at `http://127.0.0.1:5173`
- Automated API check: **33/33 passed** via `php scripts/verify-api.php`
- Frontend production build: **pass**
- Git repository initialized and staged for GitHub publish
- Ollama not running; project configured for **Gemini** (`AI_PROVIDER=gemini`)
- AI routes return **503** until `GEMINI_API_KEY` or `GROQ_API_KEY` is supplied

See `VERIFICATION.md` for the full report.

## Blockers Requiring User Credentials

Stop here only for external secrets:

- `SLACK_WEBHOOK_URL`, `SLACK_BOT_TOKEN`, `SLACK_SIGNING_SECRET`
- `GEMINI_API_KEY`
- `GROQ_API_KEY`
- GitHub login for repo publishing
- Deployment credentials for Forge/production hosting

Local Ollama works without a key if the daemon is running at `OLLAMA_BASE_URL`.

## Next Steps For Demo

1. Copy `.env.example` to `backend/.env`
2. Add Slack webhook and preferred AI provider keys
3. Run backend and frontend dev servers
4. Enable OpenClaw/Hermes plugins against `FORGE_API_URL`
5. Use the Status Report skill for board snapshots during judging
