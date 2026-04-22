<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>@yield('title', 'Cuberto')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=3.0" />
        <meta name="msapplication-TileColor" content="#da532c" />
        <meta name="theme-color" content="#ffffff" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"  />        
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/assets/apple-touch-icon.png') }}" />
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend/assets/favicon-32x32.png') }}" />
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/assets/favicon-16x16.png') }}" />
        <link rel="stylesheet" href="{{ asset('frontend/assets/site.css') }}" />
    </head>
    <body>
        {{-- Reusable layout partial: loader --}}
        @include('frontend.partials.loader')

        {{-- Reusable layout partial: header/navigation --}}
        @include('frontend.partials.header')

        @hasSection('show_intouch')
            {{-- Reusable layout partial: circular contact CTA --}}
            {{-- @include('frontend.partials.intouch') --}}
        @endif

        <main id="view-main">
            {{-- Page-specific content --}}
            @yield('content')

            @hasSection('show_outro')
                {{-- Reusable layout partial: outro CTA block --}}
                @endif
                
                @include('frontend.partials.outro')
            {{-- Reusable layout partial: footer --}}
            @include('frontend.partials.footer')
        </main>

        <script src="{{ asset('frontend/assets/site.js') }}" async></script>
    </body>
</html>



