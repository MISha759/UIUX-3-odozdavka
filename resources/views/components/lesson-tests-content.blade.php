<div class="test-content" id="test-content" style="display: none;">
    <div class="test-body">
        <div class="test-start-panel">
            <div class="test-start-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                    <path d="M8 5v14l11-7z" fill="#2B7FFF"/>
                </svg>
            </div>
            <h2 class="test-start-title">Zrýchlenie</h2>
            <p class="test-start-description">
                Ste pripravení začať? Kliknite na tlačidlo<br>nižšie pre spustenie testu.
            </p>
            <div class="test-start-meta">
                <div class="test-meta-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="#2B7FFF" stroke-width="2"/>
                        <path d="M12 6v6l4 2" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>5 min</span>
                </div>
                <div class="test-meta-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="#2B7FFF" stroke-width="2"/>
                        <path d="M12 8v4M12 16h.01" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>5 otázok</span>
                </div>
                <div class="test-meta-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L14.5 9H22L16 13.5L18.5 21L12 16L5.5 21L8 13.5L2 9H9.5L12 2Z" stroke="#2B7FFF" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <span>70%</span>
                </div>
            </div>
            <button class="btn-start-test-main" data-test-id="1">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M8 5v14l11-7z" fill="white"/>
                </svg>
                Začať Test
            </button>
            <button class="btn-back-to-topic">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Späť k téme
            </button>
        </div>

        <div class="test-question-panel" style="display: none;">
            <div class="test-question-header">
                <button class="btn-exit-test" id="btn-exit-test">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M6 18L18 6M6 6l12 12" stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <span class="test-question-number" id="question-number">Otázka 1 z 5</span>
            </div>
            <div class="test-question-content">
                <h3 class="test-question-title" id="question-title"></h3>
                <div class="test-question-options" id="question-options"></div>
            </div>
            <div class="test-progress-bar">
                <span class="test-progress-label" id="progress-label">Pokrok</span>
                <span class="test-progress-count" id="progress-count">2/5</span>
            </div>
            <div class="test-progress-bar-fill-wrapper">
                <div class="test-progress-bar-fill" id="progress-bar-fill" style="width: 0%"></div>
            </div>
            <div class="test-question-actions">
                <button class="btn-test-back" id="btn-test-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18l-6-6 6-6" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="btn-test-back-text">Späť</span>
                </button>
                <button class="btn-test-next" id="btn-test-next">
                    <span class="btn-test-next-text">Ďalej</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M9 18l6-6-6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="test-results-panel" style="display: none;">
            <div class="test-results-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="#2B7FFF" stroke-width="2"/>
                    <path d="M9 12l2 2 4-4" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="test-results-title">Test dokončený!</h2>
            <p class="test-results-score" id="test-score">0/5</p>
            <p class="test-results-description">
                <span id="results-message"></span>
            </p>
            <div class="test-results-actions">
                <button class="btn-test-restart" id="btn-test-restart">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M21 2v6h-6M3 12a9 9 0 0 1 15-6.7L21 8M3 22v-6h6M21 12a9 9 0 0 1-15 6.7L3 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Opakovať test</span>
                </button>
                <button class="btn-test-back-to-topic" id="btn-test-back-to-topic">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="#2B7FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Späť k téme</span>
                </button>
            </div>
        </div>
    </div>
</div>
