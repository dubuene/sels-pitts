import { Timestamp } from 'firebase/firestore'

export interface User {
  id: string
  email: string
  name?: string
  avatar?: string
  isAdmin: boolean
  createdAt: Timestamp
  updatedAt: Timestamp
}

export interface Article {
  id: string
  title: string
  slug: string
  content: string
  excerpt?: string
  published: boolean
  createdAt: Timestamp
  updatedAt: Timestamp
}

export interface Rating {
  id: string
  value: number
  comment?: string
  userId: string
  articleId: string
  createdAt: Timestamp
  updatedAt: Timestamp
}

export interface ImageNote {
  id: string
  imageUrl: string
  note: string
  x: number
  y: number
  userId: string
  createdAt: Timestamp
  updatedAt: Timestamp
}
