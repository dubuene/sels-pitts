# Laravel API Deployment Guide for Serverbyt.com

## Prerequisites
- SSH access to your Serverbyt account
- MySQL database created
- PHP 8.1+ with Composer

## Setup Instructions

### 1. Upload Project to Server
```bash
git clone https://github.com/dubuene/sels-pitts.git ~/public_html
cd ~/public_html
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
# Edit .env with your database credentials
```

### 4. Database Setup
```bash
php artisan migrate
```

### 5. Build Frontend
```bash
npm run build
```

### 6. Set Permissions
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 7. Configure Web Server
Your hosting should point public_html to the public/ folder

## API Endpoints

### Articles
- GET /api/articles - Get all published articles
- GET /api/articles/{id} - Get single article
- POST /api/articles - Create article (authenticated)
- PUT /api/articles/{id} - Update article (authenticated)
- DELETE /api/articles/{id} - Delete article (authenticated)

### Ratings
- POST /api/articles/{article}/ratings - Rate article (authenticated)
- DELETE /api/articles/{article}/ratings/{rating} - Delete rating (authenticated)

## Frontend Configuration
Update your React API calls from Firebase to Laravel endpoints

