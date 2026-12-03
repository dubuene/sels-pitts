import { User } from 'firebase/auth'
import { signOut } from 'firebase/auth'
import { auth } from '../lib/firebase'
import { useNavigate } from 'react-router-dom'

interface DashboardProps {
  user: User
}

export default function Dashboard({ user }: DashboardProps) {
  const navigate = useNavigate()

  const handleLogout = async () => {
    await signOut(auth)
    navigate('/')
  }

  return (
    <div className="max-w-4xl mx-auto px-4 py-24">
      <div className="bg-white dark:bg-slate-900 rounded-lg shadow-lg p-8">
        <h1 className="text-3xl font-bold text-slate-900 dark:text-white mb-4">
          Welcome, {user.email}
        </h1>

        <div className="space-y-4">
          <p className="text-slate-600 dark:text-slate-400">
            This is your dashboard. More features coming soon!
          </p>

          <button
            onClick={handleLogout}
            className="px-6 py-2 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition"
          >
            Sign Out
          </button>
        </div>
      </div>
    </div>
  )
}
