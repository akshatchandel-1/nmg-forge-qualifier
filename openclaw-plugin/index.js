const axios = require('axios');

const baseUrl = process.env.FORGE_API_URL || 'http://127.0.0.1:8000/api';

const client = axios.create({
  baseURL: baseUrl,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

async function forgeListBoards() {
  const { data } = await client.get('/agent/boards');
  return data.data;
}

async function forgeShowBoard(boardId) {
  const { data } = await client.get(`/agent/boards/${boardId}`);
  return data.data;
}

async function forgeCreateCard(payload) {
  const { data } = await client.post('/agent/cards', payload);
  return data.data;
}

async function forgeMoveCard(cardId, payload) {
  const { data } = await client.patch(`/agent/cards/${cardId}/move`, payload);
  return data.data;
}

async function forgeStatusReport(boardId) {
  const { data } = await client.get(`/agent/boards/${boardId}/status-report`);
  return data.data;
}

module.exports = {
  id: 'nmg-forge-kanban',
  name: 'NMG Forge Kanban',
  description: 'Drive Laravel Kanban boards from OpenClaw agents.',
  tools: [
    {
      name: 'forge_list_boards',
      description: 'List all Kanban boards',
      handler: forgeListBoards,
    },
    {
      name: 'forge_show_board',
      description: 'Show a board with lists, cards, tags, and members',
      parameters: { boardId: { type: 'number', required: true } },
      handler: ({ boardId }) => forgeShowBoard(boardId),
    },
    {
      name: 'forge_create_card',
      description: 'Create a card on a list',
      parameters: {
        board_list_id: { type: 'number', required: true },
        title: { type: 'string', required: true },
        description: { type: 'string' },
        member_id: { type: 'number' },
        due_date: { type: 'string' },
      },
      handler: forgeCreateCard,
    },
    {
      name: 'forge_move_card',
      description: 'Move a card to another list',
      parameters: {
        cardId: { type: 'number', required: true },
        board_list_id: { type: 'number', required: true },
        position: { type: 'number' },
      },
      handler: ({ cardId, ...payload }) => forgeMoveCard(cardId, payload),
    },
    {
      name: 'forge_status_report',
      description: 'Generate a structured board status report for agents',
      parameters: { boardId: { type: 'number', required: true } },
      handler: ({ boardId }) => forgeStatusReport(boardId),
    },
  ],
};
