// Firestore collection structure and types

export interface User {
  id: string;
  email: string;
  name?: string;
  avatar?: string;
  isAdmin: boolean;
  createdAt: Date;
  updatedAt: Date;
}

export interface Article {
  id: string;
  title: string;
  slug: string;
  content: string;
  excerpt?: string;
  published: boolean;
  createdAt: Date;
  updatedAt: Date;
}

export interface Rating {
  id: string;
  value: number; // 1-5
  comment?: string;
  userId: string;
  articleId: string;
  createdAt: Date;
  updatedAt: Date;
}

export interface ImageNote {
  id: string;
  imageUrl: string;
  note: string;
  x: number;
  y: number;
  userId: string;
  createdAt: Date;
  updatedAt: Date;
}

// Firestore collections paths
export const COLLECTIONS = {
  USERS: "users",
  ARTICLES: "articles",
  RATINGS: "ratings",
  IMAGE_NOTES: "imageNotes",
} as const;
