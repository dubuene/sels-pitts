const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

export interface Article {
  id: number
  title: string
  slug: string
  content: string
  excerpt?: string
  published: boolean
  created_at: string
  updated_at: string
}

export const articleApi = {
  async getPublished(): Promise<Article[]> {
    const response = await fetch(`${API_BASE_URL}/articles`)
    if (!response.ok) throw new Error('Failed to fetch articles')
    return response.json()
  },

  async getById(id: number): Promise<Article> {
    const response = await fetch(`${API_BASE_URL}/articles/${id}`)
    if (!response.ok) throw new Error('Article not found')
    return response.json()
  },

  async create(article: Omit<Article, 'id' | 'created_at' | 'updated_at'>, token: string): Promise<Article> {
    const response = await fetch(`${API_BASE_URL}/articles`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify(article),
    })
    if (!response.ok) throw new Error('Failed to create article')
    return response.json()
  },

  async update(id: number, article: Partial<Article>, token: string): Promise<Article> {
    const response = await fetch(`${API_BASE_URL}/articles/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify(article),
    })
    if (!response.ok) throw new Error('Failed to update article')
    return response.json()
  },

  async delete(id: number, token: string): Promise<void> {
    const response = await fetch(`${API_BASE_URL}/articles/${id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${token}`,
      },
    })
    if (!response.ok) throw new Error('Failed to delete article')
  },
}

export const ratingApi = {
  async create(articleId: number, value: number, comment: string, token: string) {
    const response = await fetch(`${API_BASE_URL}/articles/${articleId}/ratings`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify({ value, comment }),
    })
    if (!response.ok) throw new Error('Failed to submit rating')
    return response.json()
  },

  async delete(articleId: number, ratingId: number, token: string): Promise<void> {
    const response = await fetch(`${API_BASE_URL}/articles/${articleId}/ratings/${ratingId}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${token}`,
      },
    })
    if (!response.ok) throw new Error('Failed to delete rating')
  },
}
