import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Sels Pitts",
  description: "Gallery and portfolio site",
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
