import { useEffect, useState } from 'react'
import { collection, query, where, getDocs } from 'firebase/firestore'
import { db } from '../lib/firebase'
import { Article } from '../types/firestore'

export default function Gallery() {
  const [articles, setArticles] = useState<Article[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const fetchArticles = async () => {
      try {
        const q = query(
          collection(db, 'articles'),
          where('published', '==', true)
        )
        const snapshot = await getDocs(q)
        setArticles(snapshot.docs.map(doc => ({
          id: doc.id,
          ...doc.data()
        } as Article)))
      } catch (error) {
        console.error('Error fetching articles:', error)
      } finally {
        setLoading(false)
      }
    }

    fetchArticles()
  }, [])

  if (loading) {
    return (
      <div className="max-w-7xl mx-auto px-4 py-24">
        <div className="animate-pulse space-y-4">
          <div className="h-12 bg-slate-200 dark:bg-slate-800 rounded w-1/3"></div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {[1, 2, 3].map(i => (
              <div key={i} className="aspect-square bg-slate-200 dark:bg-slate-800 rounded-lg"></div>
            ))}
          </div>
        </div>
      </div>
    )
  }

  return (
    <div className="max-w-7xl mx-auto px-4 py-24">
      <h1 className="text-4xl font-bold text-slate-900 dark:text-white mb-12">
        Gallery
      </h1>

      {articles.length === 0 ? (
        <div className="text-center text-slate-600 dark:text-slate-400">
          <p>No articles published yet.</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {articles.map(article => (
            <div
              key={article.id}
              className="rounded-lg border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-lg transition"
            >
              <div className="aspect-video bg-slate-200 dark:bg-slate-800"></div>
              <div className="p-4">
                <h3 className="font-semibold text-slate-900 dark:text-white">
                  {article.title}
                </h3>
                {article.excerpt && (
                  <p className="mt-2 text-sm text-slate-600 dark:text-slate-400">
                    {article.excerpt}
                  </p>
                )}
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  )
}
