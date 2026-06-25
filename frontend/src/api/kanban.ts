import axios from 'axios'
import type { ApiResponse, Board, Card, Member, Tag } from '../types/kanban'

const api = axios.create({
  baseURL: '/api',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

export const fetchBoards = () => api.get<ApiResponse<Board[]>>('/boards').then((r) => r.data.data)

export const fetchBoard = (id: number) =>
  api.get<ApiResponse<Board>>(`/boards/${id}`).then((r) => r.data.data)

export const createBoard = (payload: Pick<Board, 'title' | 'description' | 'color'>) =>
  api.post<ApiResponse<Board>>('/boards', payload).then((r) => r.data.data)

export const createList = (boardId: number, title: string) =>
  api.post<ApiResponse<{ id: number; title: string }>>(`/boards/${boardId}/lists`, { title }).then((r) => r.data.data)

export const createCard = (
  listId: number,
  payload: {
    title: string
    description?: string
    member_id?: number | null
    due_date?: string | null
    tag_ids?: number[]
  },
) => api.post<ApiResponse<Card>>(`/lists/${listId}/cards`, payload).then((r) => r.data.data)

export const updateCard = (cardId: number, payload: Partial<Card> & { tag_ids?: number[] }) =>
  api.patch<ApiResponse<Card>>(`/cards/${cardId}`, payload).then((r) => r.data.data)

export const fetchMembers = () => api.get<ApiResponse<Member[]>>('/members').then((r) => r.data.data)

export const fetchTags = (boardId: number) =>
  api.get<ApiResponse<Tag[]>>(`/boards/${boardId}/tags`).then((r) => r.data.data)

export const summarizeCard = (cardId: number, provider?: string) =>
  api.post<ApiResponse<{ provider: string; content: string }>>(`/cards/${cardId}/ai/summarize`, { provider }).then((r) => r.data.data)

export const sendSlackDigest = (boardId: number) =>
  api.post<ApiResponse<{ sent: boolean; message: string }>>(`/boards/${boardId}/slack/digest`).then((r) => r.data.data)

export const fetchStatusReport = (boardId: number) =>
  api.get<ApiResponse<Record<string, unknown>>>(`/agent/boards/${boardId}/status-report`).then((r) => r.data.data)

export default api
