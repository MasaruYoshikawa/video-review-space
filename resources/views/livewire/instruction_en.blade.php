<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Instruction</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @include('partials.head')

    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 min-h-screen flex-col">

<div class="py-5 overflow-hidden bg-white sm:py-5">

    <div class="px-6 mx-auto border border-gray-200 rounded-lg shadow-sm max-w-7xl lg:px-8 ">
        <div class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base">
            <a href="/changeToEN" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">VideoReviewSpace Top Page</a>
        </div>
        <div class="py-5 ">
            <ul class="space-y-4 text-gray-500 list-disc list-inside dark:text-gray-400">
                <li class="font-semibold">
                    VideoReviewSpace Basic Operation
                    <ol class="mt-2 space-y-1 list-decimal list-inside ps-5">
                        <li><a href="#step1" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Add Video Project</a></li>
                        <li><a href="#step2" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Upload Video Cut</a></li>
                        <li><a href="#step3" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Add Team / Group</a></li>
                        <li><a href="#step4" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Share &amp; Review Cut</a></li>
                        <li><a href="#step5" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Invite Member to Team</a></li>
                        <li><a href="#step6" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Notes on Deleting Projects &amp; Accounts</a></li>
                    </ol>
                </li>
            </ul>
        </div>

        <div>
            <p id="step1" class="mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Add Song</p>

            <div class="grid max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">1. Select the Song menu and click the Add Song button.</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss11en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
                </div>
            </div>

            <div class="grid max-w-2xl grid-cols-1 py-6 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">2. Enter the song name and optionally enter the Estimate completion date and click the Add button.</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss12en.png')}}" alt="screenshot" class="w-[30rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="500" height="200">
                </div>
            </div>

            <div class="grid max-w-2xl grid-cols-1 py-6 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">3. The song will be added.</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss13en.png')}}" alt="screenshot" class="w-[30rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="500" height="200">
                </div>
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step2" class="py-8 mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Add Demo</p>

        <div class="grid max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">1. Click on the song you want to add a demo to and press the Add Demo button.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss21en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">2. Enter a name for your demo, attach the demo file you created, and click Add.</p>
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold ">Supported video formats include: mp4, mov, webm, mkv, m4v (plus audio formats such as mp3/wav).</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss22en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">3. A demo will be added. Click Play Demo to play the attached file in a separate tab.</p>
                <p class="mt-6 text-gray-600 text-lg/8">*Music Play behavior may vary depending on the browser you are using.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss23en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step3" class="py-8 mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Add Group</p>

        <div class="grid max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">1. Select the Groups menu and click the Add Group button.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss31en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">2. Enter the group name and choose group type, then click the Add button.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss32en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">3. Click on the name of the group that was added.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss33en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">4. Select group and enter the email address of the person you want to add to the group and click Invite Member.</p>
                <p class="mt-6 text-gray-600 text-lg/8 ">*Only email addresses of accounts that exist in VideoReviewSpace can be specified. If you cannot specify one, please ask a member to create a VideoReviewSpace account.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss34en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">5. The member will be added in a waiting for join state.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss35en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step4" class="py-8 mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Share Demo</p>

        <div class="grid max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">1. From the song menu, select the song you want to share, select the group you want to share it with from the selection box, and click Add to Group.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss41en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="grid max-w-2xl grid-cols-1 py-10 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">2. The group will be added to your participating groups.</p>
                <p class="mt-6 text-gray-600 text-lg/8">In this example, all members of Taro's will be able to play and add the demo of the song Slow Motion.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss42en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step5" class="py-8 mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Joining a group (other members)</p>

        <div class="grid max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-gray-600 text-lg/8 first-letter:font-bold first-letter:text-green-600">1. Once you've logged in, the dashboard screen will show you the groups you're currently invited to.</p>
                <p class="mt-6 text-gray-600 text-lg/8">Click Join to play and add to the demos shared in the group.</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss51en.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step6" class="py-8 mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-base">Notes on Deleting Songs &amp; Accounts</p>

        <div class="pb-10 space-y-4 text-gray-600 text-lg/8">
            <p class="first-letter:font-bold first-letter:text-green-600">1. Deleting a Song: Deleting a song also permanently deletes all demos and comments attached to that song, including demos and comments added by other group members.</p>
            <p class="first-letter:font-bold first-letter:text-green-600">2. Deleting Your Account: Deleting your user account permanently deletes all songs and groups you created (along with every demo and comment inside those songs, even those uploaded by other members), as well as any demos and comments you uploaded to other members' songs.</p>
            <p class="text-base text-gray-500">* Deleted songs, demo audio files, and comments cannot be recovered. If you share songs with a group, please check with your group members before deleting.</p>
        </div>
        {{-- <div class="grid max-w-2xl grid-cols-1 py-4 mx-auto gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">

            <div class="lg:max-w-lg">

                <h2 class="font-semibold text-indigo-600 text-base/7">楽曲を追加</h2>
                <p class="mt-2 text-4xl font-semibold tracking-tight text-gray-900 text-pretty sm:text-5xl">A better workflow</p>
                <p class="mt-6 text-gray-600 text-lg/8">楽曲メニューを選択して、楽曲追加ボタンをクリックします。</p>
                <dl class="max-w-xl mt-10 space-y-8 text-gray-600 text-base/7 lg:max-w-none">

                    <div class="relative pl-9">
                    <dt class="inline font-semibold text-gray-900">
                        <svg class="absolute text-indigo-600 top-1 left-1 size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                        <path fill-rule="evenodd" d="M5.5 17a4.5 4.5 0 0 1-1.44-8.765 4.5 4.5 0 0 1 8.302-3.046 3.5 3.5 0 0 1 4.504 4.272A4 4 0 0 1 15 17H5.5Zm3.75-2.75a.75.75 0 0 0 1.5 0V9.66l1.95 2.1a.75.75 0 1 0 1.1-1.02l-3.25-3.5a.75.75 0 0 0-1.1 0l-3.25 3.5a.75.75 0 1 0 1.1 1.02l1.95-2.1v4.59Z" clip-rule="evenodd" />
                        </svg>
                        Push to deploy.
                    </dt>
                    <dd class="inline">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Maiores impedit perferendis suscipit eaque, iste dolor cupiditate blanditiis ratione.</dd>
                    </div>

                </dl>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss1.png')}}" alt="Product screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[57rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div> --}}

    </div>
</div>

</body>
</html>
