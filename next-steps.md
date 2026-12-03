# Next.js Migration - Setup Instructions

This project has been converted from Laravel to a full-stack Next.js application.

## 🚀 Quick Start

### 1. Install Dependencies
```bash
npm install
```

### 2. Set Up Environment
```bash
cp .env.example .env.local
# Edit .env.local with your database URL
```

### 3. Set Up Database
```bash
# Create PostgreSQL database (locally or on cloud)
# Update DATABASE_URL in .env.local

# Generate Prisma client
npm run db:generate

# Run migrations
npm run db:push

# (Optional) Seed initial data
npm run db:seed
```

### 4. Run Development Server
```bash
npm run dev
```

Visit http://localhost:3000

## 📁 Project Structure

```
src/
├── app/                    # Next.js app directory
│   ├── layout.tsx         # Root layout
│   ├── page.tsx           # Home page
│   ├── api/               # API routes
│   ├── auth/              # Authentication pages
│   ├── gallery/           # Gallery pages
│   └── admin/             # Admin panel
├── components/            # Reusable React components
├── lib/                   # Utility functions
└── types/                 # TypeScript types

prisma/
├── schema.prisma          # Database schema
└── seed.ts                # Seed data script
```

## 📋 Database Models

Migrated from Laravel to Prisma:
- **User** - Authentication and profile
- **Article** - Blog/portfolio articles
- **Rating** - Article ratings and comments
- **ImageNote** - Annotated images
- **Passkey** - WebAuthn passkey storage
- **VerificationToken** - Email verification

## 🔐 Authentication

Currently supports:
- Email/Password login via NextAuth.js
- Session management
- Protected routes

**To Add:**
- Passkey/WebAuthn support
- Two-factor authentication
- Registration flow

## 🎨 Styling

- Tailwind CSS 4.0
- Dark mode support (prefers-color-scheme)
- Forms plugin for styled inputs

## 🚢 Deployment to Firebase Hosting

```bash
# Build for production
npm run build

# Test production build locally
npm start

# Deploy to Firebase
firebase deploy --only hosting
```

## ⚙️ Configuration Files

- `next.config.ts` - Next.js configuration
- `tsconfig.json` - TypeScript configuration
- `tailwind.config.ts` - Tailwind CSS configuration
- `prisma/schema.prisma` - Database schema

## 🔄 Remaining Migration Tasks

- [ ] Convert auth pages (login, register, password reset)
- [ ] Create gallery/exhibit pages
- [ ] Create admin panel for article management
- [ ] Add image upload and annotation features
- [ ] Implement two-factor authentication
- [ ] Add passkey/WebAuthn support
- [ ] Create user settings pages
- [ ] Add image gallery component
- [ ] Set up API endpoints for all features

## 📚 Resources

- [Next.js Docs](https://nextjs.org/docs)
- [Prisma Docs](https://www.prisma.io/docs)
- [NextAuth.js Docs](https://next-auth.js.org)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)

## 🆘 Troubleshooting

**Database connection error:**
- Check `DATABASE_URL` in `.env.local`
- Ensure PostgreSQL is running
- Verify database exists

**NextAuth errors:**
- Generate `NEXTAUTH_SECRET`: `openssl rand -base64 32`
- Ensure `NEXTAUTH_URL` matches your app URL

**TypeScript errors:**
- Run `npm run db:generate` to update Prisma types
- Restart TypeScript server in your editor
