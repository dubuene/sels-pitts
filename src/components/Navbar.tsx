import { User } from 'firebase/auth'
import { signOut } from 'firebase/auth'
import { auth } from '../lib/firebase'
import { Link } from 'react-router-dom'

interface NavbarProps {
  user: User | null
}

export default function Navbar({ user }: NavbarProps) {
  const handleLogout = async () => {
    await signOut(auth)
  }

  return (
    <nav className="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-16">
          <Link to="/" className="text-2xl font-bold text-slate-900 dark:text-white">
            Sels Pitts
          </Link>

          <div className="flex gap-6 items-center">
            <Link
              to="/gallery"
              className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"
            >
              Gallery
            </Link>

            {user ? (
              <>
                <Link
                  to="/dashboard"
                  className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"
                >
                  Dashboard
                </Link>
                <button
                  onClick={handleLogout}
                  className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"
                >
                  Logout
                </button>
              </>
            ) : (
              <Link
                to="/auth/login"
                className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"
              >
                Sign In
              </Link>
            )}
          </div>
        </div>
      </div>
    </nav>
  )
}
