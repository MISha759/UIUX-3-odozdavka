@extends('admin.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/lessons.css') }}">
<!-- KaTeX CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" integrity="sha384-n8MVd4RsNIU0tAv4ct0nTaAbDJwPJzDEaqSD1odI+WdtXRGWt2kTvGFasHpSy3SV" crossorigin="anonymous">

<div class="lesson-page">
    <div class="lesson-container">
        <a href="{{ route('admin.lessons.index') }}" class="back-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Späť na zoznam
        </a>
        
        @if(session('success'))
            <div class="alert-box" style="background: #D1FAE5; border: 1px solid #6EE7B7; color: #065F46; margin-bottom: 24px;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="lesson-header" style="margin-bottom: 24px;">
            <h1 class="lesson-title">{{ $lesson->title }}</h1>
            <div style="margin-top: 16px;">
                <a href="{{ route('admin.lessons.edit', $lesson->id) }}" class="btn-primary" style="display: inline-block; text-decoration: none;">
                    Upraviť lekciu
                </a>
            </div>
        </div>
        
        <div class="lesson-form">
            <div class="form-group" style="margin-bottom: 32px;">
                <h3 style="font-size: 18px; font-weight: 600; color: #1A1A1A; margin-bottom: 16px;">Obsah lekcie</h3>
                @if($lesson->content)
                    <div class="markdown-preview" id="lesson-content">
                        <!-- Content will be rendered by JavaScript -->
                    </div>
                @else
                    <p style="color: #6B6B6B; font-style: italic;">Obsah lekcie nebol ešte pridaný.</p>
                @endif
            </div>
            
            <div style="padding-top: 32px; border-top: 1px solid #E5E5E5;">
                <h3 style="font-size: 18px; font-weight: 600; color: #1A1A1A; margin-bottom: 16px;">Informácie</h3>
                <dl style="display: grid; grid-template-columns: 200px 1fr; gap: 12px; margin: 0;">
                    <dt style="color: #6B6B6B; font-weight: 500;">ID:</dt>
                    <dd style="margin: 0; color: #1A1A1A;">{{ $lesson->id }}</dd>
                    
                    <dt style="color: #6B6B6B; font-weight: 500;">Dátum vytvorenia:</dt>
                    <dd style="margin: 0; color: #1A1A1A;">{{ $lesson->created_at->format('d.m.Y H:i:s') }}</dd>
                    
                    <dt style="color: #6B6B6B; font-weight: 500;">Posledná aktualizácia:</dt>
                    <dd style="margin: 0; color: #1A1A1A;">{{ $lesson->updated_at->format('d.m.Y H:i:s') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- KaTeX JavaScript - load before markdown editor -->
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" integrity="sha384-XjKyOOlGwcjNTAIQHIpgOno0Hl1YQqzUOEleOLALmuqehneUG+vnGctmUb0ZY0l8" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
<script src="{{ asset('js/markdown-editor.js') }}"></script>
<script>
    // Render markdown content
    document.addEventListener('DOMContentLoaded', function() {
        const contentDiv = document.getElementById('lesson-content');
        if (contentDiv) {
            const markdownContent = @json($lesson->content ?? '');
            
            // Create a temporary MarkdownEditor instance just for parsing
            const tempTextarea = document.createElement('textarea');
            tempTextarea.style.display = 'none';
            document.body.appendChild(tempTextarea);
            
            const parser = new MarkdownEditor(tempTextarea.id = 'temp-parser', null);
            contentDiv.innerHTML = parser.parseMarkdown(markdownContent);
            
            document.body.removeChild(tempTextarea);
            
            // Render math formulas with KaTeX
            if (typeof renderMathInElement === 'function') {
                renderMathInElement(contentDiv, {
                    delimiters: [
                        {left: '$$', right: '$$', display: true},
                        {left: '$', right: '$', display: false}
                    ],
                    throwOnError: false,
                    trust: true
                });
            }
        }
    });
</script>
@endsection
