import type { NextAuthConfig } from "next-auth";





const ADMIN_ROLES = new Set(["SUPER_ADMIN", "ADMIN"] as const);

const authConfig: NextAuthConfig = {
  // Keep providers empty in the shared config; concrete providers are set in `auth.ts`.
  providers: [],
  pages: {
    signIn: "/login",
  },
  session: {
    strategy: "jwt",
    maxAge: 60 * 60 * 24 * 7,
  },
  callbacks: {
    async jwt({ token, user }) {
      if (user && "role" in user && user.role) {
        token.role = user.role;
      }
      return token;
    },
    async session({ session, token }) {
      if (session.user) {
        session.user.id = token.sub ?? "";
        session.user.role = (token.role as "SUPER_ADMIN" | "ADMIN" | "CLIENT") ?? "CLIENT";
      }
      return session;
    },
    authorized({ auth, request }) {
      const pathname = request.nextUrl.pathname;
      if (!pathname.startsWith("/admin")) return true;
      const role = auth?.user?.role;
      return typeof role === "string" && ADMIN_ROLES.has(role as "SUPER_ADMIN" | "ADMIN");
    },
  },
  trustHost: true,
};

export default authConfig;
