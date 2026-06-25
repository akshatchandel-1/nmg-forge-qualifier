---
name: status-report
description: Generate a structured Kanban board status report from the NMG Forge Laravel API. Use when the user asks for sprint status, board summaries, overdue cards, agent handoffs, or OpenClaw/Hermes board snapshots.
---

# Status Report

Generate a board status report from the NMG Forge Kanban API.

## When To Use

- User asks for sprint status, board health, or overdue cards
- OpenClaw or Hermes needs a handoff snapshot
- Slack digest prep before sending a webhook message

## Steps

1. Confirm the API is running at `FORGE_API_URL` (default `http://127.0.0.1:8000/api`).
2. List boards if the board id is unknown:

```bash
curl http://127.0.0.1:8000/api/agent/boards
```

3. Fetch the structured status report:

```bash
curl http://127.0.0.1:8000/api/agent/boards/{boardId}/status-report
```

4. Summarize the JSON into this format:

```markdown
# Board Status: {title}

## Summary
- Lists: {count}
- Cards: {count}
- Members: {count}
- Overdue: {count}

## By List
### {list title}
- {card title} · assignee · due date · tags

## Risks
- Call out overdue cards and blocked work

## Recommended Next Actions
- 3 concrete actions for the next agent or human operator
```

5. If the user wants Slack delivery and `SLACK_WEBHOOK_URL` is configured:

```bash
curl -X POST http://127.0.0.1:8000/api/boards/{boardId}/slack/digest
```

## Optional AI Enhancement

If an AI provider key or Ollama is configured, ask the backend to summarize a card or plan work:

```bash
curl -X POST http://127.0.0.1:8000/api/cards/{cardId}/ai/summarize \
  -H "Content-Type: application/json" \
  -d '{"provider":"gemini"}'
```

## Notes

- Do not invent board data; always read from the API.
- Treat missing Slack or AI credentials as optional gaps, not blockers for the report itself.
