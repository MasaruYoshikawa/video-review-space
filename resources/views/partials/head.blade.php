@php
    $seoTitle = $pageTitle ?? __('header.title');
    $seoDescription = $pageDescription ?? __('welcome.meta_description');
    $seoCanonical = $canonicalUrl ?? url()->current();
    $seoImage = $ogImage ?? (asset('images/cut-review-preview.png') . '?v=2');
    $seoOgType = $ogType ?? 'website';
    $seoRobots = $robots ?? 'index, follow';
    $seoLocale = app()->getLocale() === 'ja' ? 'ja_JP' : 'en_US';
@endphp
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}" />
<meta name="robots" content="{{ $seoRobots }}" />
<link rel="canonical" href="{{ $seoCanonical }}" />

<meta property="og:type" content="{{ $seoOgType }}" />
<meta property="og:site_name" content="{{ config('app.name', 'VideoReviewSpace') }}" />
<meta property="og:locale" content="{{ $seoLocale }}" />
<meta property="og:title" content="{{ $seoTitle }}" />
<meta property="og:description" content="{{ $seoDescription }}" />
<meta property="og:url" content="{{ $seoCanonical }}" />
<meta property="og:image" content="{{ $seoImage }}" />

<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $seoTitle }}" />
<meta name="twitter:description" content="{{ $seoDescription }}" />
<meta name="twitter:image" content="{{ $seoImage }}" />

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<link rel="icon" href="{{ asset('titleheadericon.png') }}?v=2" type="image/png">

<!-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-REPLACE_ME"
     crossorigin="anonymous"></script> -->

@if(config('services.google_analytics.measurement_id'))
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.measurement_id') }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '{{ config('services.google_analytics.measurement_id') }}');
</script>
@endif

@auth
<!-- For calendar -->
<script src="/vendor/jquery.min.js"></script>
<script src="/vendor/fullcalendar.global.min.js"></script>
<script src="/vendor/xlsx.full.min.js"></script>
@endauth


@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/googlelogo.css'])

@fluxAppearance
