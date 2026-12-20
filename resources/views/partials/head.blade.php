<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>
 {{ __('header.title') }}
</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<link rel="icon" href="{{ asset('storage/titleheadericon.png') }}" type="image/x-icon">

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

<!-- For calendar -->
<script src="/vendor/jquery.min.js"></script>
<script src="/vendor/fullcalendar.global.min.js"></script>
<script src="/vendor/xlsx.full.min.js"></script>


@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/googlelogo.css'])

@fluxAppearance
