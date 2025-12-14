@extends('layouts.public')

@section('title', $lesson->title . ' - Študijný portál')

@section('content')
{{-- @include('components.lesson-header') --}}

<div class="lesson-detail-page">
    <div class="lesson-detail-container">
        <div class="lesson-content-wrapper">
            @include('components.lesson-sidebar')

            <article class="lesson-detail-content">
                <div class="markdown-content" id="lesson-content">
                    {!! str_replace("---","",$lesson->content) !!}
                </div>
                
                @include('components.lesson-tests-content')
            </article>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
<link rel="stylesheet" href="{{ asset('css/lesson-header.css') }}">
<link rel="stylesheet" href="{{ asset('css/lesson-sidebar.css') }}">
<link rel="stylesheet" href="{{ asset('css/lesson-tests-panel.css') }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>
<script type="module" src="{{ asset('js/lesson-viewer.js') }}"></script>
@endpush
@endsection
