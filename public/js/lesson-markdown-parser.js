/**
 * Markdown Parser Module
 * Парсит markdown в HTML с поддержкой математических формул
 */

export function parseMarkdown(markdown) {
    let html = markdown;
    
    const mathStore = [];
    const codeBlocks = [];
    const inlineCodes = [];
    let headingIndex = 0;
    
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
    html = html.replace(/```(\w+)?\n([\s\S]*?)```/g, (match, lang, code) => {
        const id = codeBlocks.length;
        codeBlocks.push({ lang: lang || '', code: code.trim() });
        return `〖CODEBLOCK${id}〗`;
    });
    
    // Store inline code
    html = html.replace(/`([^`]+)`/g, (match, code) => {
        const id = inlineCodes.length;
        inlineCodes.push(code);
        return `〖INLINECODE${id}〗`;
    });
    
    // Headers with IDs - обрабатываем построчно для правильного порядка
    const lines = html.split('\n');
    html = lines.map(line => {
        // H3
        if (/^###\s+(.+)$/.test(line)) {
            const text = line.match(/^###\s+(.+)$/)[1];
            const result = `<h3 id="heading-${headingIndex}">${text}</h3>`;
            headingIndex++;
            return result;
        }
        // H2
        else if (/^##\s+(.+)$/.test(line)) {
            const text = line.match(/^##\s+(.+)$/)[1];
            const result = `<h2 id="heading-${headingIndex}">${text}</h2>`;
            headingIndex++;
            return result;
        }
        // H1
        else if (/^#\s+(.+)$/.test(line)) {
            const text = line.match(/^#\s+(.+)$/)[1];
            const result = `<h1 id="heading-${headingIndex}">${text}</h1>`;
            headingIndex++;
            return result;
        }
        return line;
    }).join('\n');
    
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
