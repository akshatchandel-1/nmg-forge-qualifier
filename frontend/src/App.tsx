import { useEffect, useMemo, useState } from 'react'
import {
  createBoard,
  createCard,
  createList,
  fetchBoard,
  fetchBoards,
  fetchMembers,
  fetchStatusReport,
  sendSlackDigest,
  summarizeCard,
  updateCard,
} from './api/kanban'
import type { Board, Card, Member } from './types/kanban'
import './App.css'

function formatDueDate(value?: string | null) {
  if (!value) return null
  const date = new Date(value)
  const overdue = date.getTime() < Date.now()
  return { label: date.toLocaleDateString(), overdue }
}

export default function App() {
  const [boards, setBoards] = useState<Board[]>([])
  const [selectedBoardId, setSelectedBoardId] = useState<number | null>(null)
  const [board, setBoard] = useState<Board | null>(null)
  const [members, setMembers] = useState<Member[]>([])
  const [loading, setLoading] = useState(true)
  const [loadError, setLoadError] = useState<string | null>(null)
  const [aiOutput, setAiOutput] = useState<string>('')
  const [statusReport, setStatusReport] = useState<string>('')

  useEffect(() => {
    Promise.all([fetchBoards(), fetchMembers()])
      .then(([boardList, memberList]) => {
        setBoards(boardList)
        setMembers(memberList)
        if (boardList.length > 0) {
          setSelectedBoardId(boardList[0].id)
        }
      })
      .catch(() => {
        setLoadError('Could not reach the Laravel API. Start the backend with: cd backend && php artisan serve')
      })
      .finally(() => setLoading(false))
  }, [])

  useEffect(() => {
    if (!selectedBoardId) return
    fetchBoard(selectedBoardId).then(setBoard)
  }, [selectedBoardId])

  const overdueCount = useMemo(() => {
    if (!board?.lists) return 0
    return board.lists
      .flatMap((list) => list.cards ?? [])
      .filter((card) => card.due_date && new Date(card.due_date) < new Date()).length
  }, [board])

  async function handleCreateBoard() {
    const created = await createBoard({
      title: 'New Forge Board',
      description: 'Created from the React UI',
      color: '#0ea5e9',
    })
    setBoards((prev) => [created, ...prev])
    setSelectedBoardId(created.id)
  }

  async function handleAddList() {
    if (!board) return
    await createList(board.id, 'New List')
    setBoard(await fetchBoard(board.id))
  }

  async function handleAddCard(listId: number) {
    if (!board) return
    await createCard(listId, {
      title: 'New card',
      description: 'Add details from the card modal later.',
      member_id: members[0]?.id ?? null,
      due_date: new Date(Date.now() + 86400000).toISOString().slice(0, 10),
    })
    setBoard(await fetchBoard(board.id))
  }

  async function handleMoveCard(card: Card, targetListId: number) {
    if (!board || card.board_list_id === targetListId) return
    await updateCard(card.id, { board_list_id: targetListId })
    setBoard(await fetchBoard(board.id))
  }

  async function handleSummarize(card: Card) {
    try {
      const result = await summarizeCard(card.id, 'gemini')
      setAiOutput(result.content || 'No AI response returned.')
    } catch {
      setAiOutput(
        'AI summarize unavailable. Ollama is not running locally; set GEMINI_API_KEY or GROQ_API_KEY in backend/.env and keep AI_PROVIDER=gemini or groq.',
      )
    }
  }

  async function handleSlackDigest() {
    if (!board) return
    const result = await sendSlackDigest(board.id)
    setStatusReport(result.sent ? result.message : 'Slack webhook not configured. Set SLACK_WEBHOOK_URL in .env.')
  }

  async function handleStatusReport() {
    if (!board) return
    const report = await fetchStatusReport(board.id)
    setStatusReport(JSON.stringify(report, null, 2))
  }

  if (loadError) {
    return <div className="app-shell loading">{loadError}</div>
  }

  if (loading) {
    return <div className="app-shell loading">Loading NMG Forge Kanban…</div>
  }

  return (
    <div className="app-shell">
      <header className="topbar">
        <div>
          <p className="eyebrow">NMG Forge 2 · Edition 1</p>
          <h1>Agentic Kanban</h1>
        </div>
        <div className="topbar-actions">
          <select
            value={selectedBoardId ?? ''}
            onChange={(e) => setSelectedBoardId(Number(e.target.value))}
          >
            {boards.map((item) => (
              <option key={item.id} value={item.id}>
                {item.title}
              </option>
            ))}
          </select>
          <button onClick={handleCreateBoard}>New Board</button>
          <button onClick={handleAddList} disabled={!board}>Add List</button>
          <button onClick={handleSlackDigest} disabled={!board}>Slack Digest</button>
          <button onClick={handleStatusReport} disabled={!board}>Status Report</button>
        </div>
      </header>

      {board && (
        <section className="board-meta">
          <div>
            <h2>{board.title}</h2>
            <p>{board.description}</p>
          </div>
          <div className="stats">
            <span>{board.lists?.length ?? 0} lists</span>
            <span>{board.members?.length ?? 0} members</span>
            <span>{board.tags?.length ?? 0} tags</span>
            <span className={overdueCount ? 'danger' : ''}>{overdueCount} overdue</span>
          </div>
        </section>
      )}

      <main className="kanban-board">
        {board?.lists?.map((list) => (
          <section key={list.id} className="kanban-list">
            <header>
              <h3>{list.title}</h3>
              <button onClick={() => handleAddCard(list.id)}>+ Card</button>
            </header>
            <div className="cards">
              {list.cards?.map((card) => {
                const due = formatDueDate(card.due_date)
                return (
                  <article
                    key={card.id}
                    className="kanban-card"
                    draggable
                    onDragStart={(event) => event.dataTransfer.setData('cardId', String(card.id))}
                    onDragOver={(event) => event.preventDefault()}
                    onDrop={(event) => {
                      event.preventDefault()
                      const draggedId = Number(event.dataTransfer.getData('cardId'))
                      const dragged = board.lists?.flatMap((l) => l.cards ?? []).find((c) => c.id === draggedId)
                      if (dragged) handleMoveCard(dragged, list.id)
                    }}
                  >
                    <h4>{card.title}</h4>
                    {card.description && <p>{card.description}</p>}
                    <div className="card-meta">
                      {card.assignee && <span className="member">{card.assignee.name}</span>}
                      {due && <span className={due.overdue ? 'due overdue' : 'due'}>Due {due.label}</span>}
                    </div>
                    <div className="tag-row">
                      {card.tags?.map((tag) => (
                        <span key={tag.id} className="tag" style={{ backgroundColor: tag.color }}>
                          {tag.name}
                        </span>
                      ))}
                    </div>
                    <button className="ghost" onClick={() => handleSummarize(card)}>
                      AI Summarize
                    </button>
                  </article>
                )
              })}
            </div>
          </section>
        ))}
      </main>

      {(aiOutput || statusReport) && (
        <aside className="side-panel">
          {aiOutput && (
            <section>
              <h3>AI Output</h3>
              <pre>{aiOutput}</pre>
            </section>
          )}
          {statusReport && (
            <section>
              <h3>Agent / Slack Output</h3>
              <pre>{statusReport}</pre>
            </section>
          )}
        </aside>
      )}
    </div>
  )
}
