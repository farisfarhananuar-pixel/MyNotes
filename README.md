# 🎨 SlideMaster — Interactive Slide Presentation Manager

A beautiful, colorful Laravel 11 web application for uploading and managing PDF/PowerPoint slides with interactive per-slide notes.

---

## ✨ Features

- 📁 Upload PDF or PPTX files (up to 100MB)
- 🖼️ PDF.js powered slide rendering — no server conversion needed
- 📝 Rich-text notes per slide (Quill editor)
- 💾 Auto-save notes (AJAX, every 1.5s after typing)
- 🔖 Bookmark slides
- 🏷️ Label slides (Important, Exam, Review, etc.)
- 🔍 Search across all notes
- 📤 Export notes as PDF
- 🌙 Dark mode toggle
- 🖥️ Presentation / fullscreen mode
- ⌨️ Keyboard navigation (← → arrows, F for fullscreen, Esc to exit)
- ⏱️ Built-in timer
- 🔢 Slide jump navigation
- 🔎 Zoom in/out

---

## 🚀 Local Setup

### Requirements
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, only if you extend Vite)

### Steps

```bash
# 1. Clone the repo
git clone https://github.com/yourname/slidemaster.git
cd slidemaster

# 2. Install PHP dependencies
composer install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Configure your database in .env
DB_DATABASE=slidemaster
DB_USERNAME=root
DB_PASSWORD=yourpassword

# 5. Run migrations
php artisan migrate

# 6. Create storage symlink
php artisan storage:link

# 7. Start development server
php artisan serve
```

Visit: http://localhost:8000

---

## 🚂 Deploy to Railway

### Prerequisites
- Railway account at https://railway.app
- GitHub repository with this code

### Steps

1. Push your code to GitHub:
```bash
git init
git add .
git commit -m "Initial SlideMaster setup"
git remote add origin https://github.com/YOUR_USERNAME/slidemaster.git
git push -u origin main
```

2. Go to [railway.app](https://railway.app) → New Project → Deploy from GitHub repo

3. Add a **MySQL** service in Railway

4. Set environment variables in Railway dashboard:
```
APP_NAME=SlideMaster
APP_ENV=production
APP_DEBUG=false
APP_KEY=                    ← Generate with: php artisan key:generate --show
APP_URL=https://your-railway-domain.up.railway.app

DB_CONNECTION=mysql
DB_HOST=                    ← From Railway MySQL service
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=                ← From Railway MySQL service

FILESYSTEM_DISK=public
SESSION_DRIVER=database
```

5. Railway auto-deploys from `main` branch. Done! 🎉

---

## 📂 Project Structure

```
slidemaster/
├── app/
│   ├── Http/Controllers/
│   │   ├── PresentationController.php   # Upload, view, delete
│   │   ├── NoteController.php           # CRUD notes, export PDF
│   │   └── SlideController.php          # Bookmark, labels, reorder
│   └── Models/
│       ├── Presentation.php
│       ├── Slide.php
│       ├── Note.php
│       └── SlideLabel.php
├── database/migrations/                  # All DB tables
├── resources/views/
│   ├── layouts/app.blade.php            # Main layout (dark mode, nav)
│   └── slides/
│       ├── index.blade.php              # Dashboard + upload
│       ├── view.blade.php               # Slide viewer + notes
│       └── export-notes.blade.php       # PDF export template
├── routes/web.php                        # All RESTful routes
├── nixpacks.toml                         # Railway build config
└── railway.json                          # Railway deploy config
```

---

## 🎨 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 |
| Frontend | Blade + Alpine.js |
| Styling | Tailwind CSS CDN |
| PDF Rendering | PDF.js 3.x |
| Rich Text | Quill.js |
| HTTP Requests | Axios |
| PDF Export | barryvdh/laravel-dompdf |
| Database | MySQL |
| Deployment | Railway + GitHub |

---

## 🔑 Keyboard Shortcuts

| Key | Action |
|-----|--------|
| `→` or `Space` | Next slide |
| `←` | Previous slide |
| `F` | Enter fullscreen presentation mode |
| `Esc` | Exit presentation mode |

---

## 📝 Notes

- Notes auto-save 1.5 seconds after you stop typing
- PPTX files are stored and downloadable, but rendered as PDF.js doesn't natively support PPTX — convert PPTX to PDF before uploading for full rendering support
- Storage is local by default; for production with Railway, ensure persistent volumes or configure S3

---

Made with ❤️ using Laravel + SlideMaster
