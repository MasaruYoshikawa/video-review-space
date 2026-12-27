# VideoReviewSpace

[![Tests](https://github.com/MasaruYoshikawa/video-review-space/actions/workflows/tests.yml/badge.svg)](https://github.com/MasaruYoshikawa/video-review-space/actions/workflows/tests.yml)
[![PHP 8.5](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Livewire 3.6](https://img.shields.io/badge/Livewire-3.6-FB70A9?logo=livewire&logoColor=white)](https://livewire.laravel.com/)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)

**Live Production App:** https://video-review-space.jp  
**Walkthrough Video (YouTube):** https://youtu.be/_LFPtfG40JA

VideoReviewSpace is a full-stack collaborative video review, revision feedback, and production scheduling web application built for YouTube creators, video editors, and clients/reviewers. Designed and operated solo in production on AWS, with full **English and Japanese** localization.

---

## System Architecture

```mermaid
flowchart LR
    Browser["Browser (Livewire 3 + Alpine.js + HTML5 Canvas)"]
    Nginx["AWS EC2 (Nginx + PHP 8.5-FPM)"]
    Worker["Supervisor Queue Worker (Laravel Queue)"]
    RDS["AWS RDS (MySQL)"]
    S3["Private AWS S3 / Cloudflare R2"]
    FFmpeg["FFmpeg / FFprobe"]
    Gemini["Google Gemini Files & GenerateContent API"]
    SES["Amazon SES (DKIM / SPF / DMARC)"]
    Google["Google OAuth 2.0 (Socialite)"]

    Browser -- "HTTPS (Let's Encrypt)" --> Nginx
    Browser -. "Direct Presigned PUT / Multipart Upload (up to 2 GB)" .-> S3
    Browser -. "Signed Temporary URL Video Streaming" .-> S3
    Nginx --> RDS
    Nginx --> Google
    Nginx -- "Dispatch Jobs" --> Worker
    Worker --> RDS
    Worker --> S3
    Worker --> FFmpeg
    Worker --> Gemini
    Worker --> SES
```

---

## Key Features & Engineering Highlights

### 1. Frame-Accurate Review Player & On-Video Drawing Annotations
- Inline HTML5 `<video>` player with NLE-style keyboard shortcuts (`J` / `K` / `L` shuttle, `,` / `.` frame step), variable playback speed (`0.75x`–`2x`), and clickable `@ mm:ss` timecoded comments.
- **On-Video Drawing Annotations:** Reviewers can draw arrows, rectangles, circles, and freehand strokes directly over a paused video frame on an HTML5 `<canvas>` overlay. Coordinates are stored as aspect-ratio-normalized `[0..1]` vector JSON (validated and sanitized server-side) so markings align accurately across any viewport size.
- **Comment Resolve Workflow:** Editors and comment authors can mark feedback as resolved/reopened and filter comments by status (`All` / `Unresolved` / `Resolved`).

### 2. A/B Cut Comparison & Version Management
- Organize edits into **Projects** with successive **Cuts** (`Rough Cut v1`, `Sponsor Read Fixed`, `Final Master`) and pin an approved **Main Cut**.
- Compare any two cuts side-by-side with synchronized playback or instant **A ↔ B** switching at the exact timestamp.

### 3. NLE Marker Export (Premiere Pro & DaVinci Resolve)
- One-click export of timecoded review notes directly into editing timelines:
  - **Adobe Premiere Pro CSV** (UTF-8 BOM encoded for reliable Japanese text import, with option to exclude resolved notes).
  - **DaVinci Resolve EDL** (CMX 3600 format with `ResolveColorRed` / `ResolveColorGreen` markers reflecting unresolved vs. resolved state).

### 4. Asynchronous AI Video Review (Gemini API)
- Editors can trigger an AI review per cut with selectable focus modes (`General`, `Hook & Pacing`, `Audio & Visuals`).
- A queued Laravel job streams the private cut from S3, downscales large files (`>18 MB`) to a compact 480p proxy with `ffmpeg`, uploads via the **Gemini Files API**, requests structured JSON output (overall score, summary, strengths, and chronological timestamped suggestions), and cleans up both remote Gemini files and local temporary files in a `finally` block.
- Suggestions link directly to the video timestamp and can be quoted into the revision comment box in one click. Protected by per-user daily quotas and maximum duration limits.

### 5. Direct-to-Cloud Large File Uploads & `ffmpeg` Proxy Pipeline
- **Direct Browser-to-Cloud Uploads:** Presigned S3/R2 PUT and Multipart Uploads (up to 2 GB per cut) avoid buffering large video files through PHP/Nginx, with server-side object-size verification upon completion.
- **Background Transcoding:** Queued `ffmpeg` / `ffprobe` jobs extract duration and resolution metadata, generate JPEG poster thumbnails, and transcode `.mov`/`.mkv`/non-H.264 uploads into web-optimized 1080p H.264 `+faststart` MP4 proxies.
- **Local Development Mode:** Supports private local storage with HTTP `Range` (`206 Partial Content`) byte-range seeking out of the box.

### 6. Role-Based Access Control & Frictionless Team Invitations
- **Creator / Editor Teams (`group_type = 1`):** Upload cuts, pin the Main Cut, trigger AI reviews, resolve feedback, download originals, and manage schedules.
- **Reviewer / Client Teams (`group_type = 2`):** Stream shared cuts, draw annotations, and post timecoded comments without upload/edit permissions.
- **Unregistered Email Invitations:** Invite collaborators even before they create an account; tokenized invitation links automatically attach them to the team upon email registration or Google OAuth sign-in.
- One-click bulk email notifications to active team members via queued Amazon SES mail.

### 7. Production & Release Calendar
- Interactive **FullCalendar v6** calendar for filming dates, edit handoffs, sponsor checks, and publish dates with drag-and-drop rescheduling and locale-aware date inputs (`yyyy/mm/dd` in Japanese, `dd/mm/yyyy` in English).

---

## Tech Stack

| Layer | Technologies |
| --- | --- |
| **Backend** | PHP 8.5, Laravel 13, Livewire 3.6, Laravel Queues, Laravel Socialite |
| **Frontend** | Flux UI v2, Tailwind CSS v4, Alpine.js, Vite 6, HTML5 Canvas, FullCalendar v6 |
| **Media & AI** | FFmpeg / FFprobe, Google Gemini Files & GenerateContent API (Structured JSON) |
| **Cloud & Infra** | AWS EC2 (Nginx + PHP-FPM + Supervisor), AWS RDS (MySQL), Private AWS S3 (or Cloudflare R2), Amazon SES, Let's Encrypt TLS |
| **Testing & CI** | Pest 5, GitHub Actions (automated test suite & Laravel Pint linter) |

---

## Security & Reliability Practices

- **Private Media Delivery:** All video files and thumbnails live in a private S3 bucket (no public ACLs) and are served exclusively via authorized, short-lived signed `temporaryUrl()` redirects.
- **Strict Authorization:** Ownership, active group membership, and editor vs. listener roles are enforced across HTTP controllers, Livewire actions, marker exports, and cloud upload endpoints (tentative/pending invitees are blocked).
- **Input & Payload Sanitization:** On-video canvas drawing JSON is strictly allow-listed by shape type, hex color format, point count, and clamped `[0..1]` coordinate bounds server-side.
- **Email Deliverability:** Transactional emails are delivered through Amazon SES with verified DKIM, custom `MAIL FROM`, SPF, and DMARC records.

---

## Automated Testing

The repository includes **80 automated Pest tests** (430+ assertions) run automatically in GitHub Actions on every push and pull request, covering:

- Authentication, Email Verification, Google OAuth account linking, and Terms of Service consent
- Role-based authorization (owners, editors, reviewers/listeners, tentative members, and outsiders)
- Direct cloud presign/multipart upload completion, size limits, signed playback, and HTTP `Range` seeking
- FFmpeg preview generation fallbacks and cleanup on cut/account deletion
- AI Video Review job lifecycle (faked Gemini Files API upload/poll/delete, structured JSON parsing, daily quotas, listener restriction)
- On-video drawing annotation sanitization, comment resolve/reopen workflow, and Premiere CSV / DaVinci EDL marker exports
- Unregistered group invitations, bulk team mail, calendar scheduling, and `en`/`ja` localization

Run the full test suite locally:

```bash
php artisan test
```

---

## Local Installation & Setup

### Prerequisites
- PHP 8.5+ with Composer
- Node.js 22+ and npm
- SQLite (default for local dev/testing) or MySQL
- `ffmpeg` and `ffprobe` (optional locally; required for video transcoding/thumbnails)

### Quick Start

```bash
git clone https://github.com/MasaruYoshikawa/video-review-space.git
cd video-review-space

composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

Start the local development server, queue worker, and Vite dev server:

```bash
composer run dev
```

### Optional Integrations (`.env`)
- **Cloud Storage (AWS S3 or Cloudflare R2):** Set `VIDEO_STORAGE_DISK=s3` (or `r2`) and configure `AWS_*` / `R2_*` credentials.
- **AI Video Review:** Set `GEMINI_API_KEY` (optional overrides: `GEMINI_VIDEO_MODEL`, `AI_REVIEW_DAILY_LIMIT`, `AI_REVIEW_MAX_DURATION_SECONDS`).
- **Google OAuth:** Set `GOOGLE_CLIENT_ID`, `GOOGLE_SECRET_ID`, and `GOOGLE_REDIRECT_URL`.
- **FFmpeg:** Set `FFMPEG_BINARY` and `FFPROBE_BINARY` if not on the system `PATH`.

---

## Copyright

All rights reserved. This repository is publicly visible for portfolio and code-review purposes only and is not licensed for commercial reuse or redistribution.
