<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>VideoReviewSpace - 操作方法</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @include('partials.head')

    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 min-h-screen flex-col">

<div class="overflow-hidden bg-white py-5 sm:py-5">

    <div class="mx-auto max-w-7xl px-6 lg:px-8 border border-gray-200 rounded-lg shadow-sm ">
        <div class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base"><a href="/" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">VideoReviewSpace トップページ</a></div>
        <div class="py-5 ">
            <ul class="space-y-4 text-gray-500 list-disc list-inside dark:text-gray-400">
                <li class="font-semibold">
                    VideoReviewSpace 基本的な操作
                    <ol class="ps-5 mt-2 space-y-1 list-decimal list-inside">
                        <li><a href="#step1" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">動画プロジェクトの追加</a></li>
                        <li><a href="#step2" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">動画カットの追加</a></li>
                        <li><a href="#step3" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">チーム / グループの追加</a></li>
                        <li><a href="#step4" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">カットの共有とレビュー</a></li>
                        <li><a href="#step5" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">グループへの参加（他メンバー）</a></li>
                        <li><a href="#step6" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">プロジェクト・アカウントの削除に関するご注意</a></li>
                    </ol>
                </li>
            </ul>
        </div>

        <div>
            <p id="step1" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base">楽曲の追加</p>

            <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">1. 楽曲メニューを選択して、楽曲追加ボタンをクリックします。</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss11.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
                </div>
            </div>

            <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4 py-6">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-lg/8 text-gray-600  first-letter:font-bold  first-letter:text-green-600">2. 曲名を入れて、追加ボタンをクリックします。</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss12.png')}}" alt="screenshot" class="w-[30rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="500" height="200">
                </div>
            </div>

            <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4 py-6">
                <div class="lg:max-w-lg">
                    <p class="mt-6 text-lg/8 text-gray-600  first-letter:font-bold  first-letter:text-green-600">3. 楽曲が追加されます。</p>
                </div>
                <div class="col-span-3">
                    <img src="{{ asset('storage/ss13.png')}}" alt="screenshot" class="w-[30rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="500" height="200">
                </div>
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step2" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base py-8">デモの追加</p>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">1. デモを追加したい楽曲をクリックして、デモ追加ボタンを押します。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss21.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4 py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">2. デモ名を入力して、作成したデモファイルを添付し、追加をクリックします。</p>
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold ">添付可能なファイル形式例: mp4, mov, webm, mkv, m4v（mp3/wav等の音声も可）。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss22.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4 py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">3. デモが追加されます。Play Demoをクリックすると別タブにて添付したファイルが再生されます。</p>
                <p class="mt-6 text-lg/8 text-gray-600">※お使いのブラウザによって再生時の動作が異なる可能性があります。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss23.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step3" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base py-8">グループの追加</p>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">1. グループメニューを選択して、グループ追加ボタンをクリックします。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss31.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4  py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">2. グループ名を入力して、追加ボタンをクリックします。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss32.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4  py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">3. 追加されたグループ名をクリックします。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss33.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4  py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">4. グループに追加したいメンバーのメールアドレスを入力して、ユーザー招待をクリックします。</p>
                <p class="mt-6 text-lg/8 text-gray-600 ">※VideoReviewSpaceに存在するアカウントのメールアドレスのみ指定可能です。もし指定できない場合、メンバーにVideoReviewSpaceアカウントの作成を依頼してください。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss34.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4  py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">5. メンバーが参加待ちの状態で追加されます。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss35.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step4" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base py-8">デモの共有</p>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">1. 楽曲メニューから、共有したい楽曲を選択して、選択ボックスの中から、共有したいグループを選択し、グループ追加をクリックします。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss41.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4  py-10">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">2. 参加グループにグループが追加されます。</p>
                <p class="mt-6 text-lg/8 text-gray-600">こちらの例ではタローズに参加しているメンバー全員が、スローモーションという楽曲のデモを再生、追加することが出来るようになります。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss42.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step5" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base py-8">グループへの参加（他メンバー）</p>

        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div class="lg:max-w-lg">
                <p class="mt-6 text-lg/8 text-gray-600 first-letter:font-bold  first-letter:text-green-600">1. ログインした後のダッシュボードの画面で、現在招待されているグループが表示されます。</p>
                <p class="mt-6 text-lg/8 text-gray-600"> 参加するをクリックすると、グループ内で共有されているデモを再生、追加できます。</p>
            </div>
            <div class="col-span-3">
                <img src="{{ asset('storage/ss51.png')}}" alt="screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[50rem] md:-ml-4 lg:-ml-0" width="800" height="500">
            </div>
        </div>

        <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

        <p id="step6" class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-base py-8">楽曲・アカウントの削除に関するご注意</p>

        <div class="pb-10 space-y-4 text-lg/8 text-gray-600">
            <p class="first-letter:font-bold first-letter:text-green-600">1. 楽曲を削除した場合：その楽曲に登録されているすべてのデモ音源およびコメントもあわせて削除されます（他のグループメンバーが追加したデモやコメントも含まれます）。</p>
            <p class="first-letter:font-bold first-letter:text-green-600">2. アカウント（ユーザー）を削除した場合：ご自身が作成した楽曲・グループ、およびそれらに含まれるすべてのデモ音源・コメント（他のメンバーが追加したものを含む）に加えて、他のメンバーの楽曲にご自身がアップロードしたデモ音源・コメントも削除されます。</p>
            <p class="text-base text-gray-500">※削除された楽曲・デモ音源・コメントは復元できません。グループ内で共有している楽曲がある場合は、削除前に必要に応じてメンバーへご確認ください。</p>
        </div>
        {{-- <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-4 py-4">

            <div class="lg:max-w-lg">

                <h2 class="text-base/7 font-semibold text-indigo-600">楽曲を追加</h2>
                <p class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-5xl">A better workflow</p>
                <p class="mt-6 text-lg/8 text-gray-600">楽曲メニューを選択して、楽曲追加ボタンをクリックします。</p>
                <dl class="mt-10 max-w-xl space-y-8 text-base/7 text-gray-600 lg:max-w-none">

                    <div class="relative pl-9">
                    <dt class="inline font-semibold text-gray-900">
                        <svg class="absolute top-1 left-1 size-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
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
