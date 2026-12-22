# VideoReviewSpace 🎬

**Live Site:** https://video-review-space.jp

VideoReviewSpace is a collaborative video review, revision feedback, and release-schedule web application built for YouTube creators, video editors, and clients/sponsors (English + Japanese).

---

## 🌟 Key Features

### 🎬 Video Projects & Cuts
- Organize edits into **Video Projects** with target publish dates (`yyyy/mm/dd` in Japanese, `dd/mm/yyyy` in English).
- Upload successive **Video Cuts** (`Rough Cut v1`, `Sponsor Read Fixed`, `Final Master`) and pin the approved **Main Cut**.
- Stream cuts in an inline HTML5 `<video>` player with keyboard shortcuts (`J`/`K`/`L`, `,`/`.` frame step), playback speed controls (`0.75x`–`2x`), and clickable `@ mm:ss` timecoded revision comments.
- Compare any two cuts in **A/B Video Cut Compare** (Side-by-Side synchronized playback or instant A ↔ B toggle at the exact timestamp).

### ☁️ Large-File Cloud Storage & `ffmpeg` Previews
- Supports local private storage (`FILESYSTEM_DISK=local`) for development/testing with HTTP `Range` (`206 Partial Content`) seeking.
- Supports direct-to-cloud presigned PUT & S3/R2 Multipart Uploads (`VIDEO_STORAGE_DISK=r2` or `s3`) with short-lived signed `temporaryUrl()` playback redirects.
- Queued `ffmpeg` / `ffprobe` job extracts duration/resolution metadata, generates poster thumbnails, and transcodes `.mov`/`.mkv`/non-H.264 masters into web-playable 1080p H.264 `+faststart` MP4 proxies.

### 👥 Team & Reviewer Access Control
- **Creator / Editor** teams (`group_type = 1`): upload cuts, pin the Main Cut, download originals, and collaborate on schedules.
- **Reviewer / Client** teams (`group_type = 2`): preview shared cuts and post timecoded comments without edit/upload permissions.
- One-click bulk email notifications to active team members.

### 📅 Production & Release Calendar
- **FullCalendar** integration for filming dates, rough-cut handoffs, sponsor checks, and YouTube upload dates with drag-and-drop and resize support.

---

## 🛠 Tech Stack

- **Backend**: Laravel 13, PHP 8.6, Queued Jobs & Mail
- **Frontend**: Livewire 3.6, Flux UI v2, Tailwind CSS v4, Alpine.js, FullCalendar v6
- **Storage**: Local Private Disk or Cloudflare R2 / AWS S3 (`league/flysystem-aws-s3-v3`)
- **Testing**: Pest 5

---

## ⚙️ Installation & Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

For cloud video uploads (Cloudflare R2 or AWS S3), set `VIDEO_STORAGE_DISK=r2` (or `s3`) and configure `R2_*` / `AWS_*` credentials plus `FFMPEG_BINARY` and `FFPROBE_BINARY` for queue workers.

---

## 🧪 Testing

```bash
php artisan test
```
