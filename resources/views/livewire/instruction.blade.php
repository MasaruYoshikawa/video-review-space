<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VideoReviewSpace - 操作方法</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @include('partials.head')
    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-zinc-100 flex p-6 lg:p-8 min-h-screen flex-col">

<div class="py-5">
    <div class="mx-auto max-w-4xl px-6 py-8 lg:px-10 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-xl shadow-sm space-y-10">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 dark:border-zinc-700 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">VideoReviewSpace 基本的な操作ガイド</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">動画プロジェクトの作成からカット比較・タイムコード付きレビュー・スケジュール管理まで</p>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="/" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">トップページ</a>
                <a href="{{ route('dashboard') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">ダッシュボード</a>
            </div>
        </div>

        <nav aria-label="目次" class="rounded-lg bg-zinc-50 dark:bg-zinc-800/60 p-5 border border-zinc-200 dark:border-zinc-700">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-zinc-300 mb-3">目次</h2>
            <ol class="space-y-1.5 list-decimal list-inside text-sm text-blue-600 dark:text-blue-400">
                <li><a href="#step1" class="hover:underline">動画プロジェクトを作成する</a></li>
                <li><a href="#step2" class="hover:underline">動画カットをアップロードする・メインカットを設定する</a></li>
                <li><a href="#step3" class="hover:underline">プレイヤー操作とタイムコード付きコメント</a></li>
                <li><a href="#step4" class="hover:underline">動画バージョン比較（並列比較・切替比較）</a></li>
                <li><a href="#step5" class="hover:underline">チーム（グループ）の作成・メンバー招待・メール通知</a></li>
                <li><a href="#step6" class="hover:underline">公開スケジュールの管理</a></li>
                <li><a href="#step7" class="hover:underline">プロジェクト・アカウントの削除に関するご注意</a></li>
            </ol>
        </nav>

        <section id="step1" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">1. 動画プロジェクトを作成する</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>左メニューの<strong>「動画プロジェクト」</strong>を開き、<strong>「プロジェクト追加」</strong>をクリックします。</li>
                <li><strong>プロジェクト名</strong>（例: 第12回 メイン動画）を入力し、必要に応じて<strong>公開予定日</strong>（<code>yyyy/mm/dd</code> 形式）を設定して<strong>「追加」</strong>をクリックします。</li>
                <li>作成したプロジェクトをクリックすると、編集・共有グループ設定・カット管理画面へ移動します。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step2" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">2. 動画カットをアップロードする・メインカットを設定する</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>プロジェクト編集画面の<strong>「カットを追加」</strong>をクリックします。</li>
                <li><strong>カット名</strong>（例: 初稿カット v1、テロップ修正版 v2）と任意の<strong>編集メモ</strong>を入力し、動画ファイルを選択してアップロードします。</li>
                <li>対応形式は <code>MP4 / MOV / WebM / MKV / M4V</code>（および <code>MP3 / WAV</code> 等の音声ファイル）です。大容量クラウドストレージ設定時はブラウザから直接アップロードされ、プロキシ動画やサムネイルが自動生成されます。</li>
                <li>一覧で<strong>「メインに設定」</strong>をクリックすると、承認済み・最新の基準バージョンとして<strong>「メインカット」</strong>バッジが付与され、先頭に固定されます。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step3" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">3. プレイヤー操作とタイムコード付きコメント</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>カット名をクリックすると、専用レビュープレイヤー画面が開きます。</li>
                <li>再生速度の切り替え（<code>0.75x</code>〜<code>2x</code>）や、<code>-5s</code> / <code>-1f</code> / <code>+1f</code> / <code>+5s</code> ボタンで細かく確認できます。</li>
                <li>キーボードショートカットにも対応しています：<code>J</code>（5秒戻す）、<code>K</code>（再生/一時停止）、<code>L</code>（5秒送る）、一時停止中に <code>,</code> / <code>.</code>（1コマ移動）。</li>
                <li>修正したい箇所で<strong>「現在のタイムコードを添付」</strong>をクリックしてからコメントを投稿すると、<code>@ 01:24</code> のようなタイムコード付きで保存されます。</li>
                <li>一覧上のタイムコードボタン（<code>▶ 01:24</code>）をクリックすると、その再生位置へすぐにジャンプして再生できます。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step4" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">4. 動画バージョン比較（並列比較・切替比較）</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>1つのプロジェクトにカットが2本以上ある場合、プロジェクト画面の下部に<strong>「動画バージョン比較」</strong>が表示されます。</li>
                <li><strong>並列比較（Side-by-Side）</strong>：カットAとカットBを左右に並べて<strong>「同時再生」</strong>や<strong>「BをAに同期」</strong>を行い、色味・テロップ・Bロールの違いを見比べられます。</li>
                <li><strong>切替比較</strong>：<strong>「再生位置を同期する」</strong>を有効にした状態で<strong>「A ↔ B 切替」</strong>を押すと、同じ再生位置のままカットを切り替えて確認できます。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step5" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">5. チーム（グループ）の作成・メンバー招待・メール通知</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>左メニューの<strong>「チーム / グループ」</strong>から<strong>「グループ追加」</strong>をクリックし、グループ名とタイプを選択します。
                    <ul class="mt-1 ms-6 list-disc space-y-1 text-sm text-gray-600 dark:text-zinc-400">
                        <li><strong>クリエイター / 編集チーム（Artist）</strong>：カットのアップロード・編集・ダウンロード・メイン設定が可能です。</li>
                        <li><strong>レビュアー / クライアント（Listener）</strong>：閲覧メニューから視聴とタイムコード付きコメント投稿のみ可能で、動画の追加・削除はできません。</li>
                    </ul>
                </li>
                <li>グループ編集画面で、VideoReviewSpaceに登録済みのメンバーのメールアドレスを入力して招待します。招待されたメンバーはダッシュボードで<strong>「参加する」</strong>をクリックして参加できます。</li>
                <li>プロジェクト編集画面の「グループ追加」から共有したいグループを追加すると、そのメンバーにプロジェクトが共有されます。</li>
                <li>グループ詳細画面のメール送信機能を使うと、参加済みメンバー全員へ一括で更新通知メールを送ることができます。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step6" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">6. 公開スケジュールの管理</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>左メニューの<strong>「公開スケジュール」</strong>から、参加中のチームごとの予定（撮影日・初稿締切・YouTube公開予定日など）をカレンダー上で共有できます。</li>
                <li>予定のドラッグ＆ドロップ移動、期間のリサイズ、クリックによる詳細編集・削除、タイトル検索に対応しています。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step7" class="space-y-3 pb-2">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">7. プロジェクト・アカウントの削除に関するご注意</h2>
            <div class="space-y-2 text-gray-700 dark:text-zinc-300 leading-relaxed">
                <p>1. <strong>プロジェクトを削除した場合</strong>：紐づいているすべてのカット（元ファイル・プレビュー用動画・サムネイル）およびコメントも完全に削除されます（他のチームメンバーが追加したカットやコメントも含まれます）。</p>
                <p>2. <strong>アカウントを削除した場合</strong>：ご自身が作成したプロジェクト・グループ内のすべてのカットとコメントに加え、他メンバーのプロジェクトにご自身がアップロードしたカットも削除されます。</p>
                <p class="text-sm text-gray-500 dark:text-zinc-400">※ 削除されたファイルやコメントは復元できません。チーム内で共有中のプロジェクトは削除前にメンバーへご確認ください。</p>
            </div>
        </section>

    </div>
</div>

</body>
</html>
