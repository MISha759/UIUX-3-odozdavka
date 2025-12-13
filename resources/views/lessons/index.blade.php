@extends('layouts.public')

@section('title', 'Všetky lekcie - Študijný portál')

@section('content')
<div class="lessons-page">
    <div class="lessons-container">
        <!-- Hlavička stránky -->
        <div class="page-header">
            <h1 class="page-title">Všetky lekcie</h1>
            <p class="page-subtitle">Prehľad dostupných vzdelávacích lekcií</p>
        </div>

        <!-- Zoznam lekcií -->
        @if($lessons->count() > 0)
            <div class="lessons-list">
                @foreach($lessons as $lesson)
                    <div class="lesson-row">
                        <h2 class="lesson-title">{{ $lesson->title }}</h2>
                        <a href="{{ route('lessons.show', $lesson->id) }}" class="btn-open">
                            Otvoriť
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Stránkovanie -->
            @if($lessons->hasPages())
                <div class="pagination-wrapper">
                    {{ $lessons->links() }}
                </div>
            @endif
        @else
            <!-- Prázdny stav -->
            <div class="empty-state">
                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h2 class="empty-title">Zatiaľ tu nie sú žiadne lekcie</h2>
                <p class="empty-description">Lekcie sa objavia hneď, ako ich vytvorí učiteľ.</p>
            </div>
        @endif
    </div>
</div>
@endsection
