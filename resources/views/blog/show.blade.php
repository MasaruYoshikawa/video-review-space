<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('partials.head', [
      'pageTitle' => $post['title'] . ' | VideoReviewSpace',
      'pageDescription' => $post['description'] ?: $post['title'],
      'canonicalUrl' => $post['url'],
      'ogType' => 'article',
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet" />
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post['title'],
        'description' => $post['description'] ?: $post['title'],
        'datePublished' => $post['date'],
        'dateModified' => $post['updated'] ?: $post['date'],
        'articleSection' => $post['category'],
        'inLanguage' => 'ja',
        'mainEntityOfPage' => [
          '@type' => 'WebPage',
          '@id' => $post['url'],
        ],
        'image' => asset('images/cut-review-preview.png') . '?v=2',
        'author' => [
          '@type' => 'Organization',
          'name' => 'Shiro Brave',
          'url' => route('home'),
        ],
        'publisher' => [
          '@type' => 'Organization',
          'name' => 'Shiro Brave',
          'url' => route('home'),
          'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('titleheadericon.png') . '?v=2',
          ],
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
          [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'ホーム',
            'item' => route('home'),
          ],
          [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'ブログ',
            'item' => route('blog.index'),
          ],
          [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $post['title'],
            'item' => $post['url'],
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
        <nav class="flex items-center gap-4 text-sm font-medium">
          <a href="{{ route('blog.index') }}" class="text-pink-600 font-bold">ブログ</a>
          <a href="{{ route('instruction') }}" class="text-gray-600 hover:text-gray-900 hidden sm:inline">使い方</a>
          <a href="{{ route('register') }}" class="rounded-full bg-gradient-to-r from-[#d53369] to-[#daae51] text-white px-4 py-1.5 text-xs sm:text-sm font-bold shadow-sm hover:opacity-90 transition">
            無料で使ってみる
          </a>
        </nav>
      </div>
    </header>

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12">
      <nav aria-label="パンくずリスト" class="text-xs sm:text-sm text-gray-500 mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-pink-600 hover:underline">ホーム</a>
        <span>/</span>
        <a href="{{ route('blog.index') }}" class="hover:text-pink-600 hover:underline">ブログ</a>
        <span>/</span>
        <span class="text-gray-800 font-medium truncate max-w-xs sm:max-w-md">{{ $post['title'] }}</span>
      </nav>

      <article class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-10">
        <header class="border-b border-gray-200 pb-6 mb-8">
          <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm mb-3">
            <span class="inline-block rounded-full bg-pink-50 text-pink-700 font-bold px-3 py-0.5 border border-pink-200">
              {{ $post['category'] }}
            </span>
            <time datetime="{{ $post['date'] }}" class="text-gray-500">公開: {{ $post['date'] }}</time>
            @if ($post['updated'] && $post['updated'] !== $post['date'])
              <time datetime="{{ $post['updated'] }}" class="text-gray-500">更新: {{ $post['updated'] }}</time>
            @endif
          </div>
          <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-snug tracking-tight">
            {{ $post['title'] }}
          </h1>
          @if ($post['description'] !== '')
            <p class="mt-4 text-gray-600 text-sm sm:text-base leading-relaxed">
              {{ $post['description'] }}
            </p>
          @endif
        </header>

        <div class="text-gray-800 leading-relaxed text-[15px] sm:text-base space-y-5
          [&_h2]:text-xl [&_h2]:sm:text-2xl [&_h2]:font-bold [&_h2]:text-gray-900 [&_h2]:mt-10 [&_h2]:mb-4 [&_h2]:pb-2 [&_h2]:border-b [&_h2]:border-pink-200
          [&_h3]:text-lg [&_h3]:sm:text-xl [&_h3]:font-bold [&_h3]:text-gray-900 [&_h3]:mt-7 [&_h3]:mb-3
          [&_p]:my-4
          [&_ul]:list-disc [&_ul]:list-outside [&_ul]:pl-6 [&_ul]:space-y-1.5 [&_ul]:my-4
          [&_ol]:list-decimal [&_ol]:list-outside [&_ol]:pl-6 [&_ol]:space-y-1.5 [&_ol]:my-4
          [&_a]:text-pink-600 [&_a]:underline [&_a]:underline-offset-2 hover:[&_a]:text-pink-700
          [&_strong]:font-bold [&_strong]:text-gray-900
          [&_blockquote]:border-l-4 [&_blockquote]:border-pink-400 [&_blockquote]:bg-pink-50/50 [&_blockquote]:px-4 [&_blockquote]:py-3 [&_blockquote]:rounded-r-lg [&_blockquote]:text-gray-700 [&_blockquote]:my-5
          [&_code]:bg-gray-100 [&_code]:text-pink-700 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_code]:text-sm
          [&_pre]:bg-gray-900 [&_pre]:text-gray-100 [&_pre]:p-4 [&_pre]:rounded-xl [&_pre]:overflow-x-auto [&_pre]:my-5 [&_pre_code]:bg-transparent [&_pre_code]:text-gray-100 [&_pre_code]:p-0
          [&_table]:w-full [&_table]:border-collapse [&_table]:my-6 [&_table]:text-sm [&_table]:overflow-x-auto [&_table]:block sm:[&_table]:table
          [&_th]:bg-gray-100 [&_th]:border [&_th]:border-gray-200 [&_th]:px-3 [&_th]:py-2 [&_th]:text-left [&_th]:font-bold [&_th]:text-gray-900
          [&_td]:border [&_td]:border-gray-200 [&_td]:px-3 [&_td]:py-2 [&_td]:align-top
          [&_tbody_tr:last-child]:bg-pink-50/70 [&_tbody_tr:last-child_td]:border-pink-200 [&_tbody_tr:last-child_td]:text-pink-900 [&_tbody_tr:last-child_td]:font-semibold [&_tbody_tr:last-child_td:first-child]:text-[15px] [&_tbody_tr:last-child_td:first-child]:font-bold
          [&_hr]:border-gray-200 [&_hr]:my-8">
          {!! $post['html'] !!}
        </div>
      </article>

      <section class="mt-10 rounded-2xl bg-gradient-to-r from-[#d53369] to-[#daae51] p-8 sm:p-10 text-white text-center shadow-md">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">動画編集の共有・修正レビューを無料で始めよう</h2>
        <p class="text-white/90 text-sm sm:text-base max-w-2xl mx-auto mb-6 leading-relaxed">
          Premiere Pro・DaVinci Resolve・CapCutなど編集ソフト対応。映像への直接描画、修正済み管理、A/B動画比較、マーカー出力、AI動画レビューをブラウザだけで完結できます。
        </p>
        <a href="{{ route('home') }}" class="inline-block rounded-full bg-white text-gray-900 font-bold px-8 py-3.5 shadow hover:bg-gray-50 transition">
          無料で使ってみる
        </a>
      </section>

      @if (! empty($relatedPosts))
        <section class="mt-10">
          <h2 class="text-lg font-bold text-gray-900 mb-4">その他の記事</h2>
          <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($relatedPosts as $related)
              <a href="{{ $related['url'] }}" class="rounded-xl border border-gray-200 bg-white p-5 hover:border-pink-300 hover:shadow-sm transition">
                <div class="text-xs text-gray-500 mb-1">{{ $related['date'] }} ・ {{ $related['category'] }}</div>
                <div class="font-bold text-gray-900 leading-snug">{{ $related['title'] }}</div>
              </a>
            @endforeach
          </div>
        </section>
      @endif

      <div class="mt-8 text-center">
        <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 hover:underline">
          ← 記事一覧へ戻る
        </a>
      </div>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 flex flex-wrap items-center justify-between gap-4 text-sm text-gray-600">
        <span>© 2025 Shiro Brave All Rights Reserved.</span>
        <div class="flex items-center gap-5">
          <a href="{{ route('home') }}" class="hover:text-pink-600">ホーム</a>
          <a href="{{ route('blog.index') }}" class="hover:text-pink-600">ブログ</a>
          <a href="{{ route('about') }}" class="hover:text-pink-600">運営者情報</a>
          <a href="{{ route('instruction') }}" class="hover:text-pink-600">使い方</a>
          <a href="{{ route('tns.show') }}" class="hover:text-pink-600">ご利用規約</a>
        </div>
      </div>
    </footer>
  </body>
</html>
