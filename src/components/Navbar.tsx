"use client";

import Link from "next/link";
import { useSession } from "next-auth/react";

export function Navbar() {
  const { data: session } = useSession();

  return (
    <nav className="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-16">
          <Link
            href="/"
            className="text-2xl font-bold text-slate-900 dark:text-white"
          >
            Sels Pitts
          </Link>

          <div className="flex gap-6">
            <Link href="/gallery" className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
              Gallery
            </Link>
            {session?.user ? (
              <>
                <Link href="/dashboard" className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                  Dashboard
                </Link>
                <Link href="/auth/logout" className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                  Logout
                </Link>
              </>
            ) : (
              <Link href="/auth/login" className="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                Sign In
              </Link>
            )}
          </div>
        </div>
      </div>
    </nav>
  );
}
