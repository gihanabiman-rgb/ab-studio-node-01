"use client";

import { motion } from "framer-motion";
import { loginBoxTransition } from "@/lib/brand/tokens";

/**
 * Legacy `.login-box` — white card, 20px radius, shadow, `slideUp` entrance (admin.css).
 */
export function LoginCard({ children }: { children: React.ReactNode }) {
  return (
    <motion.div
      initial={{ opacity: 0, y: 30 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{
        duration: loginBoxTransition.duration,
        ease: loginBoxTransition.ease,
      }}
      className="w-full max-w-login rounded-[20px] bg-white p-10 text-center shadow-login md:p-[50px]"
    >
      {children}
    </motion.div>
  );
}
