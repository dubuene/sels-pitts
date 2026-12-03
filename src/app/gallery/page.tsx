import { Navbar } from "@/components/Navbar";

export default function Gallery() {
  return (
    <>
      <Navbar />
      <main className="min-h-screen bg-white dark:bg-slate-950">
        <div className="max-w-7xl mx-auto px-4 py-24">
          <h1 className="text-4xl font-bold text-slate-900 dark:text-white mb-12">
            Gallery
          </h1>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {/* Gallery items will be rendered here */}
            <div className="aspect-square bg-slate-200 dark:bg-slate-800 rounded-lg animate-pulse" />
            <div className="aspect-square bg-slate-200 dark:bg-slate-800 rounded-lg animate-pulse" />
            <div className="aspect-square bg-slate-200 dark:bg-slate-800 rounded-lg animate-pulse" />
          </div>
        </div>
      </main>
    </>
  );
}
