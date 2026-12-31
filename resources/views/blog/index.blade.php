<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('partials.head', [
      'pageTitle' => 'ブログ・お役立ち記事 | VideoReviewSpace',
      'pageDescription' => '動画編集の共有・レビュー効率化、Premiere Pro / DaVinci Resolveのマーカー活用、YouTube制作フロー改善など、クリエイター・編集者向けのお役立ち記事をまとめています。',
      'canonicalUrl' => route('blog.index'),
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet" />
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'VideoReviewSpace ブログ',
        'url' => route('blog.index'),
        'inLanguage' => 'ja',
        'description' => '動画編集の共有・レビュー効率化、Premiere Pro / DaVinci Resolveのマーカー活用、YouTube制作フロー改善に関する記事一覧。',
        'publisher' => [
          '@type' => 'Organization',
          'name' => 'Shiro Brave',
          'url' => route('home'),
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
  </head>
  <body class="min-h-screen bg-slate-50 text-gray-900 flex flex-col" style="font-family: 'Noto Sans JP', 'Hiragino Sans', 'Yu Gothic UI', 'Meiryo', sans-serif;">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold text-lg sm:text-xl text-gray-900 hover:text-pink-600 transition">
          <x-app-logo-icon class="h-7 w-7" />
          <span>VideoReviewSpace</span>
        </a>
        <nav class="flex items-center gap-4 text-sm font-medium">
          <a href="{{ route('blog.index') }}" class="text-pink-600 font-bold">ブログ</a>
          <a href="{{ route('instruction') }}" class="text-gray-600 hover:text-gray-900 hidden sm:inline">使い方</a>
          <a href="{{ route('register') }}" class="rounded-full bg-gradient-to-r from-[#d53369] to-[#daae51] text-white px-4 py-1.5 text-xs sm:text-sm font-bold shadow-sm hover:opacity-90 transition">
            無料で使ってみる
          </a>
        </nav>
      </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-10 sm:py-12">
      <nav aria-label="パンくずリスト" class="text-xs sm:text-sm text-gray-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-pink-600 hover:underline">ホーム</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">ブログ</span>
      </nav>

      <div class="mb-10">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">ブログ・お役立ち記事</h1>
        <p class="mt-3 text-gray-600 text-sm sm:text-base leading-relaxed">
          動画編集の共有・修正レビューの効率化や、Premiere Pro / DaVinci Resolve の活用テクニック、YouTube制作チームの進行管理ノウハウをお届けします。
        </p>
      </div>

      @if (empty($posts))
        <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-gray-500">
          記事はまだありません。
        </div>
      @else
        <div class="grid gap-6 md:grid-cols-2">
          @foreach ($posts as $post)
            <a href="{{ $post['url'] }}" class="group flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md hover:border-pink-300 transition">
              <div>
                <div class="flex items-center gap-2 mb-3 text-xs">
                  <span class="inline-block rounded-full bg-pink-50 text-pink-700 font-bold px-2.5 py-0.5 border border-pink-200">
                    {{ $post['category'] }}
                  </span>
                  <time datetime="{{ $post['date'] }}" class="text-gray-500">{{ $post['date'] }}</time>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-gray-900 group-hover:text-pink-600 transition leading-snug mb-2">
                  {{ $post['title'] }}
                </h2>
                @if ($post['description'] !== '')
                  <p class="text-sm text-gray-600 leading-relaxed line-clamp-3">
                    {{ $post['description'] }}
                  </p>
                @endif
              </div>
              <div class="mt-5 text-sm font-semibold text-pink-600 group-hover:translate-x-0.5 transition-transform">
                記事を読む →
              </div>
            </a>
          @endforeach
        </div>
      @endif

      <section class="mt-14 rounded-2xl bg-gradient-to-r from-[#d53369] to-[#daae51] p-8 sm:p-10 text-white text-center shadow-md">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">動画編集の共有と修正確認を、もっとラクに。</h2>
        <p class="text-white/90 text-sm sm:text-base max-w-2xl mx-auto mb-6 leading-relaxed">
          VideoReviewSpaceなら、映像への直接描画・タイムコード付きコメント・A/B動画比較・Premiere/DaVinciマーカー出力・AI動画レビューがすべて完全無料で使えます。
        </p>
        <a href="{{ route('home') }}" class="inline-block rounded-full bg-white text-gray-900 font-bold px-8 py-3.5 shadow hover:bg-gray-50 transition">
          無料で使ってみる
        </a>
      </section>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 flex flex-wrap items-center justify-between gap-4 text-sm text-gray-600">
        <span>© 2025 Shiro Brave All Rights Reserved.</span>
        <div class="flex items-center gap-5">
          <a href="{{ route('home') }}" class="hover:text-pink-600">ホーム</a>
          <a href="{{ route('about') }}" class="hover:text-pink-600">運営者情報</a>
          <a href="{{ route('instruction') }}" class="hover:text-pink-600">使い方</a>
          <a href="{{ route('tns.show') }}" class="hover:text-pink-600">ご利用規約</a>
          <a href="{{ route('privacypolicy') }}" class="hover:text-pink-600">プライバシーポリシー</a>
        </div>
      </div>
    </footer>
  </body>
</html>
