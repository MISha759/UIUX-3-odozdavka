@php
$lang = session('lang', 'sk');
$translations = [
    'sk' => ['open' => 'Otvoriť'],
    'en' => ['open' => 'Open'],
];
$t = function($key) use ($translations, $lang) {
    return $translations[$lang][$key] ?? $key;
};
@endphp

<div class="lesson-card">
    <div class="lesson-card-content">
        <div class="lesson-info">
            <h2 class="lesson-title">{{ $lesson->title }}</h2>
            @if($lesson->short_description)
                <p class="lesson-description">{{ $lesson->short_description }}</p>
            @endif
        </div>
        <div class="lesson-action">
            <a href="{{ route('lessons.show', $lesson->id) }}" class="btn-open">
                {{ $t('open') }}
            </a>
        </div>
    </div>
</div>
