@php
    $entries = $entries ?? ['resources/css/app.css', 'resources/js/app.js'];
    $manifestPath = public_path('build/manifest.json');
    $hotPath = public_path('hot');
    $host = request()->getHost();
    $isTrustedDevHost = in_array($host, ['localhost', '127.0.0.1'], true) || str_ends_with($host, '.localhost');
    $shouldUseBuiltAssets = file_exists($manifestPath) && (! file_exists($hotPath) || ! $isTrustedDevHost);
@endphp

@if ($shouldUseBuiltAssets)
    @php
        $manifest = json_decode(file_get_contents($manifestPath), true) ?: [];
        $loadedCss = [];
        $loadedJs = [];
    @endphp

    @foreach ($entries as $entry)
        @php($chunk = $manifest[$entry] ?? null)

        @if (is_array($chunk))
            @if (! empty($chunk['css']) && is_array($chunk['css']))
                @foreach ($chunk['css'] as $cssFile)
                    @if (! in_array($cssFile, $loadedCss, true))
                        <link rel="stylesheet" href="{{ asset('build/' . ltrim($cssFile, '/')) }}">
                        @php($loadedCss[] = $cssFile)
                    @endif
                @endforeach
            @endif

            @if (! empty($chunk['file']))
                @php($file = (string) $chunk['file'])

                @if (str_ends_with($file, '.css'))
                    @if (! in_array($file, $loadedCss, true))
                        <link rel="stylesheet" href="{{ asset('build/' . ltrim($file, '/')) }}">
                        @php($loadedCss[] = $file)
                    @endif
                @else
                    @if (! in_array($file, $loadedJs, true))
                        <script type="module" src="{{ asset('build/' . ltrim($file, '/')) }}"></script>
                        @php($loadedJs[] = $file)
                    @endif
                @endif
            @endif
        @endif
    @endforeach
@else
    @vite($entries)
@endif