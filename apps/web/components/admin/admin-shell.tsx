"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { motion } from "framer-motion";
import { signOut } from "next-auth/react";
import { useState } from "react";
import type { Role } from "@legacy/database";
import {
  IconDashboard,
  IconMenu,
  IconOrders,
  IconPayments,
  IconPortfolio,
  IconUsers,
} from "@/components/admin/nav-icons";

/** Legacy admin.php sidebar order + labels */
const nav = [
  { href: "/admin", label: "Dashboard", Icon: IconDashboard },
  { href: "/admin/orders", label: "Orders", Icon: IconOrders },
  { href: "/admin/payments", label: "Payments", Icon: IconPayments },
  { href: "/admin/users", label: "Users", Icon: IconUsers },
  { href: "/admin/portfolio", label: "Portfolio", Icon: IconPortfolio },
] as const;

type Props = {
  user: { name?: string | null; email?: string | null; role: Role };
  children: React.ReactNode;
};

function SidebarNav({
  pathname,
  onNavigate,
}: {
  pathname: string;
  onNavigate?: () => void;
}) {
  return (
    <nav className="flex-1">
      <ul className="space-y-[5px] p-0">
        {nav.map(({ href, label, Icon }) => {
          const isActive =
            href === "/admin"
              ? pathname === "/admin"
              : pathname === href || pathname.startsWith(`${href}/`);
          return (
            <li key={href}>
              <motion.div whileHover={{ x: 2 }} transition={{ type: "spring", stiffness: 480, damping: 32 }}>
                <Link
                  href={href}
                  onClick={onNavigate}
                  className={`flex items-center gap-[15px] border-l-[3px] py-[15px] pl-[25px] pr-[25px] text-[15px] transition-colors duration-300 ease-out ${
                    isActive
                      ? "border-primary bg-primary/20 text-white"
                      : "border-transparent text-white/70 hover:bg-primary/20 hover:text-white"
                  }`}
                >
                  <Icon className="w-5 shrink-0 text-center" />
                  {label}
                </Link>
              </motion.div>
            </li>
          );
        })}
      </ul>
    </nav>
  );
}

export function AdminShell({ user, children }: Props) {
  const pathname = usePathname();
  const [mobileOpen, setMobileOpen] = useState(false);

  return (
    <div className="min-h-screen bg-surface text-dark">
      {/* Desktop sidebar — legacy `.sidebar` */}
      <aside className="fixed left-0 top-0 z-[200] hidden h-screen w-sidebar flex-col bg-sidebar py-[30px] md:flex">
        <div className="sidebar-logo mb-5 border-b border-white/10 px-[25px] pb-[30px]">
          <h2 className="bg-brand-text bg-clip-text text-2xl font-semibold text-transparent">AB Studio</h2>
        </div>
        <SidebarNav pathname={pathname} />
        <div className="mt-auto border-t border-white/10 px-[25px] pt-6 text-xs text-white/60">
          <p className="truncate font-medium text-white">{user.email}</p>
          <p className="mt-0.5 capitalize">{user.role.toLowerCase().replace("_", " ")}</p>
        </div>
      </aside>

      {/* Mobile drawer — spring slide (legacy sidebar, responsive) */}
      {mobileOpen ? (
        <>
          <button
            type="button"
            aria-label="Close menu"
            className="fixed inset-0 z-[250] bg-black/40 md:hidden"
            onClick={() => setMobileOpen(false)}
          />
          <motion.aside
            initial={{ x: -280 }}
            animate={{ x: 0 }}
            transition={{ type: "spring", stiffness: 380, damping: 36 }}
            className="fixed left-0 top-0 z-[260] flex h-screen w-[min(280px,100vw)] flex-col bg-sidebar py-[30px] md:hidden"
          >
            <div className="sidebar-logo mb-5 border-b border-white/10 px-[25px] pb-[30px]">
              <h2 className="bg-brand-text bg-clip-text text-2xl font-semibold text-transparent">AB Studio</h2>
            </div>
            <SidebarNav pathname={pathname} onNavigate={() => setMobileOpen(false)} />
          </motion.aside>
        </>
      ) : null}

      <div className="md:pl-sidebar">
        {/* Legacy `.dashboard-header` */}
        <header className="fixed left-0 right-0 top-0 z-[100] flex h-header items-center justify-between bg-white px-4 shadow-header md:left-[var(--sidebar-width)] md:px-[30px]">
          <div className="flex items-center gap-3">
            <button
              type="button"
              className="rounded-lg p-2 text-primary md:hidden"
              aria-label="Open menu"
              onClick={() => setMobileOpen(true)}
            >
              <IconMenu />
            </button>
            <h1 className="flex items-center gap-2 text-xl font-semibold text-dark md:text-2xl">
              <span className="text-primary" aria-hidden>
                <IconDashboard className="h-6 w-6" />
              </span>
              Admin Dashboard
            </h1>
          </div>
          <div className="flex items-center gap-4 md:gap-5">
            <div className="hidden text-right sm:block">
              <strong className="block text-dark">{user.name ?? "Admin"}</strong>
              <p className="text-sm text-muted">{user.email}</p>
            </div>
            <motion.button
              type="button"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.98 }}
              transition={{ type: "spring", stiffness: 420, damping: 24 }}
              onClick={() => signOut({ callbackUrl: "/" })}
              className="flex items-center gap-2 rounded-lg bg-gradient-to-br from-danger to-[#ff4757] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:shadow-logout-hover"
            >
              Logout
            </motion.button>
          </div>
        </header>

        <motion.main
          initial={{ opacity: 0, y: 10 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.4, ease: "easeOut" }}
          className="min-h-[calc(100vh-var(--header-height))] px-4 pb-8 pt-[calc(var(--header-height)+24px)] md:px-[30px] md:pt-[calc(var(--header-height)+30px)]"
        >
          {children}
        </motion.main>
      </div>
    </div>
  );
}
