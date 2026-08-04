<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#132339">

<title>@yield('title', $title ?? 'نظام البيانات الذاتية')</title>

{{-- الخطوط العربية --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Readex+Pro:wght@500;600;700&display=swap">

@vite(['resources/css/app.css', 'resources/js/app.js'])
