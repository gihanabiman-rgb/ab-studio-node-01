/**
 * Legacy admin.css `.login-overlay` — full-viewport purple gradient (no marketing grid).
 */
export default function AuthLayout({ children }: { children: React.ReactNode }) {
  return (
    <div className="flex min-h-screen items-center justify-center bg-login-overlay px-4 py-12">
      {children}
    </div>
  );
}
