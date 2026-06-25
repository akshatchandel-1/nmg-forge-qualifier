export interface Member {
  id: number
  name: string
  email: string
  avatar?: string | null
  role: string
}

export interface Tag {
  id: number
  board_id: number
  name: string
  color: string
}

export interface Card {
  id: number
  board_list_id: number
  member_id?: number | null
  title: string
  description?: string | null
  position: number
  due_date?: string | null
  assignee?: Member | null
  tags?: Tag[]
}

export interface BoardList {
  id: number
  board_id: number
  title: string
  position: number
  cards?: Card[]
}

export interface Board {
  id: number
  title: string
  description?: string | null
  color: string
  lists?: BoardList[]
  members?: Member[]
  tags?: Tag[]
  lists_count?: number
  members_count?: number
  tags_count?: number
}

export interface ApiResponse<T> {
  data: T
}
