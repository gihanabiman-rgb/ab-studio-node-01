import type { NextAuthConfig } from "next-auth";

const ADMIN_ROLES = new Set(["SUPER_ADMIN", "ADMIN"] as const);

export const authConfig = {
  // NextAuth v5 requires providers array, even if empty in this config
  providers: [], 
  pages: {
    signIn: "/login",
  },
  session: {
    strategy: "jwt",
    maxAge: 30 * 24 * 60 * 60, // 30 Days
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
        session.user.id = (token.sub as string) ?? "";
        session.user.role = (token.role as "SUPER_ADMIN" | "ADMIN" | "CLIENT") ?? "CLIENT";
      }
      return session;
    },
    authorized({ auth, request }) {
      const { nextUrl } = request;
      const isLoggedIn = !!auth?.user;
      const isAdminPage = nextUrl.pathname.startsWith("/admin");

      if (isAdminPage) {
        if (isLoggedIn) {
          const role = auth?.user?.role;
          return typeof role === "string" && ADMIN_ROLES.has(role as "SUPER_ADMIN" | "ADMIN");
        }
        return false; // Redirect to login if not logged in
      }
      return true;
    },
  },
  trustHost: true,
} satisfies NextAuthConfig;

export default authConfig;
