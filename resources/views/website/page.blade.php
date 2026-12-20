@extends('website.layout')

@section('content')
    @foreach($sections as $section)
        @php
            $c = $section['config'] ?? [];
            $type = $section['type'] ?? 'hero';
            $viewName = 'website.sections.' . $type;
            $classes = ['ws-sec-wrap'];
            if (!empty($c['hide_mobile'])) {
                $classes[] = 'ws-hide-mobile';
            }
            if (!empty($c['hide_desktop'])) {
                $classes[] = 'ws-hide-desktop';
            }
            $wrapStyle = '';
            if (!empty($c['bg_color'])) {
                $wrapStyle .= 'background:' . e($c['bg_color']) . ';';
            }
            if (!empty($c['bg_image'])) {
                $wrapStyle .= "background-image: linear-gradient(180deg, rgba(2,2,2,0.72), rgba(2,2,2,0.92)), url('" . e($c['bg_image']) . "'); background-size: cover; background-position: center;";
            }
            if (!empty($c['mobile_padding_y'])) {
                $wrapStyle .= '--sec-pad-mobile:' . (int) $c['mobile_padding_y'] . 'px;';
            }
            if (!empty($c['card_radius'])) {
                $wrapStyle .= '--card-radius:' . e($c['card_radius']) . ';';
            }
        @endphp

        @if(view()->exists($viewName))
            <div class="{{ implode(' ', $classes) }}" data-section-id="{{ $section['id'] }}" style="{{ $wrapStyle }}">
                @include($viewName, ['section' => $section, 'c' => $c])
            </div>
        @endif
    @endforeach
@endsection
