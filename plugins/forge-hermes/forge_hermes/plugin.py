"""Hermes adapter for NMG Forge Kanban."""

from __future__ import annotations

import os
from typing import Any

import httpx


class ForgeKanbanPlugin:
    id = "nmg-forge-kanban"
    name = "NMG Forge Kanban"
    description = "Hermes kanban_* style tools backed by the Laravel Forge API."

    def __init__(self) -> None:
        self.base_url = os.getenv("FORGE_API_URL", "http://127.0.0.1:8000/api").rstrip("/")

    async def _get(self, path: str) -> Any:
        async with httpx.AsyncClient(timeout=30.0) as client:
            response = await client.get(f"{self.base_url}{path}")
            response.raise_for_status()
            return response.json()["data"]

    async def _post(self, path: str, payload: dict[str, Any]) -> Any:
        async with httpx.AsyncClient(timeout=30.0) as client:
            response = await client.post(f"{self.base_url}{path}", json=payload)
            response.raise_for_status()
            return response.json()["data"]

    async def _patch(self, path: str, payload: dict[str, Any]) -> Any:
        async with httpx.AsyncClient(timeout=30.0) as client:
            response = await client.patch(f"{self.base_url}{path}", json=payload)
            response.raise_for_status()
            return response.json()["data"]

    async def kanban_list(self) -> Any:
        return await self._get("/agent/boards")

    async def kanban_show(self, board_id: int) -> Any:
        return await self._get(f"/agent/boards/{board_id}")

    async def kanban_create(self, board_list_id: int, title: str, **kwargs: Any) -> Any:
        payload = {"board_list_id": board_list_id, "title": title, **kwargs}
        return await self._post("/agent/cards", payload)

    async def kanban_complete(self, card_id: int, board_list_id: int) -> Any:
        return await self._patch(f"/agent/cards/{card_id}/move", {"board_list_id": board_list_id})

    async def kanban_status_report(self, board_id: int) -> Any:
        return await self._get(f"/agent/boards/{board_id}/status-report")

    def slash_commands(self) -> dict[str, str]:
        return {
            "/kanban list": "kanban_list",
            "/kanban show": "kanban_show",
            "/kanban create": "kanban_create",
            "/kanban complete": "kanban_complete",
            "/kanban status-report": "kanban_status_report",
        }
