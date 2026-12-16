@php
    $kanFavLight = asset('public/images/kan-favicon-light.png') . '?v=' . (file_exists(public_path('images/kan-favicon-light.png')) ? filemtime(public_path('images/kan-favicon-light.png')) : '20261216');
    $kanFavDark = asset('public/images/kan-favicon-dark.png') . '?v=' . (file_exists(public_path('images/kan-favicon-dark.png')) ? filemtime(public_path('images/kan-favicon-dark.png')) : '20261216');
@endphp
<link rel="icon" type="image/png" sizes="64x64" href="{{ $kanFavLight }}" media="(prefers-color-scheme: light)">
<link rel="icon" type="image/png" sizes="64x64" href="{{ $kanFavDark }}" media="(prefers-color-scheme: dark)">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $kanFavLight }}">
<script>
    (function () {
        var lightHref = @json($kanFavLight);
        var darkHref = @json($kanFavDark);
        function applyKanFavicon(isDark) {
            var link = document.getElementById('kan-dynamic-favicon');
            if (!link) {
                link = document.createElement('link');
                link.id = 'kan-dynamic-favicon';
                link.rel = 'icon';
                link.type = 'image/png';
                link.sizes = '64x64';
                document.head.appendChild(link);
            }
            link.href = isDark ? darkHref : lightHref;
        }
        if (window.matchMedia) {
            var mq = window.matchMedia('(prefers-color-scheme: dark)');
            applyKanFavicon(mq.matches);
            if (mq.addEventListener) {
                mq.addEventListener('change', function (e) { applyKanFavicon(e.matches); });
            } else if (mq.addListener) {
                mq.addListener(function (e) { applyKanFavicon(e.matches); });
            }
        } else {
            applyKanFavicon(false);
        }
    })();
</script>
