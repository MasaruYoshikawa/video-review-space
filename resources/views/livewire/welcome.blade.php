<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('partials.head', [
      'pageTitle' => __('welcome.title'),
      'pageDescription' => __('welcome.meta_description'),
      'canonicalUrl' => route('home'),
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Source+Sans+Pro:wght@400;700&display=swap" rel="stylesheet" />
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => 'VideoReviewSpace',
        'alternateName' => ['ビデオレビュースペース', '動画編集共有サービス VideoReviewSpace'],
        'url' => route('home'),
        'applicationCategory' => 'MultimediaApplication',
        'operatingSystem' => 'Web',
        'inLanguage' => ['ja', 'en'],
        'description' => __('welcome.meta_description'),
        'image' => asset('images/cut-review-preview.png') . '?v=2',
        'sameAs' => [
          'https://www.youtube.com/@VideoReviewSpace',
          'https://x.com/hub_demo',
          'https://github.com/MasaruYoshikawa/video-review-space',
        ],
        'publisher' => [
          '@type' => 'Organization',
          'name' => 'Shiro Brave',
          'url' => route('home'),
          'sameAs' => [
            'https://www.youtube.com/@VideoReviewSpace',
            'https://x.com/hub_demo',
            'https://github.com/MasaruYoshikawa/video-review-space',
          ],
        ],
        'featureList' => [
          __('welcome.function1_title'),
          __('welcome.function2_title'),
          __('welcome.function3_title'),
          __('welcome.function4_title'),
          __('welcome.function5_title'),
          __('welcome.function6_title'),
        ],
        'offers' => [
          '@type' => 'Offer',
          'price' => '0',
          'priceCurrency' => 'JPY',
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'VideoReviewSpace Official Demo Videos',
        'itemListElement' => [
          [
            '@type' => 'VideoObject',
            'position' => 1,
            'name' => 'VideoReviewSpace 使い方・全体紹介動画（無料動画編集共有サービス）',
            'description' => 'YouTubeクリエイター・動画編集者向けの無料動画レビュー・共有サービス「VideoReviewSpace」の基本的な使い方紹介動画。',
            'thumbnailUrl' => 'https://i.ytimg.com/vi/_LFPtfG40JA/hqdefault.jpg',
            'uploadDate' => '2026-12-26',
            'embedUrl' => 'https://www.youtube.com/embed/_LFPtfG40JA',
            'contentUrl' => 'https://youtu.be/_LFPtfG40JA',
          ],
          [
            '@type' => 'VideoObject',
            'position' => 2,
            'name' => 'VideoReviewSpace 新機能紹介（映像への直接描画・AI動画レビュー・Premiere/DaVinciマーカー出力）',
            'description' => '映像への直接描画、コメント修正済み管理、Premiere Pro CSV / DaVinci Resolve EDLマーカー書き出し、Gemini AI動画レビューの使い方を2分で紹介。',
            'thumbnailUrl' => 'https://i.ytimg.com/vi/e165EWS3-hw/hqdefault.jpg',
            'uploadDate' => '2026-12-28',
            'embedUrl' => 'https://www.youtube.com/embed/e165EWS3-hw',
            'contentUrl' => 'https://www.youtube.com/watch?v=e165EWS3-hw',
          ],
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
          [
            '@type' => 'Question',
            'name' => __('welcome.faq1_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => __('welcome.faq1_a')],
          ],
          [
            '@type' => 'Question',
            'name' => __('welcome.faq2_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => __('welcome.faq2_a')],
          ],
          [
            '@type' => 'Question',
            'name' => __('welcome.faq3_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => __('welcome.faq3_a')],
          ],
          [
            '@type' => 'Question',
            'name' => __('welcome.faq4_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => __('welcome.faq4_a')],
          ],
        ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <style>
      .gradient {
        background: linear-gradient(90deg, #d53369 0%, #daae51 100%);
      }
    </style>

  </head>
  <body class="leading-normal tracking-normal text-white gradient" style="font-family: 'Noto Sans JP', 'Source Sans Pro', 'Hiragino Sans', 'Yu Gothic UI', 'Meiryo', sans-serif;">
    <!--Nav-->
    <nav id="header" class="fixed w-full z-30 top-0 text-white">
      <div class="w-full container mx-auto flex flex-wrap items-center justify-between mt-0 py-2">
        <div class="pl-4 flex items-center">
          <a class="toggleColour text-white no-underline hover:no-underline font-bold text-2xl lg:text-4xl" href="#">
            <!--Icon from: http://www.potlabicons.com/ -->
            {{-- <svg class="h-8 fill-current inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512.005 512.005">
              <rect fill="#2a2a31" x="16.539" y="425.626" width="479.767" height="50.502" transform="matrix(1,0,0,1,0,0)" />
              <path
                class="plane-take-off"
                d=" M 510.7 189.151 C 505.271 168.95 484.565 156.956 464.365 162.385 L 330.156 198.367 L 155.924 35.878 L 107.19 49.008 L 211.729 230.183 L 86.232 263.767 L 36.614 224.754 L 0 234.603 L 45.957 314.27 L 65.274 347.727 L 105.802 336.869 L 240.011 300.886 L 349.726 271.469 L 483.935 235.486 C 504.134 230.057 516.129 209.352 510.7 189.151 Z "
              />
            </svg> --}}

            <x-app-logo-icon class="h-8 w-8 inline mr-1" />
                {{ __('welcome.bodyHead') }}
          </a>
        </div>
        <div class="flex items-center gap-2 lg:hidden pr-4">
          <div class="inline-flex items-center rounded-full bg-white/90 p-0.5 text-xs font-bold shadow-sm">
            <a href="{{ route('changeToJA') }}" class="rounded-full px-2.5 py-1 {{ app()->getLocale() === 'ja' ? 'bg-pink-600 text-white' : 'text-gray-700 hover:text-pink-700' }}" rel="nofollow">日本語</a>
            <a href="{{ route('changeToEN') }}" class="rounded-full px-2.5 py-1 {{ app()->getLocale() === 'en' ? 'bg-pink-600 text-white' : 'text-gray-700 hover:text-pink-700' }}" rel="nofollow">EN</a>
          </div>
          <button id="nav-toggle" class="flex items-center p-1 text-pink-800 hover:text-gray-900 focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
            <svg class="fill-current h-6 w-6" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <title>Menu</title>
              <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
            </svg>
          </button>
        </div>
        <div class="w-full flex-grow lg:flex lg:items-center lg:w-auto hidden mt-2 lg:mt-0 bg-white lg:bg-transparent text-black p-4 lg:p-0 z-20" id="nav-content">
          <ul class="list-reset lg:flex justify-end flex-1 items-center gap-4">
            <li>
                <a href="{{ route('blog.index') }}" class="text-sm/6 font-semibold text-gray-900 hover:underline">
                {{ app()->getLocale() === 'ja' ? 'ブログ' : 'Blog' }}
                </a>
            </li>
            <li>
                <a href="/instruction" target="_blank" class="text-sm/6 font-semibold text-gray-900 hover:underline">
                {{ __('welcome.howToUse') }}
                </a>
            </li>
            <li class="hidden lg:block mr-3">
              <div class="inline-flex items-center rounded-full bg-white/90 p-0.5 text-xs font-bold shadow-sm ring-1 ring-black/5">
                <a href="{{ route('changeToJA') }}" class="rounded-full px-3 py-1 transition {{ app()->getLocale() === 'ja' ? 'bg-pink-600 text-white' : 'text-gray-700 hover:text-pink-700' }}" rel="nofollow">日本語</a>
                <a href="{{ route('changeToEN') }}" class="rounded-full px-3 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-pink-600 text-white' : 'text-gray-700 hover:text-pink-700' }}" rel="nofollow">EN</a>
              </div>
            </li>
          </ul>
          <button
            id="navAction"
            class="mx-auto lg:mx-0 hover:underline bg-white text-gray-800 font-bold rounded-full mt-4 lg:mt-0 py-4 px-8 shadow opacity-75 focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out"
          >
            <a href="{{ route('login') }}">
            {{ __('welcome.login') }}
            </a>
          </button>
        </div>
      </div>
      <hr class="border-b border-gray-100 opacity-25 my-0 py-0" />
    </nav>
    <!--Hero-->
    <div class="pt-24">
      <div class="container px-3 mx-auto flex flex-wrap flex-col md:flex-row items-center">
        <!--Left Col-->
        <div class="flex flex-col w-full md:w-6/12 md:pr-8 justify-center items-start text-center md:text-left">

            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-3 w-full">
              <span class="inline-flex items-center rounded-full bg-white text-pink-700 px-3.5 py-1 text-xs sm:text-sm font-bold shadow-sm">
                {{ __('welcome.badgeDomestic') }}
              </span>
              <span class="inline-flex items-center rounded-full bg-amber-300 text-gray-900 px-3.5 py-1 text-xs sm:text-sm font-bold shadow-sm">
                {{ __('welcome.badgeFree') }}
              </span>
            </div>
            <p class="uppercase tracking-wide text-sm sm:text-base font-medium text-white/90 w-full">{{ __('welcome.mainPrefix') }}</p>
            <h1 class="my-4 text-3xl sm:text-4xl xl:text-[2.625rem] font-bold leading-tight tracking-tight">
            {{ __('welcome.main') }}
            </h1>
            <p class="leading-relaxed text-base sm:text-lg lg:text-xl text-white/90 mb-8">
            {{ __('welcome.mainSuffix') }}
            </p>

            <div class="w-full flex items-center justify-center md:justify-start mt-2 z-20">
                <button class="mx-auto md:mx-0 hover:underline bg-white text-gray-800 font-bold rounded-full my-4 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
                    @if (Route::has('login'))
                        <nav class="flex items-center justify-end gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}">
                                        {{ __('welcome.register') }}
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </button>
            </div>

        </div>
        <!--Right Col-->
        <div class="w-full md:w-6/12 py-4 flex justify-center">
          <a href="{{ asset('images/cut-review-preview.png') }}?v=2" target="_blank" rel="noopener" class="block w-full max-w-md lg:max-w-lg overflow-hidden rounded-xl shadow-2xl ring-1 ring-black/10 z-50">
            <img
              src="{{ asset('images/cut-review-preview.png') }}?v=2"
              alt="{{ __('welcome.previewAlt') }}"
              class="w-full h-auto block"
            />
          </a>
        </div>

      </div>
    </div>
    <div class="relative -mt-12 lg:-mt-24">
      <svg viewBox="0 0 1428 174" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
          <g transform="translate(-2.000000, 44.000000)" fill="#FFFFFF" fill-rule="nonzero">
            <path d="M0,0 C90.7283404,0.927527913 147.912752,27.187927 291.910178,59.9119003 C387.908462,81.7278826 543.605069,89.334785 759,82.7326078 C469.336065,156.254352 216.336065,153.6679 0,74.9732496" opacity="0.100000001"></path>
            <path
              d="M100,104.708498 C277.413333,72.2345949 426.147877,52.5246657 546.203633,45.5787101 C666.259389,38.6327546 810.524845,41.7979068 979,55.0741668 C931.069965,56.122511 810.303266,74.8455141 616.699903,111.243176 C423.096539,147.640838 250.863238,145.462612 100,104.708498 Z"
              opacity="0.100000001"
            ></path>
            <path d="M1046,51.6521276 C1130.83045,29.328812 1279.08318,17.607883 1439,40.1656806 L1439,120 C1271.17211,77.9435312 1140.17211,55.1609071 1046,51.6521276 Z" id="Path-4" opacity="0.200000003"></path>
          </g>
          <g transform="translate(-4.000000, 76.000000)" fill="#FFFFFF" fill-rule="nonzero">
            <path
              d="M0.457,34.035 C57.086,53.198 98.208,65.809 123.822,71.865 C181.454,85.495 234.295,90.29 272.033,93.459 C311.355,96.759 396.635,95.801 461.025,91.663 C486.76,90.01 518.727,86.372 556.926,80.752 C595.747,74.596 622.372,70.008 636.799,66.991 C663.913,61.324 712.501,49.503 727.605,46.128 C780.47,34.317 818.839,22.532 856.324,15.904 C922.689,4.169 955.676,2.522 1011.185,0.432 C1060.705,1.477 1097.39,3.129 1121.236,5.387 C1161.703,9.219 1208.621,17.821 1235.4,22.304 C1285.855,30.748 1354.351,47.432 1440.886,72.354 L1441.191,104.352 L1.121,104.031 L0.457,34.035 Z"
            ></path>
          </g>
        </g>
      </svg>
    </div>
    <section class="bg-white border-b py-8">
      <div class="container max-w-5xl mx-auto m-8">
        <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-gray-800">
          {{ __('welcome.function') }}
        </h2>
        <div class="w-full mb-4">
          <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
        </div>
        <div class="grid gap-6 md:grid-cols-2 py-4 mb-4">
          <div class="rounded-xl border-2 border-pink-200 bg-pink-50/70 p-6 shadow-sm">
            <span class="inline-block rounded-full bg-pink-600 text-white text-xs font-bold px-3 py-1 mb-3">{{ __('welcome.badgeDomestic') }}</span>
            <h3 class="text-xl text-gray-900 font-bold leading-snug mb-2">{{ __('welcome.highlightDomesticTitle') }}</h3>
            <p class="text-gray-700 text-sm sm:text-base">{{ __('welcome.highlightDomesticDesc') }}</p>
          </div>
          <div class="rounded-xl border-2 border-amber-200 bg-amber-50/80 p-6 shadow-sm">
            <span class="inline-block rounded-full bg-amber-500 text-gray-900 text-xs font-bold px-3 py-1 mb-3">{{ __('welcome.badgeFree') }}</span>
            <h3 class="text-xl text-gray-900 font-bold leading-snug mb-2">{{ __('welcome.highlightFreeTitle') }}</h3>
            <p class="text-gray-700 text-sm sm:text-base">{{ __('welcome.highlightFreeDesc') }}</p>
          </div>
        </div>
        <div class="grid gap-8 md:grid-cols-2 py-6">
          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function1_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function1_desc1') }}</p>
              <p>{{ __('welcome.function1_desc2') }}</p>
              <p>{{ __('welcome.function1_desc3') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function2_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function2_desc1') }}</p>
              <p>{{ __('welcome.function2_desc2') }}</p>
              <p>{{ __('welcome.function2_desc3') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function3_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function3_desc1') }}</p>
              <p>{{ __('welcome.function3_desc2') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function4_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function4_desc1') }}</p>
              <p>{{ __('welcome.function4_desc2') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function5_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function5_desc1') }}</p>
              <p>{{ __('welcome.function5_desc2') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-6 shadow-sm">
            <h3 class="text-2xl text-gray-800 font-bold leading-snug mb-4">
              {{ __('welcome.function6_title') }}
            </h3>
            <div class="space-y-3 text-gray-600">
              <p>{{ __('welcome.function6_desc1') }}</p>
              <p>{{ __('welcome.function6_desc2') }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white border-b py-8">
      <div class="container mx-auto flex flex-wrap pt-4 pb-12">
        <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-gray-800">
          {{ __('welcome.scene') }}
        </h2>
        <div class="w-full mb-4">
          <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene1_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene1_desc11') }}<br /><br />{{ __('welcome.scene1_desc12') }}
              </p>
          </div>
        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene2_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene2_desc11') }}<br /><br />{{ __('welcome.scene2_desc12') }}
              </p>
          </div>

        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene3_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene3_desc11') }}<br /><br />{{ __('welcome.scene3_desc12') }}
              </p>
          </div>
        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene4_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene4_desc11') }}<br /><br />{{ __('welcome.scene4_desc12') }}
              </p>
          </div>
        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene5_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene5_desc11') }}<br /><br />{{ __('welcome.scene5_desc12') }}
              </p>
          </div>
        </div>
        <div class="w-full md:w-1/3 p-6 flex flex-col flex-grow flex-shrink">
          <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full font-bold text-xl text-gray-800 px-6">
                {{ __('welcome.scene6_title') }}
              </div>
              <p class="text-gray-800 text-base px-6 mb-5">
                {{ __('welcome.scene6_desc11') }}<br /><br />{{ __('welcome.scene6_desc12') }}
              </p>
          </div>
        </div>
    </div>
    </section>

    <section class="bg-white border-b py-12">
      <div class="container max-w-5xl mx-auto px-4">
        <h2 class="w-full my-2 text-3xl sm:text-4xl font-bold leading-tight text-center text-gray-800">
          {{ __('welcome.compare_title') }}
        </h2>
        <div class="w-full mb-4">
          <div class="h-1 mx-auto gradient w-48 opacity-25 my-0 py-0 rounded-t"></div>
        </div>
        <p class="text-center text-gray-600 text-sm sm:text-base mb-8">
          {{ __('welcome.compare_subtitle') }}
        </p>
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
          <table class="w-full text-left border-collapse bg-white text-sm sm:text-base">
            <thead>
              <tr class="border-b border-gray-200 bg-gray-50 text-gray-700">
                <th class="py-3.5 px-4 font-bold">{{ __('welcome.compare_col_feature') }}</th>
                <th class="py-3.5 px-4 font-bold text-pink-700 bg-pink-50/70">{{ __('welcome.compare_col_vrs') }}</th>
                <th class="py-3.5 px-4 font-bold">{{ __('welcome.compare_col_drive') }}</th>
                <th class="py-3.5 px-4 font-bold">{{ __('welcome.compare_col_overseas') }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-700">
              @foreach (range(1, 8) as $rowIdx)
                <tr class="hover:bg-gray-50/60">
                  <th scope="row" class="py-3.5 px-4 font-semibold text-gray-900">{{ __('welcome.compare_row' . $rowIdx . '_label') }}</th>
                  <td class="py-3.5 px-4 font-semibold text-pink-800 bg-pink-50/40">{{ __('welcome.compare_row' . $rowIdx . '_vrs') }}</td>
                  <td class="py-3.5 px-4 text-gray-600">{{ __('welcome.compare_row' . $rowIdx . '_drive') }}</td>
                  <td class="py-3.5 px-4 text-gray-600">{{ __('welcome.compare_row' . $rowIdx . '_overseas') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="bg-slate-50 border-b py-12">
      <div class="container max-w-4xl mx-auto px-4">
        <h2 class="w-full my-2 text-3xl sm:text-4xl font-bold leading-tight text-center text-gray-800">
          {{ __('welcome.faq_title') }}
        </h2>
        <div class="w-full mb-8">
          <div class="h-1 mx-auto gradient w-48 opacity-25 my-0 py-0 rounded-t"></div>
        </div>
        <div class="space-y-4">
          @foreach ([1, 2, 3, 4] as $faqIdx)
            <details class="group rounded-xl border border-gray-200 bg-white p-5 shadow-sm" @if($faqIdx === 1) open @endif>
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-bold text-gray-900 text-base sm:text-lg list-none">
                <span>Q. {{ __('welcome.faq' . $faqIdx . '_q') }}</span>
                <span class="shrink-0 text-pink-600 transition-transform duration-200 group-open:rotate-45 text-xl font-bold">+</span>
              </summary>
              <p class="mt-3 pt-3 border-t border-gray-100 text-gray-700 leading-relaxed text-sm sm:text-base">
                {{ __('welcome.faq' . $faqIdx . '_a') }}
              </p>
            </details>
          @endforeach
        </div>
      </div>
    </section>

    {{-- <section class="bg-gray-100 py-8">

      <div class="container mx-auto px-2 pt-4 pb-12 text-gray-800">
        <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-gray-800">
          {{ __('welcome.plan_title') }}
        </h2>
        <div class="w-full mb-4">
          <div class="h-1 mx-auto gradient w-64 opacity-25 my-0 py-0 rounded-t"></div>
        </div>
        <div class="flex flex-col sm:flex-row justify-center pt-12 my-12 sm:my-4">
          <div class="flex flex-col w-5/6 lg:w-1/4 mx-auto lg:mx-0 rounded-none lg:rounded-l-lg bg-white mt-4">
            <div class="flex-1 bg-white text-gray-600 rounded-t rounded-b-none overflow-hidden shadow">
              <div class="p-8 text-3xl font-bold text-center border-b-4">
                {{ __('welcome.plan_free_title') }}
              </div>
              <ul class="w-full text-center text-sm">
                <li class="border-b py-4">{{ __('welcome.plan_free_max_demo') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_free_max_file_size') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_free_allowed_extension') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_free_ads') }}</li>
              </ul>
            </div>
            <div class="flex-none mt-auto bg-white rounded-b rounded-t-none overflow-hidden shadow p-6">
              <div class="w-full pt-6 text-3xl text-gray-600 font-bold text-center">
                {{ __('welcome.plan_free_price') }}
                <span class="text-base">
                {{ __('welcome.plan_free_per_person') }}
                </span>
              </div>
              <div class="flex items-center justify-center">
                <button class="mx-auto lg:mx-0 hover:underline gradient text-white font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">

                    @if (Route::has('login'))
                        <nav class="flex items-center justify-end gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}">
                                    Dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}">
                                        {{ __('welcome.register') }}
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </button>
              </div>
            </div>
          </div>
          <div class="flex flex-col w-5/6 lg:w-1/3 mx-auto lg:mx-0 rounded-lg bg-white mt-4 sm:-mt-6 shadow-lg z-10">
            <div class="flex-1 bg-white rounded-t rounded-b-none overflow-hidden shadow">
              <div class="w-full p-8 text-3xl font-bold text-center">{{ __('welcome.plan_Standard_title') }}</div>
              <div class="h-1 w-full gradient my-0 py-0 rounded-t"></div>
              <ul class="w-full text-center text-base font-bold">
                <li class="border-b py-4">{{ __('welcome.plan_Standard_max_demo') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_Standard_max_file_size') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_Standard_allowed_extension') }}</li>
                <li class="border-b py-4">{{ __('welcome.plan_Standard_ads') }}</li>
              </ul>
            </div>
            <div class="flex-none mt-auto bg-white rounded-b rounded-t-none overflow-hidden shadow p-6">
              <div class="w-full pt-6 text-4xl font-bold text-center">
                {{ __('welcome.plan_Standard_price') }}
                <span class="text-base">/ 1ユーザー</span>
              </div>
              <div class="flex items-center justify-center">
                <button class="mx-auto lg:mx-0 hover:underline gradient text-white font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">

                    @if (Route::has('login'))
                        <nav class="flex items-center justify-end gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}">
                                    Dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}">
                                        {{ __('welcome.register') }}
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </button>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
    </section> --}}

    <!-- Change the colour #f8fafc to match the previous section colour -->
    <svg class="wave-top" viewBox="0 0 1439 147" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <g transform="translate(-1.000000, -14.000000)" fill-rule="nonzero">
          <g class="wave" fill="#f8fafc">
            <path
              d="M1440,84 C1383.555,64.3 1342.555,51.3 1317,45 C1259.5,30.824 1206.707,25.526 1169,22 C1129.711,18.326 1044.426,18.475 980,22 C954.25,23.409 922.25,26.742 884,32 C845.122,37.787 818.455,42.121 804,45 C776.833,50.41 728.136,61.77 713,65 C660.023,76.309 621.544,87.729 584,94 C517.525,105.104 484.525,106.438 429,108 C379.49,106.484 342.823,104.484 319,102 C278.571,97.783 231.737,88.736 205,84 C154.629,75.076 86.296,57.743 0,32 L0,0 L1440,0 L1440,84 Z"
            ></path>
          </g>
          <g transform="translate(1.000000, 15.000000)" fill="#FFFFFF">
            <g transform="translate(719.500000, 68.500000) rotate(-180.000000) translate(-719.500000, -68.500000) ">
              <path d="M0,0 C90.7283404,0.927527913 147.912752,27.187927 291.910178,59.9119003 C387.908462,81.7278826 543.605069,89.334785 759,82.7326078 C469.336065,156.254352 216.336065,153.6679 0,74.9732496" opacity="0.100000001"></path>
              <path
                d="M100,104.708498 C277.413333,72.2345949 426.147877,52.5246657 546.203633,45.5787101 C666.259389,38.6327546 810.524845,41.7979068 979,55.0741668 C931.069965,56.122511 810.303266,74.8455141 616.699903,111.243176 C423.096539,147.640838 250.863238,145.462612 100,104.708498 Z"
                opacity="0.100000001"
              ></path>
              <path d="M1046,51.6521276 C1130.83045,29.328812 1279.08318,17.607883 1439,40.1656806 L1439,120 C1271.17211,77.9435312 1140.17211,55.1609071 1046,51.6521276 Z" opacity="0.200000003"></path>
            </g>
          </g>
        </g>
      </g>
    </svg>
    <section class="container mx-auto text-center py-6 mb-12">
      <h2 class="w-full my-2 text-5xl font-bold leading-tight text-center text-white">
        {{ __('welcome.letsStart') }}
      </h2>
      <div class="w-full mb-4">
        <div class="h-1 mx-auto bg-white w-1/6 opacity-25 my-0 py-0 rounded-t"></div>
      </div>
      <h3 class="my-4 text-3xl leading-tight">
        {{ __('welcome.bottomMessage') }}
      </h3>

            <button class="mx-auto lg:mx-0 hover:underline bg-white text-gray-800 font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">

            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}">
                            Dashboard
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">
                                {{ __('welcome.register') }}
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif

        </button>
    </section>
    <!--Footer-->
    <footer class="bg-white">
      <div class="container mx-auto px-8">
        <div class="w-full flex flex-col md:flex-row py-6">
          <div class="flex-1 mb-6 text-black">
            <a class="text-pink-600 no-underline hover:no-underline font-bold text-2xl lg:text-4xl inline-flex items-center" href="#">
              <x-app-logo-icon class="h-8 w-8 inline mr-2" />
              {{ __('welcome.bodyFoot') }}
            </a>
          </div>

          {{-- <div class="flex-1">
            <p class="uppercase text-gray-500 md:mb-6">Links</p>
            <ul class="list-reset mb-6">
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="#" class="no-underline hover:underline text-gray-800 hover:text-pink-500">FAQ</a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="#" class="no-underline hover:underline text-gray-800 hover:text-pink-500">Help</a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="#" class="no-underline hover:underline text-gray-800 hover:text-pink-500">Support</a>
              </li>
            </ul>
          </div> --}}

          <div class="flex-1">
            {{-- <p class="uppercase text-gray-500 md:mb-6">規約</p> --}}
            <ul class="list-reset mb-6">
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="{{ route('blog.index') }}" class="no-underline hover:underline text-gray-800 hover:text-pink-500">
                    {{ app()->getLocale() === 'ja' ? 'ブログ' : 'Blog' }}
                </a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="{{ route('about') }}" class="no-underline hover:underline text-gray-800 hover:text-pink-500">
                    {{ app()->getLocale() === 'ja' ? '運営者情報' : 'About' }}
                </a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="{{route('tns.show')}}" class="no-underline hover:underline text-gray-800 hover:text-pink-500" target="_blank">
                    {{ __('welcome.termsAndService') }}
                </a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="{{route('privacypolicy')}}" class="no-underline hover:underline text-gray-800 hover:text-pink-500" target="_blank">
                    {{ __('welcome.privacyPolicy') }}
                </a>
              </li>
            </ul>
          </div>

          {{-- <div class="flex-1">
            <p class="uppercase text-gray-500 md:mb-6">SNS</p>
            <ul class="list-reset mb-6">
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="https://x.com/hub_demo" class="no-underline hover:underline text-gray-800 hover:text-pink-500">Twitter</a>
              </li>
            </ul>
          </div> --}}

          <div class="flex-1">
            {{-- <p class="uppercase text-gray-500 md:mb-6">Company</p> --}}
            <ul class="list-reset mb-6">
              {{-- <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="#" class="no-underline hover:underline text-gray-800 hover:text-pink-500">Official Blog</a>
              </li> --}}
              {{-- <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="#" class="no-underline hover:underline text-gray-800 hover:text-pink-500">About Us</a>
              </li> --}}
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="https://www.youtube.com/@VideoReviewSpace" class="no-underline hover:underline text-gray-800 hover:text-pink-500" target="_blank" rel="noopener">
                    YouTube
                </a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="https://x.com/hub_demo" class="no-underline hover:underline text-gray-800 hover:text-pink-500" target="_blank" rel="noopener">
                    {{ __('welcome.twitter') }}
                </a>
              </li>
              <li class="mt-2 inline-block mr-2 md:block md:mr-0">
                <a href="{{route('inquiryNoAuth')}}"  class="no-underline hover:underline text-gray-800 hover:text-pink-500">
                    {{ __('welcome.inquiry') }}
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

        <div class="w-full mx-auto max-w-screen-l p-2 md:flex md:items-center md:justify-between">
            <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2025 Shiro Brave
                {{-- <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a> --}}
                All Rights Reserved.
            </span>
        </div>

      <a href="https://www.freepik.com/free-photos-vectors/background" class="text-gray-500">Background vector created by freepik - www.freepik.com</a>

    </footer>
    <!-- jQuery if you need it
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  -->
    <script>
      var scrollpos = window.scrollY;
      var header = document.getElementById("header");
      var navcontent = document.getElementById("nav-content");
      var navaction = document.getElementById("navAction");
      var brandname = document.getElementById("brandname");
      var toToggle = document.querySelectorAll(".toggleColour");

      document.addEventListener("scroll", function () {
        /*Apply classes for slide in bar*/
        scrollpos = window.scrollY;

        if (scrollpos > 10) {
          header.classList.add("bg-white");
          navaction.classList.remove("bg-white");
          navaction.classList.add("gradient");
          navaction.classList.remove("text-gray-800");
          navaction.classList.add("text-white");
          //Use to switch toggleColour colours
          for (var i = 0; i < toToggle.length; i++) {
            toToggle[i].classList.add("text-gray-800");
            toToggle[i].classList.remove("text-white");
          }
          header.classList.add("shadow");
          navcontent.classList.remove("bg-gray-100");
          navcontent.classList.add("bg-white");
        } else {
          header.classList.remove("bg-white");
          navaction.classList.remove("gradient");
          navaction.classList.add("bg-white");
          navaction.classList.remove("text-white");
          navaction.classList.add("text-gray-800");
          //Use to switch toggleColour colours
          for (var i = 0; i < toToggle.length; i++) {
            toToggle[i].classList.add("text-white");
            toToggle[i].classList.remove("text-gray-800");
          }

          header.classList.remove("shadow");
          navcontent.classList.remove("bg-white");
          navcontent.classList.add("bg-gray-100");
        }
      });
    </script>
    <script>
      /*Toggle dropdown list*/
      /*https://gist.github.com/slavapas/593e8e50cf4cc16ac972afcbad4f70c8*/

      var navMenuDiv = document.getElementById("nav-content");
      var navMenu = document.getElementById("nav-toggle");

      document.onclick = check;
      function check(e) {
        var target = (e && e.target) || (event && event.srcElement);

        //Nav Menu
        if (!checkParent(target, navMenuDiv)) {
          // click NOT on the menu
          if (checkParent(target, navMenu)) {
            // click on the link
            if (navMenuDiv.classList.contains("hidden")) {
              navMenuDiv.classList.remove("hidden");
            } else {
              navMenuDiv.classList.add("hidden");
            }
          } else {
            // click both outside link and outside menu, hide menu
            navMenuDiv.classList.add("hidden");
          }
        }
      }
      function checkParent(t, elm) {
        while (t.parentNode) {
          if (t == elm) {
            return true;
          }
          t = t.parentNode;
        }
        return false;
      }
    </script>
  </body>
</html>
