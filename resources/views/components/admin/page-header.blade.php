@props(['title', 'createRoute' => null, 'createLabel' => 'Vytvoriť'])

<div class="lesson-header">
    <h1 class="lesson-title">{{ $title }}</h1>
    @if($createRoute)
        <a href="{{ $createRoute }}" class="btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ $createLabel }}
        </a>
    @endif
</div>
