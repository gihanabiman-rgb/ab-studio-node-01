import type { Metadata } from "next";
import { LoginForm } from "@/components/auth/login-form";
import { LoginCard } from "@/components/auth/login-card";
import { LockIcon } from "@/components/ui/icons";

export const metadata: Metadata = {
  title: "Admin Login",
  robots: { index: false, follow: false },
};

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ callbackUrl?: string }>;
}) {
  const { callbackUrl } = await searchParams;
  return (
    <LoginCard>
      <div className="text-center">
        <h1 className="flex flex-wrap items-center justify-center gap-2 text-2xl font-semibold text-dark md:text-[2rem]">
          <LockIcon className="h-8 w-8 shrink-0 text-primary md:h-9 md:w-9" />
          <span>Admin Login</span>
        </h1>
        <p className="mt-2 text-muted">Please enter your admin credentials</p>
      </div>
      <div className="mt-8">
        <LoginForm callbackUrl={callbackUrl} />
      </div>
      <div className="info-box mt-8 rounded-xl bg-[#f8f9fa] p-5 text-left text-sm text-muted">
        <strong className="mb-2 block text-dark">Note:</strong>
        <ul className="list-disc space-y-1 pl-5">
          <li>Valid credentials required for admin access.</li>
          <li>If you don&apos;t have an account, contact the system administrator.</li>
        </ul>
      </div>
    </LoginCard>
  );
}
