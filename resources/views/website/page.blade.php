@extends('website.layout')

@section('content')
    @foreach($sections as $section)
        @php
            $c = $section['config'] ?? [];
            $type = $section['type'] ?? 'hero';
            $viewName = 'website.sections.' . $type;
        @endphp

        @if(view()->exists($viewName))
            @include($viewName, ['section' => $section, 'c' => $c])
        @endif
    @endforeach
@endsection
