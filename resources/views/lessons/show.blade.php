@extends('layouts.public')

@section('title', $lesson->title . ' - Študijný portál')

@section('content')
<div class="lesson-detail-page">
    <div class="lesson-detail-container">
        <!-- Navigácia späť -->
        <a href="{{ route('lessons.index') }}" class="back-navigation">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Späť na všetky lekcie</span>
        </a>

        <!-- Hlavička lekcie -->
        <header class="lesson-detail-header">
            <h1 class="lesson-detail-title">{{ $lesson->title }}</h1>
            <div class="lesson-detail-meta">
                <span class="meta-item">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Vytvorené: {{ $lesson->created_at->format('d.m.Y') }}
                </span>
                @if($lesson->updated_at != $lesson->created_at)
                    <span class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Aktualizované: {{ $lesson->updated_at->format('d.m.Y') }}
                    </span>
                @endif
            </div>
        </header>

        <!-- Obsah lekcie -->
        <div class="lesson-content-wrapper">
            <!-- Боковая панель с навигацией -->
            <aside class="lesson-sidebar" id="lesson-sidebar">
                <div class="sidebar-header">
                    <h3>Obsah</h3>
                </div>
                <nav class="sidebar-nav" id="table-of-contents">
                    <!-- TOC будет сгенерирован динамически -->
                </nav>
            </aside>

            <!-- Основной контент -->
            <article class="lesson-detail-content">
                <div class="markdown-content" id="lesson-content">
                    {!! $lesson->content !!}
                </div>
            </article>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentElement = document.getElementById('lesson-content');
    const rawContent = contentElement.textContent.trim();
    
    /**
     * Parsuje markdown do HTML (presne ako v editore)
     */
    function parseMarkdown(markdown) {
        let html = markdown;
        
        // Escape special characters first but protect math
        const mathStore = [];
        
        // Store block math $$...$$ (multiline)
        html = html.replace(/\$\$([\s\S]*?)\$\$/g, (match) => {
            const id = mathStore.length;
            mathStore.push({ type: 'block', content: match });
            return `〖MATHBLOCK${id}〗`;
        });
        
        // Store inline math $...$
        html = html.replace(/\$([^\$\n]+?)\$/g, (match) => {
            const id = mathStore.length;
            mathStore.push({ type: 'inline', content: match });
            return `〖MATHINLINE${id}〗`;
        });
        
        // Store code blocks to protect them
        const codeBlocks = [];
        html = html.replace(/```(\w+)?\n([\s\S]*?)```/g, (match, lang, code) => {
            const id = codeBlocks.length;
            codeBlocks.push({ lang: lang || '', code: code.trim() });
            return `〖CODEBLOCK${id}〗`;
        });
        
        // Store inline code
        const inlineCodes = [];
        html = html.replace(/`([^`]+)`/g, (match, code) => {
            const id = inlineCodes.length;
            inlineCodes.push(code);
            return `〖INLINECODE${id}〗`;
        });
        
        // Headers
        html = html.replace(/^### (.*$)/gim, '<h3>$1</h3>');
        html = html.replace(/^## (.*$)/gim, '<h2>$1</h2>');
        html = html.replace(/^# (.*$)/gim, '<h1>$1</h1>');
        
        // Bold (**text** or __text__)
        html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/__([^_]+)__/g, '<strong>$1</strong>');
        
        // Italic (*text* or _text_)
        html = html.replace(/\*([^*\n]+)\*/g, '<em>$1</em>');
        html = html.replace(/_([^_\n]+)_/g, '<em>$1</em>');
        
        // Images ![alt](url) - MUST be before regular links!
        html = html.replace(/!\[([^\]]*)\]\(([^)]+)\)/g, '<img src="$2" alt="$1" loading="lazy" />');
        
        // Wikilinks ([[Lekcia]])
        html = html.replace(/\[\[([^\]]+)\]\]/g, '<a href="#" class="wikilink" data-lesson="$1">$1</a>');
        
        // Links [text](url)
        html = html.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank">$1</a>');
        
        // Unordered lists
        html = html.replace(/^\* (.+)$/gim, '<li>$1</li>');
        html = html.replace(/^- (.+)$/gim, '<li>$1</li>');
        html = html.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');
        
        // Ordered lists
        html = html.replace(/^\d+\. (.+)$/gim, '<li>$1</li>');
        
        // Blockquotes
        html = html.replace(/^> (.+)$/gim, '<blockquote>$1</blockquote>');
        
        // Line breaks to paragraphs
        html = html.split('\n\n').map(para => {
            para = para.trim();
            if (para && !para.startsWith('<') && !para.includes('〖CODEBLOCK') && !para.includes('〖MATHBLOCK')) {
                return '<p>' + para + '</p>';
            }
            return para;
        }).join('\n');
        
        // Restore code blocks
        codeBlocks.forEach((item, id) => {
            const escaped = item.code
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
            html = html.replace(`〖CODEBLOCK${id}〗`, 
                `<pre><code class="language-${item.lang}">${escaped}</code></pre>`);
        });
        
        // Restore inline code
        inlineCodes.forEach((code, id) => {
            const escaped = code
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
            html = html.replace(`〖INLINECODE${id}〗`, `<code>${escaped}</code>`);
        });
        
        // Restore math formulas - IMPORTANT: restore as-is for KaTeX
        mathStore.forEach((item, id) => {
            const placeholder = item.type === 'block' ? `〖MATHBLOCK${id}〗` : `〖MATHINLINE${id}〗`;
            html = html.replace(placeholder, item.content);
        });
        
        return html;
    }
    
    // Parse markdown
    const htmlContent = parseMarkdown(rawContent);
    contentElement.innerHTML = htmlContent;
    
    console.log('Content after parsing:', contentElement.innerHTML);
    
    // Render math with KaTeX immediately
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(contentElement, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ],
            throwOnError: false,
            trust: true
        });
        console.log('KaTeX rendering complete');
    } else {
        console.error('renderMathInElement is not available');
    }
    
    // Генерация Table of Contents
    generateTableOfContents();
    
    // Отслеживание активной секции при скролле
    observeActiveSection();
});

/**
 * Генерирует Table of Contents из заголовков
 */
function generateTableOfContents() {
    const contentElement = document.getElementById('lesson-content');
    const tocElement = document.getElementById('table-of-contents');
    
    if (!contentElement || !tocElement) return;
    
    // Находим все заголовки h1, h2, h3
    const headings = contentElement.querySelectorAll('h1, h2, h3');
    
    if (headings.length === 0) {
        tocElement.innerHTML = '<p style="color: #999; font-size: 14px; padding: 16px;">Žiadne nadpisy</p>';
        return;
    }
    
    const tocList = document.createElement('ul');
    tocList.className = 'toc-list';
    
    headings.forEach((heading, index) => {
        // Добавляем ID к заголовку для якоря
        const id = `heading-${index}`;
        heading.id = id;
        
        // Создаем элемент списка
        const li = document.createElement('li');
        li.className = `toc-item toc-${heading.tagName.toLowerCase()}`;
        
        const link = document.createElement('a');
        link.href = `#${id}`;
        link.textContent = heading.textContent;
        link.className = 'toc-link';
        
        // Плавный скролл к заголовку
        link.addEventListener('click', (e) => {
            e.preventDefault();
            heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            // Обновляем активный элемент
            document.querySelectorAll('.toc-link').forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
        
        li.appendChild(link);
        tocList.appendChild(li);
    });
    
    tocElement.appendChild(tocList);
}

/**
 * Отслеживает активную секцию при скролле
 */
function observeActiveSection() {
    const headings = document.querySelectorAll('#lesson-content h1, #lesson-content h2, #lesson-content h3');
    const tocLinks = document.querySelectorAll('.toc-link');
    
    if (headings.length === 0) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.id;
                
                // Убираем активный класс со всех ссылок
                tocLinks.forEach(link => link.classList.remove('active'));
                
                // Добавляем активный класс к соответствующей ссылке
                const activeLink = document.querySelector(`.toc-link[href="#${id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    }, {
        rootMargin: '-20% 0px -70% 0px'
    });
    
    headings.forEach(heading => observer.observe(heading));
}
</script>
@endpush
@endsection
