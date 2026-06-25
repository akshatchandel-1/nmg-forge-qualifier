# NMG Forge Kanban · OpenClaw Plugin

Connect OpenClaw agents to the Laravel Kanban API.

## Install

```bash
cd openclaw-plugin
npm install
openclaw plugins install .
openclaw plugins enable nmg-forge-kanban
```

## Environment

```env
FORGE_API_URL=http://127.0.0.1:8000/api
```

## Tools

- `forge_list_boards`
- `forge_show_board`
- `forge_create_card`
- `forge_move_card`
- `forge_status_report`

These map to `/api/agent/*` endpoints on the Laravel backend.
