# Firebase + Next.js Deployment Guide

This guide walks you through deploying a Next.js app to Firebase with Firestore database.

## Prerequisites

1. Firebase project: `sels-pitts-26398` (already created)
2. Node.js 18+ installed
3. npm or yarn
4. Firebase CLI: `npm install -g firebase-tools`

## 🚀 Setup Steps

### 1. Enable Billing (Required for Next.js on Firebase)

Your Spark plan needs to be upgraded to Blaze (pay-as-you-go, but free tier still available):

1. Go to: https://console.firebase.google.com/project/sels-pitts-26398/billing/overview
2. Click "Upgrade to Blaze plan"
3. Add a payment method (you won't be charged for free tier usage)

### 2. Install Dependencies

```bash
npm install
```

### 3. Set Up Firebase CLI

```bash
# Login to Firebase
firebase login

# Set up project
firebase init

# When prompted:
# - Select: Hosting, Functions, Firestore
# - Use existing project: sels-pitts-26398
# - Language for functions: TypeScript (or JavaScript)
# - Setup Firestore: Yes
```

### 4. Configure Environment Variables

Get your Firebase credentials from: https://console.firebase.google.com/project/sels-pitts-26398/settings/general

Copy and fill in `.env.local`:

```env
# Firebase Config (from Console → Project Settings)
NEXT_PUBLIC_FIREBASE_API_KEY=
NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN=sels-pitts-26398.firebaseapp.com
NEXT_PUBLIC_FIREBASE_PROJECT_ID=sels-pitts-26398
NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET=sels-pitts-26398.appspot.com
NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID=
NEXT_PUBLIC_FIREBASE_APP_ID=

# Firebase Admin (from Console → Project Settings → Service Accounts)
# Download JSON key and extract values
FIREBASE_PROJECT_ID=sels-pitts-26398
FIREBASE_CLIENT_EMAIL=firebase-adminsdk-xxxxx@sels-pitts-26398.iam.gserviceaccount.com
FIREBASE_PRIVATE_KEY=-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n
```

### 5. Create Firestore Collections

The app uses these Firestore collections:

```
users/          → User profiles
articles/       → Blog articles
ratings/        → Article ratings
imageNotes/     → Annotated images
```

**To create them:**

1. Go to: https://console.firebase.google.com/project/sels-pitts-26398/firestore
2. Click "Create Database"
3. Start in production mode
4. Select region: `us-central1`
5. Database will auto-create when you add first document

### 6. Deploy to Firebase

```bash
# Build Next.js app
npm run build

# Deploy to Firebase Hosting
firebase deploy

# Or deploy everything (Hosting + Firestore rules + Functions)
firebase deploy --only hosting,firestore
```

Your app will be live at: **https://sels-pitts-26398.web.app**

## 🔑 Get Firebase Credentials

### For Client-side (.env.local - public):

1. Go to: https://console.firebase.google.com/project/sels-pitts-26398/settings/general
2. Copy config values for `NEXT_PUBLIC_*` variables

### For Server-side (.env.local - private):

1. Go to: https://console.firebase.google.com/project/sels-pitts-26398/settings/serviceaccounts/adminsdk
2. Click "Generate new private key"
3. Extract from JSON:
   ```
   project_id → FIREBASE_PROJECT_ID
   client_email → FIREBASE_CLIENT_EMAIL
   private_key → FIREBASE_PRIVATE_KEY
   ```

## 🛡️ Firestore Security Rules

The app includes security rules in `firestore.rules`:

- **Articles**: Published articles readable by all, editable by admin
- **Ratings**: User can rate articles, edit own ratings
- **Image Notes**: User can annotate images, edit own notes
- **Users**: Users can only read/write their own profile

Deploy rules:
```bash
firebase deploy --only firestore:rules
```

## 📊 Firestore Pricing

**Spark Plan (Free):**
- ✅ 1 GB storage
- ✅ 50k read operations/day
- ✅ 20k write operations/day
- ✅ 20k delete operations/day

**Blaze Plan (Pay-as-you-go):**
- Generous free tier covers most apps
- Only pay for usage beyond free tier
- Recommended for production

## 🔄 Development Workflow

```bash
# Start development server
npm run dev

# In another terminal, start Firebase Emulator
firebase emulators:start

# This runs local Firestore, Auth, Storage, Hosting for testing
```

Then visit: http://localhost:5000

## 🚢 Production Deployment

```bash
# Build and deploy to Firebase
npm run build
firebase deploy

# View live app
open https://sels-pitts-26398.web.app

# View Firebase Console
open https://console.firebase.google.com/project/sels-pitts-26398/overview
```

## 🆘 Troubleshooting

**"Blaze plan required" error:**
- Upgrade to Blaze: https://console.firebase.google.com/project/sels-pitts-26398/billing/overview

**Firestore permission denied:**
- Check security rules in `firestore.rules`
- Verify user is authenticated
- Check collection structure

**Environment variables not loading:**
```bash
# Restart dev server after changing .env.local
npm run dev
```

**Deployment fails:**
```bash
# Check logs
firebase deploy --debug

# Clear cache and rebuild
rm -rf .next
npm run build
firebase deploy
```

## 📚 Database Schema

### Users
```typescript
{
  id: string              // Firebase Auth UID
  email: string
  name?: string
  avatar?: string
  isAdmin: boolean
  createdAt: Timestamp
  updatedAt: Timestamp
}
```

### Articles
```typescript
{
  id: string              // Auto-generated
  title: string
  slug: string            // URL-friendly
  content: string         // Markdown
  excerpt?: string
  published: boolean
  createdAt: Timestamp
  updatedAt: Timestamp
}
```

### Ratings
```typescript
{
  id: string
  value: number           // 1-5
  comment?: string
  userId: string
  articleId: string
  createdAt: Timestamp
  updatedAt: Timestamp
}
```

### ImageNotes
```typescript
{
  id: string
  imageUrl: string
  note: string
  x: number               // X coordinate
  y: number               // Y coordinate
  userId: string
  createdAt: Timestamp
  updatedAt: Timestamp
}
```

## ✨ Next Steps

1. ✅ Install Firebase CLI: `npm install -g firebase-tools`
2. ✅ Upgrade to Blaze plan (free tier)
3. ✅ Configure environment variables
4. ✅ Create Firestore database
5. ✅ Deploy: `firebase deploy`
6. ✅ Visit: https://sels-pitts-26398.web.app

## 📖 Resources

- [Firebase Docs](https://firebase.google.com/docs)
- [Firebase CLI Reference](https://firebase.google.com/docs/cli)
- [Firestore Security Rules](https://firebase.google.com/docs/firestore/security/start)
- [Next.js + Firebase](https://nextjs.org/docs)
