# NMG Forge Hermes Plugin

Install into a Hermes agent environment:

```bash
cd plugins/forge-hermes
pip install -e .
```

Set:

```env
FORGE_API_URL=http://127.0.0.1:8000/api
```

Provides Hermes-compatible kanban tools and slash commands that proxy to the Laravel agent API.
