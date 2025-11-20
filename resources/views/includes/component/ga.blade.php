    @if ((config('ga.status') == true) && (config('ga.code') != "UA-XXXXX-X"))
    {{-- Google Analytics: change UA-XXXXX-X to be your site's ID. --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config("ga.code") }}"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());gtag('config', '{{ config("ga.code") }}');
    </script>
    @endif
