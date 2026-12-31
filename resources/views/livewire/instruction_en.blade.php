<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'pageTitle' => 'User Guide | Free Video Editing Review & Sharing Service VideoReviewSpace',
            'pageDescription' => 'Step-by-step VideoReviewSpace user guide covering video projects, cut uploads, on-video drawing annotations, comment resolve workflow, Premiere Pro CSV / DaVinci Resolve EDL marker export, Gemini AI video reviews, A/B comparison, and release schedules.',
            'canonicalUrl' => route('instruction'),
        ])
        <script type="application/ld+json">
          {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'TechArticle',
            'headline' => 'VideoReviewSpace User Guide (Video Sharing, On-Video Drawing, AI Review & NLE Marker Export)',
            'description' => 'Official guide for VideoReviewSpace covering video projects, on-video drawing annotations, Premiere Pro CSV and DaVinci Resolve EDL marker exports, Gemini AI video reviews, and release schedules.',
            'inLanguage' => 'en',
            'url' => route('instruction'),
            'author' => ['@type' => 'Organization', 'name' => 'Shiro Brave'],
            'publisher' => ['@type' => 'Organization', 'name' => 'Shiro Brave', 'url' => route('home')],
            'dateModified' => '2026-12-29',
          ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-zinc-100 flex p-6 lg:p-8 min-h-screen flex-col">

<div class="py-5">
    <div class="mx-auto max-w-4xl px-6 py-8 lg:px-10 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-xl shadow-sm space-y-10">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 dark:border-zinc-700 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">VideoReviewSpace User Guide</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">How to share cuts, draw on-video annotations, export Premiere/DaVinci markers, run AI video reviews, compare versions A/B, and manage release schedules</p>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('changeToJA', ['back' => 1]) }}" rel="nofollow" class="rounded-full border border-gray-300 dark:border-zinc-600 px-3 py-1 text-xs font-semibold text-gray-700 dark:text-zinc-200 hover:bg-gray-100 dark:hover:bg-zinc-800">日本語</a>
                <a href="/changeToEN" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Top Page</a>
                <a href="{{ route('dashboard') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
            </div>
        </div>

        <div class="rounded-lg bg-pink-50/70 dark:bg-pink-950/20 p-4 border border-pink-200/80 dark:border-pink-800/40 text-sm text-gray-700 dark:text-zinc-300 space-y-1.5">
            <p class="font-semibold text-gray-900 dark:text-white">Official YouTube Walkthrough Videos (Japanese narration)</p>
            <ul class="list-disc list-inside space-y-1">
                <li><a href="https://youtu.be/_LFPtfG40JA" target="_blank" rel="noopener" class="text-pink-700 dark:text-pink-400 font-medium hover:underline">Full Walkthrough Video (~5 min)</a></li>
                <li><a href="https://www.youtube.com/watch?v=e165EWS3-hw" target="_blank" rel="noopener" class="text-pink-700 dark:text-pink-400 font-medium hover:underline">New Features Demo: On-Video Drawing, Comment Resolve, Premiere/DaVinci Markers &amp; AI Review (~2 min)</a></li>
            </ul>
        </div>

        <nav aria-label="Table of Contents" class="rounded-lg bg-zinc-50 dark:bg-zinc-800/60 p-5 border border-zinc-200 dark:border-zinc-700">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-zinc-300 mb-3">Contents</h2>
            <ol class="space-y-1.5 list-decimal list-inside text-sm text-blue-600 dark:text-blue-400">
                <li><a href="#step1" class="hover:underline">Create a Video Project</a></li>
                <li><a href="#step2" class="hover:underline">Upload Video Cuts &amp; Pin the Main Cut</a></li>
                <li><a href="#step3" class="hover:underline">Video Player Controls, Timecoded Notes &amp; On-Video Drawing</a></li>
                <li><a href="#step4" class="hover:underline">Comment Resolve Tracking &amp; Premiere Pro / DaVinci Resolve Marker Export</a></li>
                <li><a href="#step5" class="hover:underline">Gemini AI Video Review</a></li>
                <li><a href="#step6" class="hover:underline">A/B Video Cut Compare</a></li>
                <li><a href="#step7" class="hover:underline">Teams, Invitations &amp; Bulk Notifications</a></li>
                <li><a href="#step8" class="hover:underline">Production &amp; Release Schedule</a></li>
                <li><a href="#step9" class="hover:underline">Free Service Limits</a></li>
                <li><a href="#step10" class="hover:underline">Notes on Deleting Projects &amp; Accounts</a></li>
            </ol>
        </nav>

        <section id="step1" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">1. Create a Video Project</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Open <strong>Projects</strong> in the sidebar and click <strong>New Project</strong>.</li>
                <li>Enter a <strong>Project Title</strong> (for example, <em>Ep. 42 Main Video</em>), optionally set a <strong>Target Publish Date</strong> (<code>dd/mm/yyyy</code> in English, <code>yyyy/mm/dd</code> in Japanese), and click <strong>Create Project</strong>.</li>
                <li>Click the project title to manage shared teams, upload cuts, and compare versions.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step2" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">2. Upload Video Cuts &amp; Pin the Main Cut</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>On the project edit page, click <strong>Upload Cut</strong>.</li>
                <li>Enter a <strong>Cut Name</strong> (e.g., <em>Rough Cut v1</em>, <em>Sponsor Fix v2</em>) and optional <strong>Revision Notes</strong>, attach your video file, and submit.</li>
                <li>Supported formats include <code>MP4, MOV, WebM, MKV, M4V</code> (plus audio formats such as <code>MP3/WAV</code>). Exports from Adobe Premiere Pro, DaVinci Resolve, Final Cut Pro, CapCut, and After Effects all upload directly to cloud storage with automatic H.264 proxy and thumbnail generation.</li>
                <li>Click <strong>Set Main</strong> on any cut to pin it as the approved <strong>Main Cut</strong> at the top of the project list.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step3" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">3. Video Player Controls, Timecoded Notes &amp; On-Video Drawing</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Click any cut name to open the dedicated review player.</li>
                <li>Adjust playback speed (<code>0.75x</code>–<code>2x</code>) or step through edits using <code>-5s</code>, <code>-1f</code>, <code>+1f</code>, and <code>+5s</code> buttons.</li>
                <li>Keyboard shortcuts work whenever your cursor is outside text inputs: <code>J</code> (-5s), <code>K</code> (Play/Pause), <code>L</code> (+5s), and <code>,</code> / <code>.</code> (step 1 frame while paused).</li>
                <li>Click <strong>Pin current time</strong> to attach the player's current timestamp (e.g., <code>@ 01:24</code>) to your review note.</li>
                <li><strong>On-Video Drawing Annotations</strong>: Pause on any frame, click <strong>Draw on video</strong>, and draw arrows, rectangles, circles, or freehand sketches directly over the frame before submitting your comment. Clicking an annotated comment later jumps straight to that timestamp and replays the exact drawing.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step4" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">4. Comment Resolve Tracking &amp; Premiere Pro / DaVinci Resolve Marker Export</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li><strong>Resolve Workflow</strong>: Mark finished revision items as <strong>Resolved</strong> and switch between <strong>All</strong>, <strong>Unresolved</strong>, and <strong>Resolved</strong> filters so no client note is missed.</li>
                <li><strong>Premiere Pro CSV Markers</strong>: Click <strong>Premiere CSV</strong> above the comment table to download a UTF-8 BOM marker CSV ready to import into Adobe Premiere Pro.</li>
                <li><strong>DaVinci Resolve EDL Markers</strong>: Click <strong>DaVinci EDL</strong> to download a CMX 3600 EDL marker file (color-coded red for unresolved items and green for resolved items) for direct timeline import in DaVinci Resolve.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step5" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">5. Gemini AI Video Review</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>In the <strong>AI Video Review</strong> panel on a cut page, select a focus mode (<strong>General</strong>, <strong>Hook &amp; Pacing</strong>, or <strong>Audio &amp; Visuals</strong>) and click <strong>Run AI Review</strong>.</li>
                <li>Gemini AI analyzes both visuals and audio to return an <strong>overall score</strong>, <strong>strengths</strong>, and <strong>chronological timestamped improvement suggestions</strong>. Temporary media files sent for analysis are deleted automatically after completion.</li>
                <li>Click any suggested timestamp to jump directly to that second, or click <strong>Quote to comment</strong> to copy it into your revision comment box.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step6" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">6. A/B Video Cut Compare</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Whenever a project has two or more cuts, the <strong>A/B Video Cut Compare</strong> panel appears below the cut table.</li>
                <li><strong>Side-by-Side</strong>: Watch Cut A and Cut B together using <strong>Play Both</strong> and <strong>Sync B → A</strong> to compare color grading, captions, or pacing.</li>
                <li><strong>A/B Toggle</strong>: Keep <strong>Sync playback position</strong> checked and click <strong>Switch A ↔ B</strong> to swap between cuts at the exact same timestamp.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step7" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">7. Teams, Invitations &amp; Bulk Notifications</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Open <strong>Teams</strong> in the sidebar and click <strong>Add Group</strong>, then choose a team type:
                    <ul class="mt-1 ms-6 list-disc space-y-1 text-sm text-gray-600 dark:text-zinc-400">
                        <li><strong>Creator / Editor (Artist)</strong>: Full access to upload, edit, pin, download, trigger AI reviews, and manage cuts.</li>
                        <li><strong>Reviewer / Client (Listener)</strong>: Read-only access from the Reviewer menu to watch cuts, draw annotations, and post timecoded notes without upload or delete rights.</li>
                    </ul>
                </li>
                <li>Invite teammates by entering their email address—even if they do not have a VideoReviewSpace account yet, they will receive a registration invite link and join automatically after signing up. Existing users can accept invitations via <strong>Join</strong> on their Dashboard.</li>
                <li>On a project's edit page, select a team under <strong>Add Group</strong> to grant its members access.</li>
                <li>Use <strong>Send Email</strong> on a team page to notify all active members at once when a new cut is ready.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step8" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">8. Production &amp; Release Schedule</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Open <strong>Release Schedule</strong> in the sidebar to coordinate filming dates, rough-cut handoffs, sponsor checks, and YouTube publish dates per team.</li>
                <li>The interactive calendar supports drag-and-drop rescheduling, event resizing, click-to-edit details, and keyword search.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step9" class="space-y-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">9. Free Service Limits</h2>
            <p class="text-sm sm:text-base text-gray-700 dark:text-zinc-300 leading-relaxed">
                Because VideoReviewSpace is currently offered completely free of charge, the following limits apply to keep storage, processing, and AI usage sustainable for everyone.
            </p>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-700">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-800/70 border-b border-gray-200 dark:border-zinc-700">
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">Item</th>
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">Limit</th>
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-zinc-700 text-gray-700 dark:text-zinc-300">
                        <tr>
                            <td class="py-2.5 px-4 font-medium">Max upload file size per cut</td>
                            <td class="py-2.5 px-4"><strong>Up to 2 GB</strong> (2,048 MB)</td>
                            <td class="py-2.5 px-4">Maximum size for a single video upload</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">Max stored cuts per user</td>
                            <td class="py-2.5 px-4"><strong>Up to 15 cuts</strong></td>
                            <td class="py-2.5 px-4">Delete unused cuts anytime to free up slots</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">AI Video Review quota</td>
                            <td class="py-2.5 px-4"><strong>3 reviews / day</strong> per user</td>
                            <td class="py-2.5 px-4">Failed runs do not count against your daily quota</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">AI Video Review max duration</td>
                            <td class="py-2.5 px-4"><strong>Up to 15 minutes</strong> (900 s)</td>
                            <td class="py-2.5 px-4">Temporary media copies are deleted automatically after analysis</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400">
                * These limits may be adjusted in the future as capacity and service plans evolve.
            </p>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step10" class="space-y-3 pb-2">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">10. Notes on Deleting Projects &amp; Accounts</h2>
            <div class="space-y-2 text-gray-700 dark:text-zinc-300 leading-relaxed">
                <p>1. <strong>Deleting a Project</strong>: Permanently deletes all linked video cuts (originals, proxy files, and thumbnails) and review notes, including cuts or notes added by other team members.</p>
                <p>2. <strong>Deleting Your Account</strong>: Permanently deletes all projects and teams you created (along with every cut and note inside them), plus any cuts you uploaded to other members' projects.</p>
                <p class="text-sm text-gray-500 dark:text-zinc-400">* Deleted media files and review notes cannot be recovered. Please confirm with your team before deleting shared projects.</p>
            </div>
        </section>

    </div>
</div>

</body>
</html>
