# M3arf - YouTube Course Scraper

A Laravel 12 application that automatically discovers and collects educational YouTube playlists using OpenAI to generate search queries and the YouTube Data API v3 to find matching playlists.

---

## Features

- Enter educational categories (one per line)
- OpenAI generates 10 course title queries per category
- YouTube Data API searches for 2 matching playlists per title
- Results stored in MySQL with de-duplication (unique playlist_id)
- Arabic RTL Bootstrap 5 UI with dark theme
- Category filter tabs and playlist cards with thumbnails

---

## Requirements

- PHP 8.2+
- Laravel 12
- MySQL / MariaDB
- OpenAI API key (GPT-3.5-turbo)
- YouTube Data API v3 key

---

## Setup

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Configure environment

Copy and edit the `.env` file:

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set:

```env
DB_DATABASE=m3arf_app
DB_USERNAME=root
DB_PASSWORD=

OPENAI_API_KEY=sk-...your-openai-key...
YOUTUBE_API_KEY=AIza...your-youtube-key...
```

### 3. Run migrations

```bash
php artisan migrate
```

This creates the `playlists` table with columns:
`id`, `playlist_id` (unique), `title`, `description`, `thumbnail`, `channel_name`, `category`, `video_count`, `created_at`, `updated_at`

### 4. Serve the application

```bash
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000)

---

## Getting API Keys

### OpenAI API Key
1. Go to [https://platform.openai.com/api-keys](https://platform.openai.com/api-keys)
2. Create a new secret key
3. Add it to `.env` as `OPENAI_API_KEY`

### YouTube Data API v3 Key
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a project (or select existing)
3. Enable "YouTube Data API v3"
4. Go to Credentials > Create Credentials > API Key
5. Add it to `.env` as `YOUTUBE_API_KEY`

---

## Usage

1. Open the app in your browser
2. Enter educational categories in the textarea (one per line), e.g.:
   ```
   Python Programming
   Web Development
   Machine Learning
   Digital Marketing
   ```
3. Click "ابدأ الجمع" (Start Fetching)
4. Wait while the app:
   - Calls OpenAI to generate 10 course titles per category
   - Searches YouTube for 2 playlists per title
   - Saves results to the database
5. Results appear as cards grouped by category tabs

---

## File Structure

```
app/
  Http/Controllers/PlaylistController.php  — main controller
  Models/Playlist.php                       — Eloquent model
  Services/AiService.php                    — OpenAI integration
  Services/YouTubeService.php               — YouTube API integration

database/migrations/
  2024_01_01_000000_create_playlists_table.php

resources/views/
  home.blade.php                            — full Arabic RTL UI

routes/
  web.php                                   — GET / and POST /fetch

config/
  services.php                              — openai + youtube keys
```

---

## Notes

- If `OPENAI_API_KEY` is not set, the app falls back to generic English title templates and still searches YouTube.
- If `YOUTUBE_API_KEY` is not set, no playlists are fetched (returns empty).
- Existing playlists are updated via `updateOrCreate` on `playlist_id` to avoid duplicates.
- Errors per title/category are logged to `storage/logs/laravel.log` and do not abort the whole batch.
