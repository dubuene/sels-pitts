export default function Home() {
  return (
    <main className="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-950 dark:to-slate-900">
      <div className="max-w-4xl mx-auto px-4 py-24 sm:py-32">
        <div className="text-center">
          <h1 className="text-5xl sm:text-6xl font-bold tracking-tight text-slate-900 dark:text-white">
            Sels Pitts
          </h1>
          <p className="mt-6 text-xl text-slate-600 dark:text-slate-400">
            Gallery and portfolio showcase
          </p>
          <div className="mt-10 flex gap-4 justify-center">
            <a
              href="/gallery"
              className="px-8 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
            >
              View Gallery
            </a>
            <a
              href="/auth/login"
              className="px-8 py-3 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold hover:bg-slate-50 dark:hover:bg-slate-900 transition"
            >
              Sign In
            </a>
          </div>
        </div>
      </div>
    </main>
  );
}
