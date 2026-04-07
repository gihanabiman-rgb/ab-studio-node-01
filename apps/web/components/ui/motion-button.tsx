"use client";

import { motion } from "framer-motion";
import type { HTMLMotionProps } from "framer-motion";
import type { ReactNode } from "react";
import { Spinner } from "@/components/ui/spinner";

type Props = Omit<HTMLMotionProps<"button">, "children"> & {
  children?: ReactNode;
  loading?: boolean;
  variant?: "primary" | "danger";
};

/**
 * Interactive affordances: spring tap/hover. Visual baseline: `.login-box button` + `.logout-btn` (admin.css).
 */
export function MotionButton({
  className = "",
  children,
  disabled,
  loading = false,
  variant = "primary",
  ...props
}: Props) {
  const isDisabled = disabled || loading;

  const visual =
    loading
      ? "bg-[#888] hover:bg-[#888] hover:shadow-none"
      : variant === "danger"
        ? "bg-gradient-to-br from-danger to-[#ff4757] shadow-sm hover:shadow-logout-hover"
        : "bg-primary shadow-sm hover:bg-secondary hover:shadow-btn-primary";

  return (
    <motion.button
      whileHover={
        isDisabled ? undefined : { y: -2, transition: { type: "spring", stiffness: 420, damping: 22 } }
      }
      whileTap={isDisabled ? undefined : { scale: 0.985 }}
      transition={{ type: "spring", stiffness: 500, damping: 28 }}
      className={`relative inline-flex items-center justify-center gap-2.5 overflow-hidden rounded-xl px-4 py-[15px] text-base font-semibold text-white transition-colors duration-300 ease-out disabled:cursor-not-allowed disabled:bg-[#ccc] disabled:shadow-none disabled:hover:translate-y-0 ${visual} ${className}`}
      disabled={isDisabled}
      {...props}
    >
      {loading ? <Spinner /> : null}
      {children}
    </motion.button>
  );
}
