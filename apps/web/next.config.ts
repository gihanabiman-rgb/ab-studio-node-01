import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  transpilePackages: ["@legacy/database"],
  images: {
    formats: ["image/webp", "image/avif"],
  },
};

export default nextConfig;
