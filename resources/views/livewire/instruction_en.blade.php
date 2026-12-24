<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'pageTitle' => 'User Guide | VideoReviewSpace',
            'pageDescription' => 'Step-by-step VideoReviewSpace user guide covering video projects, cut uploads, timecoded feedback, A/B version comparison, and release schedules.',
            'canonicalUrl' => route('instruction'),
        ])
    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-zinc-100 flex p-6 lg:p-8 min-h-screen flex-col">

<div class="py-5">
    <div class="mx-auto max-w-4xl px-6 py-8 lg:px-10 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-xl shadow-sm space-y-10">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 dark:border-zinc-700 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">VideoReviewSpace User Guide</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">How to manage video projects, cut revisions, timecoded feedback, A/B comparisons, and release schedules</p>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="/changeToEN" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Top Page</a>
                <a href="{{ route('dashboard') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
            </div>
        </div>

        <nav aria-label="Table of Contents" class="rounded-lg bg-zinc-50 dark:bg-zinc-800/60 p-5 border border-zinc-200 dark:border-zinc-700">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-zinc-300 mb-3">Contents</h2>
            <ol class="space-y-1.5 list-decimal list-inside text-sm text-blue-600 dark:text-blue-400">
                <li><a href="#step1" class="hover:underline">Create a Video Project</a></li>
                <li><a href="#step2" class="hover:underline">Upload Video Cuts &amp; Pin the Main Cut</a></li>
                <li><a href="#step3" class="hover:underline">Video Player Controls &amp; Timecoded Notes</a></li>
                <li><a href="#step4" class="hover:underline">A/B Video Cut Compare</a></li>
                <li><a href="#step5" class="hover:underline">Teams, Invitations &amp; Bulk Notifications</a></li>
                <li><a href="#step6" class="hover:underline">Production &amp; Release Schedule</a></li>
                <li><a href="#step7" class="hover:underline">Notes on Deleting Projects &amp; Accounts</a></li>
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
                <li>Supported formats include <code>MP4, MOV, WebM, MKV, M4V</code> (plus audio formats such as <code>MP3/WAV</code>). When cloud storage (R2/S3) is enabled, files upload directly from your browser with live progress, and queued <code>ffmpeg</code> workers generate poster thumbnails and web-playable H.264 proxies.</li>
                <li>Click <strong>Set Main</strong> on any cut to pin it as the approved <strong>Main Cut</strong> at the top of the project list.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step3" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">3. Video Player Controls &amp; Timecoded Notes</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Click any cut name to open the dedicated review player.</li>
                <li>Adjust playback speed (<code>0.75x</code>–<code>2x</code>) or step through edits using <code>-5s</code>, <code>-1f</code>, <code>+1f</code>, and <code>+5s</code> buttons.</li>
                <li>Keyboard shortcuts work whenever your cursor is outside text inputs: <code>J</code> (-5s), <code>K</code> (Play/Pause), <code>L</code> (+5s), and <code>,</code> / <code>.</code> (step 1 frame while paused).</li>
                <li>Click <strong>Pin current time</strong> to attach the player's current timestamp (e.g., <code>@ 01:24</code>) to your review note.</li>
                <li>Clicking any timestamp badge (<code>▶ 01:24</code>) in the feedback table jumps the video straight to that moment.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step4" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">4. A/B Video Cut Compare</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Whenever a project has two or more cuts, the <strong>A/B Video Cut Compare</strong> panel appears below the cut table.</li>
                <li><strong>Side-by-Side</strong>: Watch Cut A and Cut B together using <strong>Play Both</strong> and <strong>Sync B → A</strong> to compare color grading, captions, or pacing.</li>
                <li><strong>A/B Toggle</strong>: Keep <strong>Sync playback position</strong> checked and click <strong>Switch A ↔ B</strong> to swap between cuts at the exact same timestamp.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step5" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">5. Teams, Invitations &amp; Bulk Notifications</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Open <strong>Teams</strong> in the sidebar and click <strong>Add Group</strong>, then choose a team type:
                    <ul class="mt-1 ms-6 list-disc space-y-1 text-sm text-gray-600 dark:text-zinc-400">
                        <li><strong>Creator / Editor (Artist)</strong>: Full access to upload, edit, pin, download, and manage cuts.</li>
                        <li><strong>Reviewer / Client (Listener)</strong>: Read-only access from the Reviewer menu to watch cuts and post timecoded notes without upload or delete rights.</li>
                    </ul>
                </li>
                <li>Invite teammates by entering their email address—even if they do not have a VideoReviewSpace account yet, they will receive a registration invite link and join automatically after signing up. Existing users can accept invitations via <strong>Join</strong> on their Dashboard.</li>
                <li>On a project's edit page, select a team under <strong>Add Group</strong> to grant its members access.</li>
                <li>Use <strong>Send Email</strong> on a team page to notify all active members at once when a new cut is ready.</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step6" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">6. Production &amp; Release Schedule</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>Open <strong>Release Schedule</strong> in the sidebar to coordinate filming dates, rough-cut handoffs, sponsor checks, and YouTube publish dates per team.</li>
                <li>The interactive calendar supports drag-and-drop rescheduling, event resizing, click-to-edit details, and keyword search.</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step7" class="space-y-3 pb-2">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">7. Notes on Deleting Projects &amp; Accounts</h2>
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
