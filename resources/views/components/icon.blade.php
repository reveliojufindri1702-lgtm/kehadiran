@props(['name'])
@php
    $path = resource_path('icons/' . $name . '.svg');
    $svg = is_file($path) ? file_get_contents($path) : '';
    $svg = preg_replace('/<!--.*?-->/s', '', $svg);
    // Hanya ubah tag <svg> pembuka (jangan sentuh width/height elemen di dalamnya)
    $svg = preg_replace_callback('/<svg\b[^>]*>/s', function ($m) {
        $tag = preg_replace('/\s(class|width|height)="[^"]*"/', '', $m[0]);
        return preg_replace('/<svg/', '<svg class="icon" aria-hidden="true"', $tag, 1);
    }, $svg, 1);
@endphp
{!! trim($svg) !!}
