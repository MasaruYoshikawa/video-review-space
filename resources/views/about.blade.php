<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @php
      $isEn = app()->getLocale() === 'en';
      $pageTitle = $isEn ? 'About | VideoReviewSpace' : '運営者情報 | VideoReviewSpace';
      $pageDescription = $isEn
        ? 'About VideoReviewSpace and its operator (Shiro Brave). Learn why we built this free browser-based video review & sharing service and our approach to security and data handling.'
        : 'VideoReviewSpace（ビデオレビュースペース）の運営者情報。屋号（Shiro Brave）・開発の背景・セキュリティ方針・公式SNS・お問い合わせ窓口をご案内します。';
    @endphp
    @include('partials.head', [
      'pageTitle' => $pageTitle,
      'pageDescription' => $pageDescription,
      'canonicalUrl' => route('about'),
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet" />
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'name' => $pageTitle,
        'url' => route('about'),
        'inLanguage' => $isEn ? 'en' : 'ja',
        'description' => $pageDescription,
        'mainEntity' => [
          '@type' => 'Organization',
          'name' => 'Shiro Brave',
          'url' => route('home'),
          'sameAs' => [
            'https://www.youtube.com/@VideoReviewSpace',
            'https://x.com/hub_demo',
            'https://github.com/MasaruYoshikawa/video-review-space',
          ],
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
  </head>
  <body class="min-h-screen bg-slate-50 text-gray-900 flex flex-col" style="font-family: 'Noto Sans JP', 'Hiragino Sans', 'Yu Gothic UI', 'Meiryo', sans-serif;">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold text-lg sm:text-xl text-gray-900 hover:text-pink-600 transition">
          <x-app-logo-icon class="h-7 w-7" />
          <span>VideoReviewSpace</span>
        </a>
        <nav class="flex items-center gap-3 sm:gap-4 text-sm font-medium">
          <a href="{{ route('blog.index') }}" class="text-gray-600 hover:text-gray-900 hidden sm:inline">{{ $isEn ? 'Blog' : 'ブログ' }}</a>
          <a href="{{ route('instruction') }}" class="text-gray-600 hover:text-gray-900 hidden sm:inline">{{ $isEn ? 'Guide' : '使い方' }}</a>
          <div class="inline-flex items-center rounded-full bg-gray-100 p-0.5 text-xs font-bold">
            <a href="{{ route('changeToJA', ['back' => 1]) }}" class="rounded-full px-2.5 py-1 {{ ! $isEn ? 'bg-pink-600 text-white' : 'text-gray-600 hover:text-pink-700' }}" rel="nofollow">日本語</a>
            <a href="{{ route('changeToEN', ['back' => 1]) }}" class="rounded-full px-2.5 py-1 {{ $isEn ? 'bg-pink-600 text-white' : 'text-gray-600 hover:text-pink-700' }}" rel="nofollow">EN</a>
          </div>
          <a href="{{ route('register') }}" class="rounded-full bg-gradient-to-r from-[#d53369] to-[#daae51] text-white px-4 py-1.5 text-xs sm:text-sm font-bold shadow-sm hover:opacity-90 transition">
            {{ $isEn ? 'Try Free' : '無料で使ってみる' }}
          </a>
        </nav>
      </div>
    </header>

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
      <nav aria-label="パンくずリスト" class="text-xs sm:text-sm text-gray-500 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-pink-600 hover:underline">{{ $isEn ? 'Home' : 'ホーム' }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $isEn ? 'About' : '運営者情報' }}</span>
      </nav>

      <section class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-10">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight mb-6 pb-4 border-b border-gray-200">
          {{ $isEn ? 'About VideoReviewSpace' : '運営者情報' }}
        </h1>

        <div class="rounded-xl bg-pink-50/60 border border-pink-200/80 p-5 sm:p-6 mb-8">
          <h2 class="text-base sm:text-lg font-bold text-pink-800 mb-3">
            {{ $isEn ? 'Message from the Developer' : '開発者メッセージ' }}
          </h2>
          @if ($isEn)
            <div class="space-y-3 text-gray-700 leading-relaxed text-sm sm:text-base">
              <p>Whenever people collaborate on video editing, two challenges always come up: giving clear revision instructions and keeping track of versions.</p>
              <p>Now that anyone can create videos easily with a wide range of tools, I started VideoReviewSpace so that both beginners and everyday creators—not just specialists—can share edits and collaborate through a simple, intuitive interface.</p>
              <p>We also added an AI video review feature powered by Gemini, which provides practical, timestamped feedback useful for newcomers and professionals alike. Please give it a try!</p>
            </div>
          @else
            <div class="space-y-3 text-gray-700 leading-relaxed text-sm sm:text-base">
              <p>動画の編集作業を共有する際、必ず課題になるのが「修正内容の指示」と「バージョン管理」です。</p>
              <p>さまざまなツールで誰もが手軽に動画を作れるようになった今、専門的な経験がない方や一般の方でも、シンプルな画面で迷わず編集作業を共有できるようにしたい——それが、VideoReviewSpaceを立ち上げたきっかけです。</p>
              <p>さらに、AIによる動画レビュー機能も搭載しており、動画制作に不慣れな方にとっても、プロとして活動されている方にとっても、客観的な振り返りや品質向上に役立つ機能を目指しています。ぜひ一度お試しください。</p>
            </div>
          @endif
        </div>

        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4">
          {{ $isEn ? 'Service & Operator Details' : 'サービス・運営概要' }}
        </h2>

        <div class="overflow-x-auto rounded-xl border border-gray-200">
          <table class="w-full text-left border-collapse text-sm sm:text-base">
            <tbody class="divide-y divide-gray-200">
              <tr>
                <th scope="row" class="w-1/3 bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Service Name' : 'サービス名' }}
                </th>
                <td class="px-4 py-3.5 text-gray-700">
                  VideoReviewSpace（ビデオレビュースペース）
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Operator' : '運営者（屋号）' }}
                </th>
                <td class="px-4 py-3.5 text-gray-700">
                  {{ $isEn ? 'Shiro Brave (Sole Proprietor / Developer: Shiro)' : 'Shiro Brave（個人事業主・開発者：シロ）' }}
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Official URL' : 'サービスURL' }}
                </th>
                <td class="px-4 py-3.5">
                  <a href="{{ route('home') }}" class="text-pink-600 hover:underline">{{ route('home') }}</a>
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Launched' : 'サービス開始' }}
                </th>
                <td class="px-4 py-3.5 text-gray-700">
                  {{ $isEn ? 'December 2026' : '2026年12月' }}
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Pricing' : '利用料金' }}
                </th>
                <td class="px-4 py-3.5 text-gray-700">
                  {{ $isEn ? 'Currently Free (no upfront or monthly fees)' : '現在・完全無料（初期費用・月額費用なし）' }}
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Security & Data Handling' : 'セキュリティ・データ管理' }}
                </th>
                <td class="px-4 py-3.5 text-gray-700 leading-relaxed">
                  {{ $isEn
                    ? 'All traffic is encrypted via HTTPS. Uploaded videos are stored in private cloud storage and served only to authorized members via short-lived signed URLs. Temporary video copies used for AI reviews are deleted automatically after analysis.'
                    : '通信はすべてHTTPS（TLS）で暗号化しています。アップロードされた動画は非公開クラウドストレージで保管し、認証・招待されたメンバーのみが有効期限付きの署名URL経由で視聴できます。AIレビュー時に一時送信される解析データも完了後に自動で削除されます。' }}
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Contact' : 'お問い合わせ' }}
                </th>
                <td class="px-4 py-3.5">
                  <a href="{{ route('inquiryNoAuth') }}" class="text-pink-600 hover:underline">
                    {{ $isEn ? 'Contact Form' : 'お問い合わせフォーム' }}
                  </a>
                </td>
              </tr>
              <tr>
                <th scope="row" class="bg-gray-50 px-4 py-3.5 font-semibold text-gray-900">
                  {{ $isEn ? 'Official Links' : '公式SNS・公開情報' }}
                </th>
                <td class="px-4 py-3.5 space-y-1">
                  <div><a href="https://x.com/hub_demo" target="_blank" rel="noopener" class="text-pink-600 hover:underline">X (Twitter) @hub_demo</a></div>
                  <div><a href="https://www.youtube.com/@VideoReviewSpace" target="_blank" rel="noopener" class="text-pink-600 hover:underline">YouTube @VideoReviewSpace</a></div>
                  <div><a href="https://github.com/MasaruYoshikawa/video-review-space" target="_blank" rel="noopener" class="text-pink-600 hover:underline">GitHub</a></div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <p class="mt-4 text-xs text-gray-500 leading-relaxed">
          {{ $isEn
            ? '* Because VideoReviewSpace is currently offered free of charge, no paid commercial transactions are conducted on this site.'
            : '※ 現在は全機能を無料で提供しているため、特定商取引法に基づく表記の対象となる有料取引は行っておりません。将来有料プランを導入する際は、法令に基づき必要な情報を事前に掲載いたします。' }}
        </p>
      </section>

      <section class="rounded-2xl bg-gradient-to-r from-[#d53369] to-[#daae51] p-8 text-white text-center shadow-md">
        <h2 class="text-2xl font-bold mb-3">{{ $isEn ? 'Start Reviewing Videos for Free' : 'まずは無料で使ってみてください' }}</h2>
        <p class="text-white/90 text-sm sm:text-base max-w-xl mx-auto mb-6">
          {{ $isEn
            ? 'Share cuts, draw directly on frames, export Premiere/DaVinci markers, and get AI review suggestions in one simple workspace.'
            : 'シンプルな画面で、動画の共有・直接描画・A/B比較・AI動画レビューをすぐにお試しいただけます。' }}
        </p>
        <a href="{{ route('home') }}" class="inline-block rounded-full bg-white text-gray-900 font-bold px-8 py-3 shadow hover:bg-gray-50 transition">
          {{ $isEn ? 'Go to Homepage' : '無料で使ってみる' }}
        </a>
      </section>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 flex flex-wrap items-center justify-between gap-4 text-sm text-gray-600">
        <span>© 2025 Shiro Brave All Rights Reserved.</span>
        <div class="flex flex-wrap items-center gap-5">
          <a href="{{ route('home') }}" class="hover:text-pink-600">{{ $isEn ? 'Home' : 'ホーム' }}</a>
          <a href="{{ route('blog.index') }}" class="hover:text-pink-600">{{ $isEn ? 'Blog' : 'ブログ' }}</a>
          <a href="{{ route('instruction') }}" class="hover:text-pink-600">{{ $isEn ? 'Guide' : '使い方' }}</a>
          <a href="{{ route('tns.show') }}" class="hover:text-pink-600">{{ $isEn ? 'Terms' : 'ご利用規約' }}</a>
          <a href="{{ route('privacypolicy') }}" class="hover:text-pink-600">{{ $isEn ? 'Privacy' : 'プライバシーポリシー' }}</a>
        </div>
      </div>
    </footer>
  </body>
</html>
