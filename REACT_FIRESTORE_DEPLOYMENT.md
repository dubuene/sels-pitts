# React + Firestore on Firebase Spark Plan

This is a **React SPA** using **Firestore** that runs entirely on Firebase's **FREE Spark plan**.

## ✅ What You Get (FREE Tier)

- React SPA with Vite
- Firestore database (1 GB storage)
- Firebase Authentication
- Firebase Hosting (unlimited sites)
- Global CDN
- SSL certificate

**Cost: $0/month** ✨

---

## 🚀 Quick Start

### 1. Install Dependencies

```bash
npm install
```

### 2. Configure Firebase

Create `.env.local`:

```env
VITE_FIREBASE_API_KEY=
VITE_FIREBASE_AUTH_DOMAIN=sels-pitts-26398.firebaseapp.com
VITE_FIREBASE_PROJECT_ID=sels-pitts-26398
VITE_FIREBASE_STORAGE_BUCKET=sels-pitts-26398.appspot.com
VITE_FIREBASE_MESSAGING_SENDER_ID=
VITE_FIREBASE_APP_ID=
```

Get these from: https://console.firebase.google.com/project/sels-pitts-26398/settings/general

### 3. Build

```bash
npm run build
```

Output: `dist/` folder (ready to deploy)

### 4. Deploy to Firebase

```bash
firebase deploy --only hosting:site1
```

**Live at:** `https://sels-pitts-26398.web.app`

---

## 📂 Project Structure

```
src/
├── App.tsx              # Main app with routing
├── main.tsx             # Entry point
├── index.css            # Tailwind CSS
├── lib/
│   └── firebase.ts      # Firebase config
├── pages/
│   ├── Home.tsx         # Landing page
│   ├── Gallery.tsx      # Articles gallery
│   ├── Dashboard.tsx    # User dashboard
│   └── auth/
│       ├── Login.tsx
│       └── Register.tsx
├── components/
│   └── Navbar.tsx       # Navigation
└── types/
    └── firestore.ts     # TypeScript types

dist/                    # Build output (deployed to Firebase)
```

---

## 🌍 Multiple Sites on ONE Project

Want to host multiple sites on the same Spark plan? Easy!

### Add Another Site

1. **In firebase.json**, add another hosting target:

```json
{
  "hosting": [
    {
      "target": "site1",
      "public": "dist",
      "rewrites": [{"source": "**", "destination": "/index.html"}]
    },
    {
      "target": "site2",
      "public": "dist",
      "rewrites": [{"source": "**", "destination": "/index.html"}]
    }
  ]
}
```

2. **Link custom domains** in Firebase Console:
   - site1 → domain1.com
   - site2 → domain2.com
   - site3 → domain3.com

3. **Deploy**:
```bash
firebase deploy --only hosting
# Deploys all sites at once
```

---

## 🔐 Firebase Security

Your app has Firestore security rules in `firestore.rules`:

```firestore-rules
// Published articles: readable by all
match /articles/{articleId} {
  allow read: if resource.data.published == true;
}

// Users: readable/writable by own profile
match /users/{userId} {
  allow read, write: if request.auth.uid == userId;
}
```

---

## 🛠️ Development

### Local Development

```bash
npm run dev
```

Runs on: `http://localhost:3000`

### With Firebase Emulator

```bash
# Terminal 1: React dev server
npm run dev

# Terminal 2: Firebase Emulator
firebase emulators:start

# Then visit: http://localhost:5000
```

---

## 📊 Firestore Collections

Your app queries these collections:

### Articles
```
collection: articles
├── id: document ID
├── title: string
├── slug: string
├── content: string
├── excerpt?: string
├── published: boolean
├── createdAt: timestamp
└── updatedAt: timestamp
```

**Query example:**
```typescript
const articles = query(
  collection(db, 'articles'),
  where('published', '==', true)
)
```

### Users
```
collection: users
├── id: Firebase Auth UID
├── email: string
├── name?: string
├── isAdmin: boolean
├── createdAt: timestamp
└── updatedAt: timestamp
```

---

## 🔄 Deploy Process

```bash
# 1. Build the app
npm run build

# 2. Deploy to Firebase Hosting
firebase deploy --only hosting:site1

# 3. Done! Check your site
open https://sels-pitts-26398.web.app
```

---

## 🚨 Troubleshooting

### "npm install fails"
```bash
# Clear cache and retry
npm cache clean --force
npm install
```

### "Firebase not found"
```bash
# Install Firebase CLI
npm install -g firebase-tools

# Login
firebase login

# Check project
firebase use sels-pitts-26398
```

### "Firestore permission denied"
- Check security rules in `firestore.rules`
- Verify user is authenticated
- Check collection structure in Firebase Console

### "React not loading"
- Check browser console for errors
- Verify build succeeded: `npm run build`
- Check Firebase hosting logs: `firebase hosting:channel:list`

---

## 📈 Spark Plan Limits

**Per Firebase Project:**
- 1 GB Firestore storage
- 50k Firestore reads/day
- 20k Firestore writes/day
- 5 GB Cloud Storage
- Unlimited Firebase Auth users

**Multiple sites share these limits**, so budget accordingly.

For example, if you host 3 sites on one project:
- 50k reads/day total (not per site)
- 20k writes/day total (not per site)

---

## 🎯 Next Steps

1. ✅ Install dependencies: `npm install`
2. ✅ Get Firebase config from Console
3. ✅ Create `.env.local` with credentials
4. ✅ Build: `npm run build`
5. ✅ Deploy: `firebase deploy --only hosting:site1`
6. ✅ Visit: https://sels-pitts-26398.web.app

---

## 📚 Resources

- [React Docs](https://react.dev)
- [Vite Docs](https://vitejs.dev)
- [Firebase Docs](https://firebase.google.com/docs)
- [Firestore Docs](https://firebase.google.com/docs/firestore)
- [Tailwind CSS](https://tailwindcss.com)
