<header class="lesson-header">
    <div class="lesson-header-content">
        <a href="{{ route('lessons.index') }}" class="lesson-back-link">
            <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Späť na všetky lekcie</span>
        </a>
        
        <h1 class="lesson-title">{{ $lesson->title }}</h1>
    </div>
</header>
