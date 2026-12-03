import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  reactStrictMode: true,
  images: {
    domains: ["localhost", "sels-pitts-26398.web.app"],
  },
};

export default nextConfig;
