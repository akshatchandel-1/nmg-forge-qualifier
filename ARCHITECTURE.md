# Architecture

## Overview

NMG Forge Kanban is a single-runtime Kanban system with three operator surfaces:

1. React web UI for humans
2. OpenClaw plugin for agent tooling
3. Hermes plugin for slash commands and worker tools

All surfaces call the same Laravel REST API backed by SQLite.

```mermaid
flowchart LR
  UI[React + Vite] --> API[Laravel 12 API]
  OC[OpenClaw Plugin] --> API
  HM[Hermes Plugin] --> API
  API --> DB[(SQLite)]
  API --> AI[Gemini / Groq / Ollama]
  API --> SL[Slack Webhook]
```

## Domain Model

| Entity | Relationships |
| --- | --- |
| Board | has many Lists, Tags; many-to-many Members |
| BoardList | belongs to Board; has many Cards |
| Card | belongs to List; optional assignee Member; many-to-many Tags; optional due_date |
| Tag | belongs to Board |
| Member | many-to-many Boards; has many assigned Cards |

Pivot tables:

- `board_member`
- `card_tag`

## Backend Layers

```text
routes/api.php
  -> Http/Controllers/Api/*
  -> Models/*
  -> Services/Ai/*
  -> Services/SlackNotifier.php
```

### Public UI routes

Standard REST resources for boards, lists, cards, tags, and members.

### Agent routes

`/api/agent/*` exposes stable tool contracts for OpenClaw and Hermes:

- manifest
- list/show boards
- create/move cards
- status report

### AI routes

`/api/ai/*` and card/board AI helpers route through `AiProviderManager`:

- Gemini via Google Generative Language API
- Groq via OpenAI-compatible chat completions
- Ollama via local `/api/generate`

Provider selection uses `AI_PROVIDER` with per-request override support.

### Slack routes

`SlackNotifier` sends card events and board digests through an incoming webhook when `SLACK_WEBHOOK_URL` is configured.

## Frontend

React SPA served by Vite on port `5173`. API requests proxy to Laravel on port `8000`.

Core UI capabilities:

- board picker and creation
- horizontal Kanban columns
- HTML5 drag-and-drop card moves
- due date badges with overdue styling
- tag chips and assignee labels
- AI summarize panel
- Slack digest and agent status report panel

## Integrations

### OpenClaw

`openclaw-plugin/index.js` registers five tools that map 1:1 to Laravel agent endpoints.

### Hermes

`plugins/forge-hermes/forge_hermes/plugin.py` exposes async kanban methods and slash command aliases compatible with Hermes worker flows.

### Slack

Optional webhook-based notifications. No Slack app credentials are required for local development unless you enable bot-level features later.

## Configuration

Shared config lives in `backend/config/forge.php` and root `.env.example`.

## Deployment Shape

Recommended local dev:

- Terminal 1: `php artisan serve`
- Terminal 2: `npm run dev`
- Optional: Ollama on `11434`
- Optional: OpenClaw / Hermes pointed at `FORGE_API_URL`

Production can front Laravel with Nginx or Laravel Forge and serve the Vite build as static assets or via the same host.

## Security Notes

- CORS is open for local dev
- `FORGE_API_TOKEN` is reserved for future authenticated agent calls
- Do not commit real API keys or Slack secrets
