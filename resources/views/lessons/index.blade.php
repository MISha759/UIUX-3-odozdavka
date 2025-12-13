@php
$lang = session('lang', 'sk');
$translations = [
    'sk' => [
        'page_title' => 'Všetky lekcie - Študijný portál',
        'title' => 'Všetky lekcie',
        'subtitle' => 'Prehľad dostupných vzdelávacích lekcií',
        'empty_title' => 'Zatiaľ tu nie sú žiadne lekcie',
        'empty_description' => 'Lekcie sa objavia hneď, ako ich vytvorí učiteľ.',
        'info_title' => 'O študijnom portáli',
        'info_text' => 'Tento portál poskytuje prístup k vzdelávacím materiálom z fyziky. Všetky lekcie sú prehľadne organizované a kedykoľvek dostupné pre vaše štúdium.',
        'features_title' => 'Čo vám portál ponúka',
        'feature_1' => 'Prehľadne spracované učebné materiály',
        'feature_2' => 'Prístup k lekciám kedykoľvek a kdekoľvek',
        'feature_3' => 'Pravidelne aktualizovaný obsah',
    ],
    'en' => [
        'page_title' => 'All Lessons - Study Portal',
        'title' => 'All Lessons',
        'subtitle' => 'Overview of available educational lessons',
        'empty_title' => 'No lessons yet',
        'empty_description' => 'Lessons will appear as soon as they are created by the teacher.',
        'info_title' => 'About the Study Portal',
        'info_text' => 'This portal provides access to educational materials in physics. All lessons are clearly organized and available for your study at any time.',
        'features_title' => 'What the portal offers',
        'feature_1' => 'Well-organized educational materials',
        'feature_2' => 'Access to lessons anytime, anywhere',
        'feature_3' => 'Regularly updated content',
    ],
];
$t = function($key) use ($translations, $lang) {
    return $translations[$lang][$key] ?? $key;
};
@endphp

@extends('layouts.public')

@section('title', $t('page_title'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lessons-page.css') }}">
@endpush

@section('content')
<div class="lessons-page">
    <div class="lessons-container">
        <x-lessons.page-header 
            :title="$t('title')" 
            :subtitle="$t('subtitle')" 
        />

        @if($lessons->count() > 0)
            <x-lessons.lessons-list :lessons="$lessons" />

            @if($lessons->hasPages())
                <div class="pagination-wrapper">
                    {{ $lessons->links() }}
                </div>
            @endif
        @else
            <x-lessons.empty-state 
                :title="$t('empty_title')"
                :description="$t('empty_description')"
            />
        @endif

        <div class="info-section">
            <div class="info-card">
                <h2 class="info-title">{{ $t('info_title') }}</h2>
                <p class="info-text">{{ $t('info_text') }}</p>
            </div>

            <div class="features-card">
                <h3 class="features-title">{{ $t('features_title') }}</h3>
                <ul class="features-list">
                    <li class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $t('feature_1') }}</span>
                    </li>
                    <li class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $t('feature_2') }}</span>
                    </li>
                    <li class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $t('feature_3') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
