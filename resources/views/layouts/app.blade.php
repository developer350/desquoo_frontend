<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', config('app.name'))</title>
    <!-- Include meta tags for SEO and social media -->
    @include('layouts.meta')
    <!-- Include CSS stylesheets -->
    @include('layouts.css')
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');

    fbq('init', '859659592530822');
    fbq('track', 'PageView');
    </script>
    <!-- End Meta Pixel Code -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=AW-617011079"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
</head>

<body class="{{ request()->routeIs('home') ? 'isHome' : '' }} {{ request()->routeIs('custom-page') ? 'smartDesk' : '' }}">
    <!-- Include header -->
    <div id="preloader" style=" ">
        <div class="circle">
        </div>
        <div class="logo" style="text-align: center">
            <img loading="lazy" decoding="async" class="logo" src="{{ asset('frontend/images/Logo.png') }}?v=2"
                style="width: 140px;height: auto; z-index: 1; text-align: center;" width="140" height="100" alt="logo">
        </div>
    </div>
    <div id="viewport">
        <!-- Include header -->
        @include('layouts.header')
        <!-- Main content area -->
        @yield('content')
    </div>
    <!-- Include footer -->
    @include('layouts.footer')

    <!-- Include JavaScript files -->
    @include('layouts.js')
</body>

</html>
