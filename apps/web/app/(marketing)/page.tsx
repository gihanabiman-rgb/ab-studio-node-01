import Link from "next/link";

export default async function LandingPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  return (
    <div className="bg-grid min-h-screen">
      <main className="mx-auto flex min-h-screen max-w-2xl flex-col justify-center gap-8 px-6 py-16">
        {error === "forbidden" ? (
          <p className="rounded-xl border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-danger">
            You do not have permission to access the admin area.
          </p>
        ) : null}
        <div>
          <h1 className="text-3xl font-semibold tracking-tight text-dark">AB Studio</h1>
          <p className="mt-2 text-muted">
            Next.js migration — public pages match the legacy brand while admin remains protected.
          </p>
        </div>
        <ul className="flex flex-wrap gap-4 text-sm font-semibold">
          <li>
            <Link
              className="text-primary underline-offset-4 transition-colors hover:text-secondary hover:underline"
              href="/login"
            >
              Admin sign in
            </Link>
          </li>
          <li>
            <Link
              className="text-primary underline-offset-4 transition-colors hover:text-secondary hover:underline"
              href="/admin"
            >
              Admin dashboard
            </Link>
          </li>
        </ul>
      </main>
    </div>
  );
}
