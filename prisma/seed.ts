import { PrismaClient } from "@prisma/client";
import bcrypt from "bcryptjs";

const prisma = new PrismaClient();

async function main() {
  // Create admin user
  const hashedPassword = await bcrypt.hash("admin123", 10);

  const admin = await prisma.user.upsert({
    where: { email: "admin@example.com" },
    update: {},
    create: {
      email: "admin@example.com",
      name: "Admin",
      password: hashedPassword,
      isAdmin: true,
      emailVerified: new Date(),
    },
  });

  // Create sample article
  const article = await prisma.article.upsert({
    where: { slug: "welcome" },
    update: {},
    create: {
      title: "Welcome to Sels Pitts",
      slug: "welcome",
      excerpt: "Welcome to our portfolio gallery",
      content: "# Welcome\n\nThis is your first article. You can edit or delete it.",
      published: true,
    },
  });

  console.log({ admin, article });
}

main()
  .then(async () => {
    await prisma.$disconnect();
  })
  .catch(async (e) => {
    console.error(e);
    await prisma.$disconnect();
    process.exit(1);
  });
