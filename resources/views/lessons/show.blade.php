@extends('layouts.public')

@section('title', $lesson->title . ' - Študijný portál')

@section('content')
<div class="lesson-detail-page">
    <div class="lesson-detail-container">
        <!-- Navigácia späť -->
        <a href="{{ route('lessons.index') }}" class="back-navigation">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Späť na všetky lekcie</span>
        </a>

        <!-- Hlavička lekcie -->
        <header class="lesson-detail-header">
            <h1 class="lesson-detail-title">{{ $lesson->title }}</h1>
            <div class="lesson-detail-meta">
                <span class="meta-item">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Vytvorené: {{ $lesson->created_at->format('d.m.Y') }}
                </span>
                @if($lesson->updated_at != $lesson->created_at)
                    <span class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Aktualizované: {{ $lesson->updated_at->format('d.m.Y') }}
                    </span>
                @endif
            </div>
        </header>

        <!-- Obsah lekcie -->
        <div class="lesson-content-wrapper">
            @include('components.lesson-sidebar')

            <!-- Основной контент -->
            <article class="lesson-detail-content">
                <div class="markdown-content" id="lesson-content">
                    {!! $lesson->content !!}
                </div>
            </article>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
<link rel="stylesheet" href="{{ asset('css/lesson-sidebar.css') }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>
<script type="module" src="{{ asset('js/lesson-viewer.js') }}"></script>
@endpush
@endsection
