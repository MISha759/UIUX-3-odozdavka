@php
$lang = session('lang', 'sk');
$translations = [
    'sk' => [
        'search_placeholder' => 'Rýchle vyhľadávanie',
        'all_lessons' => 'Všetky lekcie',
        'switch_lang' => 'EN',
    ],
    'en' => [
        'search_placeholder' => 'Quick search',
        'all_lessons' => 'All lessons',
        'switch_lang' => 'SK',
    ],
];
$t = function($key) use ($translations, $lang) {
    return $translations[$lang][$key] ?? $key;
};
@endphp

<header class="app-header">
    <div class="app-header__container">
        <a href="{{ route('lessons.index') }}" class="app-header__logo">
            <div class="app-header__logo-circle">F</div>
            <span class="app-header__logo-text">Fyzika 1</span>
        </a>

        <div class="app-header__search">
            <svg class="app-header__search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input 
                type="text" 
                class="app-header__search-input" 
                placeholder="{{ $t('search_placeholder') }}"
            />
        </div>

        <nav class="app-header__nav">
            <a href="{{ route('lessons.index') }}" class="app-header__nav-link {{ request()->routeIs('lessons.index') ? 'app-header__nav-link--active' : '' }}">
                {{ $t('all_lessons') }}
            </a>
        </nav>

        <div class="app-header__actions">
            <button class="app-header__lang-btn" onclick="toggleLanguage()">
                {{ $t('switch_lang') }}
            </button>
            <button class="app-header__theme-btn" onclick="toggleTheme()">
                <svg class="app-header__theme-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<script>
function toggleLanguage() {
    const currentLang = '{{ $lang }}';
    const newLang = currentLang === 'sk' ? 'en' : 'sk';
    fetch('/set-language/' + newLang, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
        .then(() => window.location.reload());
}

function toggleTheme() {
    document.documentElement.classList.toggle('dark-theme');
    const isDark = document.documentElement.classList.contains('dark-theme');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
}

if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.classList.add('dark-theme');
}
</script>
