<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'pageTitle' => '使い方・操作ガイド | 無料の動画編集共有サービス VideoReviewSpace',
            'pageDescription' => '無料動画編集共有サービス VideoReviewSpace の操作ガイド。動画プロジェクト作成、カット共有、映像への直接描画、修正済み管理、Premiere Pro CSV / DaVinci Resolve EDLマーカー書き出し、Gemini AI動画レビュー、A/Bバージョン比較、公開スケジュール管理の手順を解説します。',
            'canonicalUrl' => route('instruction'),
        ])
        <script type="application/ld+json">
          {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'TechArticle',
            'headline' => 'VideoReviewSpace 基本的な操作ガイド（動画編集共有・直接描画・AIレビュー・マーカー出力）',
            'description' => '無料動画編集共有サービス VideoReviewSpace の基本的な使い方から、映像への直接描画、Premiere Pro / DaVinci Resolve マーカー書き出し、Gemini AI動画レビューまでの手順をまとめた公式ガイド。',
            'inLanguage' => 'ja',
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
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">VideoReviewSpace 基本的な操作ガイド</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">動画編集の共有・映像への直接描画・Premiere/DaVinciマーカー出力・AI動画レビュー・スケジュール管理まで</p>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('changeToEN', ['back' => 1]) }}" rel="nofollow" class="rounded-full border border-gray-300 dark:border-zinc-600 px-3 py-1 text-xs font-semibold text-gray-700 dark:text-zinc-200 hover:bg-gray-100 dark:hover:bg-zinc-800">English</a>
                <a href="/" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">トップページ</a>
                <a href="{{ route('dashboard') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">ダッシュボード</a>
            </div>
        </div>

        <div class="rounded-lg bg-pink-50/70 dark:bg-pink-950/20 p-4 border border-pink-200/80 dark:border-pink-800/40 text-sm text-gray-700 dark:text-zinc-300 space-y-1.5">
            <p class="font-semibold text-gray-900 dark:text-white">公式YouTube解説動画（画面を見ながら確認できます）</p>
            <ul class="list-disc list-inside space-y-1">
                <li><a href="https://youtu.be/_LFPtfG40JA" target="_blank" rel="noopener" class="text-pink-700 dark:text-pink-400 font-medium hover:underline">基本の使い方・全体紹介動画（約5分）</a></li>
                <li><a href="https://www.youtube.com/watch?v=e165EWS3-hw" target="_blank" rel="noopener" class="text-pink-700 dark:text-pink-400 font-medium hover:underline">新機能紹介：映像への直接描画・修正済み管理・Premiere/DaVinciマーカー出力・AI動画レビュー（約2分）</a></li>
            </ul>
        </div>

        <nav aria-label="目次" class="rounded-lg bg-zinc-50 dark:bg-zinc-800/60 p-5 border border-zinc-200 dark:border-zinc-700">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-zinc-300 mb-3">目次</h2>
            <ol class="space-y-1.5 list-decimal list-inside text-sm text-blue-600 dark:text-blue-400">
                <li><a href="#step1" class="hover:underline">動画プロジェクトを作成する</a></li>
                <li><a href="#step2" class="hover:underline">動画カットをアップロードする・メインカットを設定する</a></li>
                <li><a href="#step3" class="hover:underline">プレイヤー操作・タイムコード付きコメント・映像への直接描画</a></li>
                <li><a href="#step4" class="hover:underline">コメントの修正済み管理と Premiere Pro / DaVinci Resolve マーカー書き出し</a></li>
                <li><a href="#step5" class="hover:underline">Gemini AI動画レビュー（タイムコード付き改善提案）</a></li>
                <li><a href="#step6" class="hover:underline">動画バージョン比較（並列比較・切替比較）</a></li>
                <li><a href="#step7" class="hover:underline">チーム（グループ）の作成・メンバー招待・メール通知</a></li>
                <li><a href="#step8" class="hover:underline">公開スケジュールの管理</a></li>
                <li><a href="#step9" class="hover:underline">無料サービスのご利用上限について</a></li>
                <li><a href="#step10" class="hover:underline">プロジェクト・アカウントの削除に関するご注意</a></li>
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
                <li>対応形式は <code>MP4 / MOV / WebM / MKV / M4V</code>（および <code>MP3 / WAV</code> 等の音声ファイル）です。Premiere Pro・DaVinci Resolve・Final Cut Pro・CapCutなど、どの編集ソフトで書き出した動画でもそのままアップロードでき、プロキシ動画やサムネイルが自動生成されます。</li>
                <li>一覧で<strong>「メインに設定」</strong>をクリックすると、承認済み・最新の基準バージョンとして<strong>「メインカット」</strong>バッジが付与され、先頭に固定されます。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step3" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">3. プレイヤー操作・タイムコード付きコメント・映像への直接描画</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>カット名をクリックすると、専用レビュープレイヤー画面が開きます。</li>
                <li>再生速度の切り替え（<code>0.75x</code>〜<code>2x</code>）や、<code>-5s</code> / <code>-1f</code> / <code>+1f</code> / <code>+5s</code> ボタンで細かく確認できます。</li>
                <li>キーボードショートカットにも対応しています：<code>J</code>（5秒戻す）、<code>K</code>（再生/一時停止）、<code>L</code>（5秒送る）、一時停止中に <code>,</code> / <code>.</code>（1コマ移動）。</li>
                <li>修正したい箇所で<strong>「現在のタイムコードを添付」</strong>をクリックしてからコメントを投稿すると、<code>@ 01:24</code> のようなタイムコード付きで保存されます。</li>
                <li><strong>映像への直接描画</strong>：一時停止した画面で<strong>「映像に描画」</strong>をクリックすると、<strong>矢印・四角・丸・ペン</strong>と色を選んで映像の上に直接マークを描けます。そのままコメントを追加するとタイムコードと一緒に保存され、あとから<strong>「描画あり」</strong>コメントをクリックするだけで該当秒数と描いた位置が一発で再現されます。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step4" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">4. コメントの修正済み管理と Premiere Pro / DaVinci Resolve マーカー書き出し</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li><strong>修正済みチェック＆絞り込み</strong>：編集が終わったコメントは<strong>「修正済みにする」</strong>をクリックして完了状態に切り替えられます。一覧上部のタブ（<strong>すべて / 未対応 / 修正済み</strong>）で絞り込めるため、修正漏れを防げます。</li>
                <li><strong>Adobe Premiere Pro 用マーカー CSV 出力</strong>：コメント一覧右上の<strong>「Premiere CSV」</strong>ボタンをクリックすると、タイムコード付きコメントを日本語対応（UTF-8 BOM）のCSVファイルとして書き出せます。Premiere Proのマーカーパネルからそのまま取り込めます。</li>
                <li><strong>DaVinci Resolve 用マーカー EDL 出力</strong>：<strong>「DaVinci EDL」</strong>ボタンをクリックすると、CMX 3600形式のEDLファイルを出力します（未対応コメントは赤、修正済みは緑マーカーで色分けされます）。DaVinci Resolveのタイムラインにインポートすれば、秒数を探す手間がなくなります。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step5" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">5. Gemini AI動画レビュー（タイムコード付き改善提案）</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>カット編集画面の<strong>「AI動画レビュー」</strong>パネルでレビュー観点（<strong>総合レビュー（YouTube向け）</strong> / <strong>冒頭フック・テンポ重視</strong> / <strong>音声・テロップ・見やすさ重視</strong>）を選び、<strong>「AIレビューを実行」</strong>をクリックします。</li>
                <li>Gemini AIが映像と音声の両方を解析し、<strong>総合スコア</strong>・<strong>良かった点</strong>・<strong>タイムコード付きの具体的な改善提案</strong>を自動生成します（解析に使用した動画データは完了後に自動で削除されます）。</li>
                <li>各提案の<strong>タイムコードボタン</strong>をクリックすると該当シーンへ即ジャンプでき、<strong>「コメント欄に引用」</strong>を押すとそのまま修正コメント欄へ転記してチームに共有できます。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step6" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">6. 動画バージョン比較（並列比較・切替比較）</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>1つのプロジェクトにカットが2本以上ある場合、プロジェクト画面の下部に<strong>「動画バージョン比較」</strong>が表示されます。</li>
                <li><strong>並列比較（Side-by-Side）</strong>：カットAとカットBを左右に並べて<strong>「同時再生」</strong>や<strong>「BをAに同期」</strong>を行い、色味・テロップ・Bロールの違いを見比べられます。</li>
                <li><strong>切替比較</strong>：<strong>「再生位置を同期する」</strong>を有効にした状態で<strong>「A ↔ B 切替」</strong>を押すと、同じ再生位置のままカットを切り替えて確認できます。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step7" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">7. チーム（グループ）の作成・メンバー招待・メール通知</h2>
            <ol class="space-y-2 list-decimal list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>左メニューの<strong>「チーム / グループ」</strong>から<strong>「グループ追加」</strong>をクリックし、グループ名とタイプを選択します。
                    <ul class="mt-1 ms-6 list-disc space-y-1 text-sm text-gray-600 dark:text-zinc-400">
                        <li><strong>クリエイター / 編集チーム（Artist）</strong>：カットのアップロード・編集・ダウンロード・メイン設定・AIレビュー実行が可能です。</li>
                        <li><strong>レビュアー / クライアント（Listener）</strong>：閲覧メニューから視聴・映像への直接描画・タイムコード付きコメント投稿のみ可能で、動画の追加・削除はできません。</li>
                    </ul>
                </li>
                <li>グループ編集画面で、メンバーのメールアドレスを入力して招待します（まだVideoReviewSpaceに未登録のメールアドレスでも招待メールを送れ、相手が無料登録するとそのままグループに参加できます）。登録済みメンバーはダッシュボードで<strong>「参加する」</strong>をクリックして参加できます。</li>
                <li>プロジェクト編集画面の「グループ追加」から共有したいグループを追加すると、そのメンバーにプロジェクトが共有されます。</li>
                <li>グループ詳細画面のメール送信機能を使うと、参加済みメンバー全員へ一括で更新通知メールを送ることができます。</li>
            </ol>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step8" class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">8. 公開スケジュールの管理</h2>
            <ul class="space-y-2 list-disc list-inside text-gray-700 dark:text-zinc-300 leading-relaxed">
                <li>左メニューの<strong>「公開スケジュール」</strong>から、参加中のチームごとの予定（撮影日・初稿締切・YouTube公開予定日など）をカレンダー上で共有できます。</li>
                <li>予定のドラッグ＆ドロップ移動、期間のリサイズ、クリックによる詳細編集・削除、タイトル検索に対応しています。</li>
            </ul>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step9" class="space-y-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">9. 無料サービスのご利用上限について</h2>
            <p class="text-sm sm:text-base text-gray-700 dark:text-zinc-300 leading-relaxed">
                VideoReviewSpaceは現在すべての機能を無料で提供しているため、安定したサーバー運用と公平な利用環境を保つ目的で、以下の上限を設けております。
            </p>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-700">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-800/70 border-b border-gray-200 dark:border-zinc-700">
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">項目</th>
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">上限</th>
                            <th class="py-2.5 px-4 font-semibold text-gray-900 dark:text-white">補足</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-zinc-700 text-gray-700 dark:text-zinc-300">
                        <tr>
                            <td class="py-2.5 px-4 font-medium">1回のアップロード最大サイズ</td>
                            <td class="py-2.5 px-4"><strong>最大 2 GB</strong>（2,048 MB）</td>
                            <td class="py-2.5 px-4">1カットあたりのファイルサイズ上限</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">1ユーザーの最大保存カット数</td>
                            <td class="py-2.5 px-4"><strong>最大 15 本</strong></td>
                            <td class="py-2.5 px-4">不要なカットを削除すれば新しく追加できます</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">AI動画レビューの利用回数</td>
                            <td class="py-2.5 px-4"><strong>1日 3 回まで</strong> / ユーザー</td>
                            <td class="py-2.5 px-4">エラーで失敗した実行は回数にカウントされません</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-medium">AI動画レビューの対象動画の長さ</td>
                            <td class="py-2.5 px-4"><strong>最大 15 分</strong>（900 秒）</td>
                            <td class="py-2.5 px-4">解析用の一時データは完了後に自動削除されます</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400">
                ※ 上限値は今後の運用状況やプラン設計に応じて変更される場合があります。
            </p>
        </section>

        <hr class="border-gray-200 dark:border-zinc-700">

        <section id="step10" class="space-y-3 pb-2">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">10. プロジェクト・アカウントの削除に関するご注意</h2>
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
