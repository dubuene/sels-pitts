# Firebase Hosting Setup (Spark Plan)

This guide shows how to deploy your Laravel app's static assets to Firebase Hosting (free tier) while keeping the Laravel backend running separately.

## What's Included

- **Firebase Hosting** - Serves compiled assets (JS, CSS, images)
- **Asset caching** - Long-term caching for versioned assets
- **Security headers** - XSS, clickjacking, and content-type protections
- **SPA routing** - Rewrites all routes to index.html for Livewire

## Prerequisites

1. Firebase CLI installed: `npm install -g firebase-tools`
2. Node.js and npm (for building assets)
3. Composer (for Laravel)
4. Your Laravel app running locally or on a server

## Setup

### 1. Initialize Firebase (One-time)

```bash
# Install Firebase CLI
npm install -g firebase-tools

# Login to Firebase
firebase login

# This project is already configured via .firebaserc
# It points to: sels-pitts-26398
```

### 2. Build and Deploy Assets

```bash
# Install dependencies
npm install
composer install

# Build frontend assets
npm run build

# Deploy to Firebase Hosting
firebase deploy --only hosting
```

That's it! Your static files are now on Firebase Hosting.

### 3. Configure Your Laravel App

Update your `.env` to point to Firebase for static assets:

```env
# .env or .env.production
APP_URL=https://sels-pitts-26398.web.app
VITE_ASSET_URL=https://sels-pitts-26398.web.app

# Keep Laravel backend running locally or elsewhere
LARAVEL_BACKEND_URL=http://localhost:8000  # or your server URL
```

Your Laravel backend can run on:
- **Local machine** (`php artisan serve`)
- **Railway** (free tier)
- **Render** (free tier)
- **Heroku** (paid, but supports traditional apps)
- **Any server** with PHP support

## Deployment Workflow

### Quick Deploy Script

```bash
#!/bin/bash
# deploy.sh - Deploy to Firebase Hosting

# Build assets
npm run build

# Deploy to Firebase
firebase deploy --only hosting

echo "✅ Deployed to: https://sels-pitts-26398.web.app"
```

### Automated Deployment (CI/CD)

Create `.github/workflows/deploy-firebase.yml`:

```yaml
name: Deploy to Firebase

on:
  push:
    branches: [main]
    paths:
      - 'resources/**'
      - 'package.json'
      - 'vite.config.js'
      - '.github/workflows/deploy-firebase.yml'

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      
      - name: Setup Node
        uses: actions/setup-node@v3
        with:
          node-version: '20'
      
      - name: Build assets
        run: |
          npm ci
          npm run build
      
      - name: Deploy to Firebase
        uses: FirebaseExtended/action-hosting-deploy@v0
        with:
          repoToken: '${{ secrets.GITHUB_TOKEN }}'
          firebaseServiceAccount: '${{ secrets.FIREBASE_SERVICE_ACCOUNT }}'
          projectId: sels-pitts-26398
          channelId: live
```

## Monitor Deployments

```bash
# View Firebase Hosting deployments
firebase hosting:channel:list

# View live site
open https://sels-pitts-26398.web.app

# View Firebase Console
open https://console.firebase.google.com/project/sels-pitts-26398/hosting/sites
```

## Running Laravel Backend

### Option A: Local Development

```bash
# Terminal 1: Run Laravel
php artisan serve

# Terminal 2: Build assets on change
npm run dev
```

Then access:
- Laravel backend: http://localhost:8000
- Firebase assets: https://sels-pitts-26398.web.app (after deploy)

### Option B: Deploy Backend to Free Tier

**Railway.app** (recommended for Spark plan users):
```bash
railway login
railway init
railway up
```

**Render.com**:
```bash
# Connect your GitHub repo to Render
# Create new Web Service
# Point to your Laravel app
```

## Troubleshooting

### Assets not loading
- Verify Firebase deployment succeeded: `firebase hosting:channel:list`
- Check browser console for CORS errors
- Ensure VITE_ASSET_URL matches Firebase domain

### Laravel not connecting
- Check CORS is enabled in `config/cors.php`
- Verify backend URL in `.env`
- Check firewall/security group allows requests

### Build fails
- Run `npm install` to ensure dependencies
- Check Node version: `node --version` (needs v18+)
- Clear cache: `npm run build -- --force`

## Spark Plan Limits

**Firebase Hosting (Free tier)**:
- ✅ 10GB storage
- ✅ 360MB/day data transfer
- ✅ Custom domain support
- ✅ SSL certificate (automatic)
- ✅ CDN worldwide

**Perfect for static assets!** For typical web traffic, the free tier is very generous.

## Next Steps

1. Build assets: `npm run build`
2. Deploy: `firebase deploy --only hosting`
3. Set up Laravel backend on Railway/Render or run locally
4. Test your app: https://sels-pitts-26398.web.app
5. Configure GitHub Actions for automated deploys

## Resources

- [Firebase Hosting Docs](https://firebase.google.com/docs/hosting)
- [Firebase CLI Reference](https://firebase.google.com/docs/cli)
- [Firebase Pricing](https://firebase.google.com/pricing) (Spark plan is free!)
