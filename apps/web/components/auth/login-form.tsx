"use client";

import { useRouter } from "next/navigation";
import { signIn } from "next-auth/react";
import { useState, useEffect } from "react";
import { MotionButton } from "@/components/ui/motion-button";

type Props = {
  callbackUrl?: string;
};

export function LoginForm({ callbackUrl }: Props) {
  const router = useRouter();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [pending, setPending] = useState(false);
  const [shake, setShake] = useState(false);

  useEffect(() => {
    if (!error) return;
    setShake(true);
    const t = window.setTimeout(() => setShake(false), 400);
    return () => window.clearTimeout(t);
  }, [error]);

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setError(null);
    setPending(true);
    try {
      const target = callbackUrl ?? "/admin";
      const res = await signIn("credentials", {
        email,
        password,
        redirect: false,
        callbackUrl: target,
      });
      if (res?.error) {
        setError("Invalid email or password.");
        return;
      }
      if (res?.url) router.push(res.url);
      else router.push(target);
      router.refresh();
    } finally {
      setPending(false);
    }
  }

  const inputClass =
    "w-full rounded-xl border-2 border-[#eee] px-5 py-[15px] text-base transition-all duration-300 ease-out placeholder:text-muted/80 focus:border-primary focus:shadow-[0_0_0_4px_rgba(108,92,231,0.1)] focus:outline-none";

  return (
    <form onSubmit={onSubmit} className="flex flex-col gap-4 text-left">
      <div>
        <input
          id="email"
          name="email"
          type="email"
          autoComplete="email"
          required
          placeholder="Email Address"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          className={inputClass}
        />
      </div>
      <div>
        <input
          id="password"
          name="password"
          type="password"
          autoComplete="current-password"
          required
          placeholder="Password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          className={inputClass}
        />
      </div>
      <div className={`min-h-5 ${shake ? "animate-shake-error" : ""}`}>
        {error ? (
          <p className="text-sm text-danger" role="alert">
            {error}
          </p>
        ) : null}
      </div>
      <MotionButton type="submit" loading={pending} className="w-full">
        {pending ? "Signing in…" : "Login to Dashboard"}
      </MotionButton>
    </form>
  );
}
