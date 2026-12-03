# Firebase Cloud Run Deployment Guide

This guide walks you through deploying the sels-pitts Laravel application to Google Cloud Run.

## Prerequisites

1. **Google Cloud Project** - You already have one set up
2. **gcloud CLI** - Install from https://cloud.google.com/sdk/docs/install
3. **Docker** (optional, for local testing)
4. **A PostgreSQL or MySQL database** - Cloud SQL or external

## Setup Steps

### 1. Configure Google Cloud Project

```bash
# Set your project ID
export PROJECT_ID="your-project-id"
gcloud config set project $PROJECT_ID

# Enable required APIs
gcloud services enable run.googleapis.com
gcloud services enable cloudbuild.googleapis.com
gcloud services enable artifactregistry.googleapis.com
gcloud services enable sqladmin.googleapis.com  # If using Cloud SQL
```

### 2. Create a Cloud SQL Database (Recommended)

```bash
# Create a PostgreSQL instance
gcloud sql instances create sels-pitts-db \
  --database-version=POSTGRES_15 \
  --tier=db-f1-micro \
  --region=us-central1

# Create a database
gcloud sql databases create sels_pitts \
  --instance=sels-pitts-db

# Create a database user
gcloud sql users create laravel \
  --instance=sels-pitts-db \
  --password=YOUR_SECURE_PASSWORD
```

### 3. Configure Environment Variables

Create a `.env.cloud` file in your project root with Cloud Run settings:

```env
APP_NAME=SelsPitts
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_BASE64_ENCODED_KEY
APP_URL=https://sels-pitts-PROJECTID.run.app

# Database - Cloud SQL
DB_CONNECTION=pgsql
DB_HOST=/cloudsql/PROJECT_ID:us-central1:sels-pitts-db
DB_PORT=5432
DB_DATABASE=sels_pitts
DB_USERNAME=laravel
DB_PASSWORD=YOUR_SECURE_PASSWORD

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Mail (use SendGrid, AWS SES, or similar)
MAIL_MAILER=sendgrid
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="Sels Pitts"
SENDGRID_API_KEY=YOUR_SENDGRID_API_KEY

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=info

# Timezone
APP_TIMEZONE=UTC
```

### 4. Build and Deploy with Cloud Build

**Option A: Automatic deployment via GitHub**

1. Connect your GitHub repository to Cloud Build:
   ```bash
   gcloud builds connect --repository-name=sels-pitts \
     --repository-owner=dubuene \
     --region=us-central1 \
     --connection=github-connection
   ```

2. Create a Cloud Build trigger:
   ```bash
   gcloud builds triggers create github \
     --name=sels-pitts-deploy \
     --repo-name=sels-pitts \
     --repo-owner=dubuene \
     --branch-pattern=^main$ \
     --build-config=cloudbuild.yaml
   ```

**Option B: Manual deployment**

```bash
# Set your project ID
export PROJECT_ID="your-project-id"
export SERVICE_NAME="sels-pitts"
export REGION="us-central1"

# Build the image
gcloud builds submit \
  --config=cloudbuild.yaml \
  --substitutions=_SERVICE_NAME=$SERVICE_NAME,_REGION=$REGION

# Or build locally and push
docker build -t gcr.io/$PROJECT_ID/$SERVICE_NAME:latest .
docker push gcr.io/$PROJECT_ID/$SERVICE_NAME:latest

# Deploy to Cloud Run
gcloud run deploy $SERVICE_NAME \
  --image=gcr.io/$PROJECT_ID/$SERVICE_NAME:latest \
  --region=$REGION \
  --platform=managed \
  --allow-unauthenticated \
  --set-env-vars=APP_ENV=production \
  --service-account=default
```

### 5. Configure Cloud Run for Database Access

If using Cloud SQL:

```bash
gcloud run services update sels-pitts \
  --add-cloudsql-instances=PROJECT_ID:us-central1:sels-pitts-db \
  --region=us-central1
```

### 6. Set Environment Variables in Cloud Run

```bash
gcloud run services update sels-pitts \
  --set-env-vars=\
APP_ENV=production,\
APP_DEBUG=false,\
APP_URL=https://sels-pitts-PROJECTID.run.app,\
DB_CONNECTION=pgsql,\
DB_HOST=/cloudsql/PROJECT_ID:us-central1:sels-pitts-db,\
DB_PORT=5432,\
DB_DATABASE=sels_pitts,\
DB_USERNAME=laravel,\
SESSION_DRIVER=database,\
CACHE_STORE=database \
  --region=us-central1
```

**Don't forget to add sensitive variables securely:**

```bash
# Use Secret Manager for sensitive values
gcloud secrets create app-key --data-file=-
gcloud secrets create db-password --data-file=-

# Then reference in Cloud Run
gcloud run services update sels-pitts \
  --set-env-vars=APP_KEY=projects/PROJECT_ID/secrets/app-key/versions/latest \
  --region=us-central1
```

### 7. Initialize Database

After first deployment, run migrations:

```bash
# SSH into Cloud Run instance (requires gcloud auth application-default)
gcloud run services update sels-pitts \
  --set-env-vars=ARTISAN_SKIP_MIGRATION=false \
  --region=us-central1

# Or manually trigger:
# This will run when the container starts (see .docker/start.sh)
```

## Post-Deployment

### View Logs
```bash
gcloud run logs read sels-pitts --limit=50 --region=us-central1
```

### Monitor Performance
```bash
# View Cloud Run dashboard
gcloud run services describe sels-pitts --region=us-central1
```

### Update Application
```bash
# Push new code to main branch (if using GitHub trigger)
# Or manually rebuild:
gcloud builds submit --config=cloudbuild.yaml
```

## Troubleshooting

### Database connection errors
- Verify Cloud SQL instance is running
- Check database user password
- Ensure Cloud Run has access to Cloud SQL
- Review logs: `gcloud run logs read sels-pitts`

### Storage/file permission errors
- Use Cloud Storage instead of local filesystem
- Update `FILESYSTEM_DISK` to `gcs` with Cloud Storage

### Memory errors
- Increase Cloud Run memory allocation (default 256MB)
  ```bash
  gcloud run services update sels-pitts \
    --memory=1Gi \
    --region=us-central1
  ```

## Security Best Practices

1. ✅ Use Cloud Secret Manager for sensitive data
2. ✅ Enable VPC connector for database access
3. ✅ Set up Cloud Armor for DDoS protection
4. ✅ Use managed SSL certificates (automatic)
5. ✅ Enable Cloud Audit Logs
6. ✅ Regularly update base image: `gcloud run services update sels-pitts --no-gen2 --max-instances=100`

## Resources

- [Cloud Run Documentation](https://cloud.google.com/run/docs)
- [Cloud SQL Documentation](https://cloud.google.com/sql/docs)
- [Laravel on Google Cloud](https://cloud.google.com/solutions/app-dev/laravel)
