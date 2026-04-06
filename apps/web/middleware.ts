import NextAuth from "next-auth";
import { NextResponse } from "next/server";
import authConfig from "@/auth.config";

const { auth } = NextAuth(authConfig);
const ADMIN_ROLES = new Set(["SUPER_ADMIN", "ADMIN"]);

export default auth((req) => {
  const { pathname } = req.nextUrl;
  if (!pathname.startsWith("/admin")) return NextResponse.next();

  const session = req.auth;
  if (!session?.user) {
    const login = new URL("/login", req.url);
    login.searchParams.set("callbackUrl", pathname);
    return NextResponse.redirect(login);
  }

  const role = session.user.role;
  if (!ADMIN_ROLES.has(role)) {
    const home = new URL("/", req.url);
    home.searchParams.set("error", "forbidden");
    return NextResponse.redirect(home);
  }

  return NextResponse.next();
});

export const config = {
  matcher: ["/admin/:path*"],
};
