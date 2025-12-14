<aside class="lesson-sidebar" id="lesson-sidebar">
    <div class="sidebar-tabs">
        <button class="sidebar-tab active" data-tab="themes">Témy</button>
        <button class="sidebar-tab" data-tab="tests">Testy</button>
    </div>
    
    <div class="sidebar-content">
        <nav class="sidebar-nav active" id="themes-nav">
            @if(isset($themes) && count($themes) > 0)
                @foreach($themes as $theme)
                    <div class="theme-item">
                        <button class="theme-header" data-theme-id="{{ $theme['id'] }}">
                            <span>{{ $theme['text'] }}</span>
                            @if(count($theme['subthemes']) > 0)
                                <svg class="theme-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            @endif
                        </button>
                        
                        @if(count($theme['subthemes']) > 0)
                            <div class="theme-sublist" data-theme-id="{{ $theme['id'] }}">
                                @foreach($theme['subthemes'] as $subtheme)
                                    <a href="#{{ $subtheme['id'] }}" class="subtheme-item" data-subtheme-id="{{ $subtheme['id'] }}">
                                        <img src="{{ asset('images/sub-topic-icon.png') }}" alt="" class="subtheme-icon">
                                        <span>{{ $subtheme['text'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="sidebar-empty">Žiadne nadpisy</p>
            @endif
        </nav>
        
        <nav class="sidebar-nav" id="tests-nav">
            <p class="sidebar-empty">ZAČNITE TEST</p>
        </nav>
    </div>
</aside>
