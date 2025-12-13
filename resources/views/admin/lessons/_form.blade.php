<div class="form-group">
    <label for="title" class="form-label">Názov lekcie</label>
    <input 
        type="text" 
        class="form-input @error('title') error @enderror" 
        id="title" 
        name="title" 
        value="{{ old('title', $lesson->title ?? '') }}"
        placeholder="Napr. Úvod do programovania v Pythone"
        required
    >
    @error('title')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="short_description" class="form-label">Krátky popis (preview)</label>
    <textarea 
        class="form-input @error('short_description') error @enderror" 
        id="short_description" 
        name="short_description" 
        rows="3"
        style="height: auto; padding: 12px 16px; resize: vertical;"
        placeholder="Stručný popis lekcie, ktorý sa zobrazí na hlavnej stránke (max 150 znakov odporúčané)"
    >{{ old('short_description', $lesson->short_description ?? '') }}</textarea>
    @error('short_description')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="content" class="form-label">Obsah lekcie</label>
    
    <div class="markdown-editor-wrapper view-mode-split">
        <!-- Toolbar -->
        <div class="markdown-toolbar">
            <div class="toolbar-group">
                <button type="button" class="toolbar-button" data-action="h1" title="Nadpis H1">
                    H1
                </button>
                <button type="button" class="toolbar-button" data-action="h2" title="Nadpis H2">
                    H2
                </button>
                <button type="button" class="toolbar-button" data-action="h3" title="Nadpis H3">
                    H3
                </button>
            </div>
            
            <div class="toolbar-group">
                <button type="button" class="toolbar-button" data-action="bold" title="Tučné">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 4h8a4 4 0 014 4 4 4 0 01-4 4H6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12h9a4 4 0 014 4 4 4 0 01-4 4H6z"/>
                    </svg>
                </button>
                <button type="button" class="toolbar-button" data-action="italic" title="Kurzíva">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m2 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </button>
            </div>
            
            <div class="toolbar-group">
                <button type="button" class="toolbar-button" data-action="image" title="Obrázok">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button type="button" class="toolbar-button" data-action="math" title="Matematický vzorec">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button type="button" class="toolbar-button" data-action="list" title="Zoznam">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <button type="button" class="toolbar-button" data-action="link" title="Odkaz">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                </button>
            </div>
            
            <div class="view-toggle">
                <button type="button" class="view-toggle-button" data-view="editor">Editor</button>
                <button type="button" class="view-toggle-button active" data-view="split">Split</button>
                <button type="button" class="view-toggle-button" data-view="preview">Náhľad</button>
            </div>
        </div>
        
        <!-- Editor a Preview -->
        <div class="markdown-content-wrapper">
            <div class="markdown-editor-pane">
                <textarea 
                    id="markdown-content"
                    name="content" 
                    class="markdown-textarea"
                    placeholder="Začnite písať markdown obsah...&#10;&#10;# Nadpis&#10;&#10;Toto je odstavec s **tučným textom** a *kurzívou*.&#10;&#10;- Prvá položka&#10;- Druhá položka&#10;&#10;[[Prepojenie na inú lekciu]]"
                >{{ old('content', $lesson->content ?? '') }}</textarea>
            </div>
            <div class="markdown-preview-pane">
                <div id="markdown-preview" class="markdown-preview">
                    <p style="color: #A0A0A0; font-style: italic;">Náhľad sa zobrazí tu...</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="autosave-indicator" style="display: none;">
        <span class="autosave-dot"></span>
        <span>Pripravené na uloženie</span>
    </div>
    
    @error('content')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-actions">
    <div class="form-actions-left">
        <button type="submit" class="btn-primary">Uložiť</button>
        <a href="{{ route('admin.lessons.index') }}" class="btn-secondary">Zrušiť</a>
    </div>
    
    @if(isset($lesson) && $lesson->id)
    <button 
        type="button" 
        class="btn-delete" 
        onclick="handleDeleteLesson('{{ $lesson->title }}', {{ $lesson->id }})"
    >
        Odstrániť lekciu
    </button>
    @endif
</div>

<!-- KaTeX JavaScript - load before markdown editor -->
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" integrity="sha384-XjKyOOlGwcjNTAIQHIpgOno0Hl1YQqzUOEleOLALmuqehneUG+vnGctmUb0ZY0l8" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
<script src="{{ asset('js/markdown-editor.js') }}"></script>
@if(isset($lesson) && $lesson->id)
<script>
    async function handleDeleteLesson(title, lessonId) {
        const confirmed = await confirmDelete(title);
        
        if (confirmed) {
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/lessons/${lessonId}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endif
