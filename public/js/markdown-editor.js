/**
 * Minimalistický Markdown Editor s podporou Obsidian-štýlových funkcií
 */

class MarkdownEditor {
    constructor(textareaId, previewId) {
        this.textarea = document.getElementById(textareaId);
        this.preview = document.getElementById(previewId);
        this.viewMode = 'split'; // 'editor', 'preview', 'split'
        
        if (!this.textarea) {
            console.error('Textarea not found:', textareaId);
            return;
        }
        
        this.init();
    }
    
    init() {
        // Initial render
        this.updatePreview();
        
        // Listen for changes
        this.textarea.addEventListener('input', () => {
            this.updatePreview();
            this.triggerAutosave();
        });
        
        // Tab support
        this.textarea.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                e.preventDefault();
                this.insertAtCursor('    ');
            }
        });
    }
    
    /**
     * Aktualizuje náhľad markdown obsahu
     */
    updatePreview() {
        if (!this.preview) return;
        
        const markdown = this.textarea.value;
        const html = this.parseMarkdown(markdown);
        this.preview.innerHTML = html;
        
        // Render math with KaTeX immediately
        this.renderMath();
    }
    
    /**
     * Render mathematical formulas with KaTeX
     */
    renderMath() {
        if (!this.preview) return;
        
        if (typeof renderMathInElement === 'function') {
            try {
                renderMathInElement(this.preview, {
                    delimiters: [
                        {left: '$$', right: '$$', display: true},
                        {left: '$', right: '$', display: false}
                    ],
                    throwOnError: false,
                    trust: true,
                    strict: false
                });
            } catch (error) {
                console.error('KaTeX rendering error:', error);
            }
        }
    }
    
    /**
     * Parsuje markdown do HTML
     */
    parseMarkdown(markdown) {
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
            codeBlocks.push({ lang: lang || 'text', code: code.trim() });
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
            // Don't wrap if it's already HTML or contains placeholders
            if (!para.match(/^<[hupd]/) && !para.includes('〖')) {
                return `<p>${para.replace(/\n/g, '<br>')}</p>`;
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
    
    /**
     * Vloží text na pozíciu kurzora
     */
    insertAtCursor(text) {
        const start = this.textarea.selectionStart;
        const end = this.textarea.selectionEnd;
        const value = this.textarea.value;
        
        this.textarea.value = value.substring(0, start) + text + value.substring(end);
        this.textarea.selectionStart = this.textarea.selectionEnd = start + text.length;
        this.textarea.focus();
        
        this.updatePreview();
        this.triggerAutosave();
    }
    
    /**
     * Obalí označený text
     */
    wrapSelection(before, after = before) {
        const start = this.textarea.selectionStart;
        const end = this.textarea.selectionEnd;
        const value = this.textarea.value;
        const selection = value.substring(start, end);
        
        if (selection) {
            this.textarea.value = value.substring(0, start) + before + selection + after + value.substring(end);
            this.textarea.selectionStart = start + before.length;
            this.textarea.selectionEnd = end + before.length;
        } else {
            this.textarea.value = value.substring(0, start) + before + after + value.substring(end);
            this.textarea.selectionStart = this.textarea.selectionEnd = start + before.length;
        }
        
        this.textarea.focus();
        this.updatePreview();
        this.triggerAutosave();
    }
    
    /**
     * Vloží prefix na začiatok riadka
     */
    insertLinePrefix(prefix) {
        const start = this.textarea.selectionStart;
        const value = this.textarea.value;
        const lineStart = value.lastIndexOf('\n', start - 1) + 1;
        
        this.textarea.value = value.substring(0, lineStart) + prefix + value.substring(lineStart);
        this.textarea.selectionStart = this.textarea.selectionEnd = start + prefix.length;
        this.textarea.focus();
        
        this.updatePreview();
        this.triggerAutosave();
    }
    
    /**
     * Toolbar akcie
     */
    insertHeading(level) {
        const prefix = '#'.repeat(level) + ' ';
        this.insertLinePrefix(prefix);
    }
    
    toggleBold() {
        this.wrapSelection('**');
    }
    
    toggleItalic() {
        this.wrapSelection('*');
    }
    
    insertLink() {
        this.showLinkModal();
    }
    
    insertImage() {
        this.showImageModal();
    }
    
    insertMath() {
        this.showMathModal();
    }
    
    insertCodeBlock() {
        const lang = prompt('Zadajte jazyk (napr. python, javascript):', 'python');
        if (lang !== null) {
            this.insertAtCursor(`\n\`\`\`${lang}\n\n\`\`\`\n`);
        }
    }
    
    insertList(ordered = false) {
        const prefix = ordered ? '1. ' : '- ';
        this.insertLinePrefix(prefix);
    }
    
    /**
     * Zmena view módu
     */
    setViewMode(mode) {
        this.viewMode = mode;
        const wrapper = document.querySelector('.markdown-editor-wrapper');
        
        if (wrapper) {
            wrapper.className = 'markdown-editor-wrapper view-mode-' + mode;
        }
        
        // Update active button
        document.querySelectorAll('.view-toggle-button').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.view === mode);
        });
    }
    
    /**
     * Modálne okná
     */
    showLinkModal() {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">Vytvoriť prepojenie</div>
                <div class="modal-body">
                    <label style="display: block; margin-bottom: 16px;">
                        <input type="radio" name="link-type" value="external" checked style="margin-right: 8px;">
                        Externý odkaz
                    </label>
                    <input type="text" id="external-url" class="modal-input" placeholder="https://" />
                    
                    <label style="display: block; margin: 16px 0;">
                        <input type="radio" name="link-type" value="internal" style="margin-right: 8px;">
                        Interná lekcia
                    </label>
                    <input type="text" id="internal-lesson" class="modal-input" placeholder="Názov lekcie" />
                    
                    <input type="text" id="link-text" class="modal-input" placeholder="Text odkazu (voliteľné)" style="margin-top: 16px;" />
                </div>
                <div class="modal-actions">
                    <button class="btn-secondary" onclick="this.closest('.modal-overlay').remove()">Zrušiť</button>
                    <button class="btn-primary" id="insert-link-btn">Vložiť</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        document.getElementById('insert-link-btn').addEventListener('click', () => {
            const type = document.querySelector('input[name="link-type"]:checked').value;
            const linkText = document.getElementById('link-text').value;
            
            if (type === 'external') {
                const url = document.getElementById('external-url').value;
                if (url) {
                    const text = linkText || url;
                    this.insertAtCursor(`[${text}](${url})`);
                }
            } else {
                const lesson = document.getElementById('internal-lesson').value;
                if (lesson) {
                    const text = linkText || lesson;
                    this.insertAtCursor(`[[${lesson}]]`);
                }
            }
            
            modal.remove();
        });
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.remove();
        });
    }
    
    showImageModal() {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">Vložiť obrázok</div>
                <div class="modal-body">
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 12px;">
                            <input type="radio" name="image-type" value="upload" checked style="margin-right: 8px;">
                            Nahrať z počítača
                        </label>
                        
                        <div id="upload-section" style="display: block;">
                            <div style="border: 2px dashed #E5E5E5; border-radius: 8px; padding: 32px; text-align: center; background: #FAFAFA; cursor: pointer; transition: all 150ms;" id="drop-zone">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 16px; color: #6B6B6B;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p style="margin: 0 0 8px; color: #1A1A1A; font-weight: 500;">Kliknite pre výber súboru</p>
                                <p style="margin: 0; color: #6B6B6B; font-size: 13px;">alebo presuňte súbor sem</p>
                                <input type="file" id="image-file" accept="image/*" style="display: none;" />
                            </div>
                            <div id="upload-preview" style="margin-top: 16px; display: none;">
                                <img id="preview-img" style="max-width: 100%; max-height: 200px; border-radius: 6px; border: 1px solid #E5E5E5;" />
                                <p id="file-name" style="margin: 8px 0 0; font-size: 13px; color: #6B6B6B;"></p>
                            </div>
                            <div id="upload-progress" style="margin-top: 16px; display: none;">
                                <div style="background: #E5E5E5; height: 4px; border-radius: 2px; overflow: hidden;">
                                    <div id="progress-bar" style="background: #3B82F6; height: 100%; width: 0%; transition: width 0.3s;"></div>
                                </div>
                                <p style="margin: 8px 0 0; font-size: 13px; color: #6B6B6B; text-align: center;">Nahrávanie...</p>
                            </div>
                        </div>
                    </div>
                    
                    <div style="border-top: 1px solid #E5E5E5; padding-top: 16px;">
                        <label style="display: block; margin-bottom: 12px;">
                            <input type="radio" name="image-type" value="url" style="margin-right: 8px;">
                            URL adresa
                        </label>
                        
                        <div id="url-section" style="display: none;">
                            <input type="text" id="image-url" class="modal-input" placeholder="https://" style="margin-bottom: 16px;" />
                        </div>
                    </div>
                    
                    <label style="display: block; margin-top: 16px; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #6B6B6B;">
                        Alternatívny text:
                    </label>
                    <input type="text" id="image-alt" class="modal-input" placeholder="Popis obrázka" />
                </div>
                <div class="modal-actions">
                    <button class="btn-secondary" onclick="this.closest('.modal-overlay').remove()">Zrušiť</button>
                    <button class="btn-primary" id="insert-image-btn">Vložiť</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Elements
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('image-file');
        const uploadSection = document.getElementById('upload-section');
        const urlSection = document.getElementById('url-section');
        const uploadPreview = document.getElementById('upload-preview');
        const previewImg = document.getElementById('preview-img');
        const fileName = document.getElementById('file-name');
        const uploadProgress = document.getElementById('upload-progress');
        const progressBar = document.getElementById('progress-bar');
        
        let selectedFile = null;
        let uploadedUrl = null;
        
        // Toggle sections
        document.querySelectorAll('input[name="image-type"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                if (e.target.value === 'upload') {
                    uploadSection.style.display = 'block';
                    urlSection.style.display = 'none';
                } else {
                    uploadSection.style.display = 'none';
                    urlSection.style.display = 'block';
                }
            });
        });
        
        // Click to select file
        dropZone.addEventListener('click', () => fileInput.click());
        
        // File selection
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });
        
        // Drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#3B82F6';
            dropZone.style.background = '#EFF6FF';
        });
        
        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#E5E5E5';
            dropZone.style.background = '#FAFAFA';
        });
        
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#E5E5E5';
            dropZone.style.background = '#FAFAFA';
            
            if (e.dataTransfer.files.length > 0) {
                handleFile(e.dataTransfer.files[0]);
            }
        });
        
        const handleFile = (file) => {
            if (!file.type.startsWith('image/')) {
                alert('Prosím vyberte obrázok');
                return;
            }
            
            selectedFile = file;
            
            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                fileName.textContent = file.name;
                uploadPreview.style.display = 'block';
                dropZone.style.display = 'none';
            };
            reader.readAsDataURL(file);
        };
        
        // Insert image
        document.getElementById('insert-image-btn').addEventListener('click', async () => {
            const type = document.querySelector('input[name="image-type"]:checked').value;
            const alt = document.getElementById('image-alt').value || 'Obrázok';
            
            if (type === 'upload' && selectedFile) {
                // Upload file
                const formData = new FormData();
                formData.append('image', selectedFile);
                
                try {
                    uploadProgress.style.display = 'block';
                    progressBar.style.width = '50%';
                    
                    const response = await fetch('/admin/lessons/upload-image', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value
                        },
                        body: formData
                    });
                    
                    progressBar.style.width = '100%';
                    
                    if (response.ok) {
                        const data = await response.json();
                        this.insertAtCursor(`![${alt}](${data.url})`);
                        modal.remove();
                    } else {
                        const error = await response.json();
                        alert('Chyba pri nahrávaní: ' + (error.message || 'Neznáma chyba'));
                        uploadProgress.style.display = 'none';
                        progressBar.style.width = '0%';
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    alert('Chyba pri nahrávaní obrázka');
                    uploadProgress.style.display = 'none';
                    progressBar.style.width = '0%';
                }
            } else if (type === 'url') {
                const url = document.getElementById('image-url').value;
                if (url) {
                    this.insertAtCursor(`![${alt}](${url})`);
                    modal.remove();
                } else {
                    alert('Prosím zadajte URL adresu');
                }
            } else {
                alert('Prosím vyberte obrázok');
            }
        });
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.remove();
        });
    }
    
    showMathModal() {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 800px;">
                <div class="modal-header">Vložiť matematický vzorec</div>
                <div class="modal-body">
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 12px;">
                            <input type="radio" name="math-type" value="inline" checked style="margin-right: 8px;">
                            Inline vzorec (v riadku textu)
                        </label>
                        <label style="display: block; margin-bottom: 12px;">
                            <input type="radio" name="math-type" value="block" style="margin-right: 8px;">
                            Blokový vzorec (samostatný riadok)
                        </label>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <!-- Základné operácie -->
                        <div style="padding: 12px; background: #F9FAFB; border: 1px solid #E5E5E5; border-radius: 6px;">
                            <div style="font-weight: 600; margin-bottom: 8px; color: #374151;">Základné</div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                <button type="button" class="math-template-btn" data-template="\\frac{■}{■}" title="Zlomok">
                                    <span style="font-size: 16px;">a/b</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="■^{■}" title="Mocnina">
                                    <span style="font-size: 16px;">x²</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="■_{■}" title="Index">
                                    <span style="font-size: 16px;">xₙ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\sqrt{■}" title="Odmocnina">
                                    <span style="font-size: 16px;">√x</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\sqrt[■]{■}" title="n-tá odmocnina">
                                    <span style="font-size: 16px;">ⁿ√x</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\frac{■^{■}}{■}" title="Zlomok s mocninou">
                                    <span style="font-size: 14px;">xⁿ/y</span>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Symboly -->
                        <div style="padding: 12px; background: #F9FAFB; border: 1px solid #E5E5E5; border-radius: 6px;">
                            <div style="font-weight: 600; margin-bottom: 8px; color: #374151;">Symboly</div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                <button type="button" class="math-template-btn" data-template="\\pm" title="Plus-mínus">
                                    <span style="font-size: 18px;">±</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\times" title="Násobenie">
                                    <span style="font-size: 18px;">×</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\div" title="Delenie">
                                    <span style="font-size: 18px;">÷</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\leq" title="Menšie alebo rovné">
                                    <span style="font-size: 18px;">≤</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\geq" title="Väčšie alebo rovné">
                                    <span style="font-size: 18px;">≥</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\neq" title="Nerovná sa">
                                    <span style="font-size: 18px;">≠</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\approx" title="Približne rovná sa">
                                    <span style="font-size: 18px;">≈</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\infty" title="Nekonečno">
                                    <span style="font-size: 18px;">∞</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\cdot" title="Bodka (násobenie)">
                                    <span style="font-size: 18px;">·</span>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Funkcie -->
                        <div style="padding: 12px; background: #F9FAFB; border: 1px solid #E5E5E5; border-radius: 6px;">
                            <div style="font-weight: 600; margin-bottom: 8px; color: #374151;">Funkcie</div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                <button type="button" class="math-template-btn" data-template="\\sum_{■}^{■} ■" title="Suma">
                                    <span style="font-size: 16px;">Σ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\prod_{■}^{■} ■" title="Produkt">
                                    <span style="font-size: 16px;">∏</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\int_{■}^{■} ■ \\,dx" title="Integrál">
                                    <span style="font-size: 16px;">∫</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\lim_{■ \\to ■} ■" title="Limita">
                                    <span style="font-size: 14px;">lim</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\log_{■}(■)" title="Logaritmus">
                                    <span style="font-size: 14px;">log</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\sin(■)" title="Sínus">
                                    <span style="font-size: 14px;">sin</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\cos(■)" title="Kosínus">
                                    <span style="font-size: 14px;">cos</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\tan(■)" title="Tangens">
                                    <span style="font-size: 14px;">tan</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="e^{■}" title="Exponenciála">
                                    <span style="font-size: 14px;">eˣ</span>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Grécke písmená -->
                        <div style="padding: 12px; background: #F9FAFB; border: 1px solid #E5E5E5; border-radius: 6px;">
                            <div style="font-weight: 600; margin-bottom: 8px; color: #374151;">Grécke písmená</div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                <button type="button" class="math-template-btn" data-template="\\alpha" title="Alfa">
                                    <span style="font-size: 16px;">α</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\beta" title="Beta">
                                    <span style="font-size: 16px;">β</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\gamma" title="Gama">
                                    <span style="font-size: 16px;">γ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\delta" title="Delta">
                                    <span style="font-size: 16px;">δ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\theta" title="Théta">
                                    <span style="font-size: 16px;">θ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\lambda" title="Lambda">
                                    <span style="font-size: 16px;">λ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\pi" title="Pí">
                                    <span style="font-size: 16px;">π</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\sigma" title="Sigma">
                                    <span style="font-size: 16px;">σ</span>
                                </button>
                                <button type="button" class="math-template-btn" data-template="\\omega" title="Omega">
                                    <span style="font-size: 16px;">ω</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #6B6B6B;">
                        LaTeX vzorec: <span style="font-size: 12px; color: #9CA3AF;">(■ označuje miesto pre vyplnenie)</span>
                    </label>
                    <textarea 
                        id="math-formula" 
                        class="modal-input" 
                        placeholder="Kliknite na tlačidlá hore alebo píšte LaTeX kód..."
                        style="min-height: 80px; font-family: 'JetBrains Mono', monospace; resize: vertical;"
                    ></textarea>
                    
                    <div style="margin-top: 16px; padding: 16px; background: #F9FAFB; border: 1px solid #E5E5E5; border-radius: 6px;">
                        <div style="font-size: 13px; font-weight: 500; color: #6B6B6B; margin-bottom: 8px;">Náhľad:</div>
                        <div id="math-preview" style="font-size: 18px; min-height: 50px; display: flex; align-items: center; justify-content: center; color: #9CA3AF;">
                            Kliknite na tlačidlo alebo zadajte vzorec...
                        </div>
                    </div>
                </div>
                <div class="modal-actions">
                    <button class="btn-secondary" onclick="this.closest('.modal-overlay').remove()">Zrušiť</button>
                    <button class="btn-primary" id="insert-math-btn">Vložiť</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        const formulaInput = document.getElementById('math-formula');
        const mathPreview = document.getElementById('math-preview');
        
        // Template buttons
        document.querySelectorAll('.math-template-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const template = btn.dataset.template;
                const currentValue = formulaInput.value;
                const cursorPos = formulaInput.selectionStart;
                
                // Insert template at cursor position
                const newValue = currentValue.substring(0, cursorPos) + template + currentValue.substring(cursorPos);
                formulaInput.value = newValue;
                
                // Find first ■ after cursor and select it
                const firstPlaceholder = newValue.indexOf('■', cursorPos);
                if (firstPlaceholder !== -1) {
                    formulaInput.setSelectionRange(firstPlaceholder, firstPlaceholder + 1);
                }
                
                formulaInput.focus();
                updatePreview();
            });
        });
        
        // Live preview with MathJax
        function updatePreview() {
            const formula = formulaInput.value.trim().replace(/■/g, '\\Box');
            if (formula && typeof MathJax !== 'undefined') {
                try {
                    mathPreview.innerHTML = `$${formula}$`;
                    MathJax.typesetClear([mathPreview]);
                    MathJax.typesetPromise([mathPreview]).catch((err) => {
                        mathPreview.innerHTML = '<span style="color: #DC2626;">Chyba syntaxe</span>';
                    });
                } catch (error) {
                    mathPreview.innerHTML = '<span style="color: #DC2626;">Chyba syntaxe</span>';
                }
            } else if (formula) {
                mathPreview.innerHTML = '<span style="color: #9CA3AF;">Načítavam náhľad...</span>';
            } else {
                mathPreview.innerHTML = '<span style="color: #9CA3AF;">Kliknite na tlačidlo alebo zadajte vzorec...</span>';
            }
        }
        
        formulaInput.addEventListener('input', updatePreview);
        
        // Insert formula
        document.getElementById('insert-math-btn').addEventListener('click', () => {
            let formula = formulaInput.value.trim().replace(/■/g, '');
            const type = document.querySelector('input[name="math-type"]:checked').value;
            
            if (formula) {
                if (type === 'inline') {
                    this.insertAtCursor(`$${formula}$`);
                } else {
                    this.insertAtCursor(`\n$$\n${formula}\n$$\n`);
                }
                modal.remove();
            } else {
                alert('Prosím zadajte vzorec');
            }
        });
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.remove();
        });
        
        // Focus on input
        setTimeout(() => formulaInput.focus(), 100);
    }
    
    /**
     * Auto-save funkčnosť
     */
    triggerAutosave() {
        clearTimeout(this.autosaveTimeout);
        this.autosaveTimeout = setTimeout(() => {
            this.updateAutosaveIndicator();
        }, 2000);
    }
    
    updateAutosaveIndicator() {
        const indicator = document.querySelector('.autosave-indicator');
        if (indicator) {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('sk-SK', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            indicator.innerHTML = `
                <span class="autosave-dot"></span>
                <span>Automaticky uložené o ${timeStr}</span>
            `;
        }
    }
}

/**
 * Inicializácia pri načítaní stránky
 */
document.addEventListener('DOMContentLoaded', () => {
    const textarea = document.getElementById('markdown-content');
    const preview = document.getElementById('markdown-preview');
    
    if (textarea) {
        // Wait for KaTeX to load
        const initEditor = () => {
            window.markdownEditor = new MarkdownEditor('markdown-content', 'markdown-preview');
            
            // Initial render with KaTeX
            if (textarea.value.trim()) {
                window.markdownEditor.updatePreview();
            }
        };
        
        if (typeof renderMathInElement === 'function') {
            initEditor();
        } else {
            // Wait for KaTeX auto-render to load
            const checkKaTeX = setInterval(() => {
                if (typeof renderMathInElement === 'function') {
                    clearInterval(checkKaTeX);
                    initEditor();
                }
            }, 100);
            
            // Timeout after 5 seconds
            setTimeout(() => {
                clearInterval(checkKaTeX);
                if (typeof renderMathInElement !== 'function') {
                    console.warn('KaTeX not loaded, initializing editor anyway');
                    initEditor();
                }
            }, 5000);
        }
        
        // Toolbar button handlers
        document.querySelectorAll('[data-action]').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const action = button.dataset.action;
                
                switch(action) {
                    case 'h1':
                        window.markdownEditor.insertHeading(1);
                        break;
                    case 'h2':
                        window.markdownEditor.insertHeading(2);
                        break;
                    case 'h3':
                        window.markdownEditor.insertHeading(3);
                        break;
                    case 'bold':
                        window.markdownEditor.toggleBold();
                        break;
                    case 'italic':
                        window.markdownEditor.toggleItalic();
                        break;
                    case 'image':
                        window.markdownEditor.insertImage();
                        break;
                    case 'math':
                        window.markdownEditor.insertMath();
                        break;
                    case 'code':
                        window.markdownEditor.insertCodeBlock();
                        break;
                    case 'list':
                        window.markdownEditor.insertList(false);
                        break;
                    case 'ordered-list':
                        window.markdownEditor.insertList(true);
                        break;
                    case 'link':
                        window.markdownEditor.insertLink();
                        break;
                }
            });
        });
        
        // View toggle handlers
        document.querySelectorAll('.view-toggle-button').forEach(button => {
            button.addEventListener('click', () => {
                const view = button.dataset.view;
                window.markdownEditor.setViewMode(view);
            });
        });
    }
});

/**
 * Toast notification helper
 */
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 150);
    }, 3000);
}

/**
 * Konfirmačné modálne okno pre zmazanie
 */
function confirmDelete(lessonTitle) {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">Odstrániť lekciu?</div>
                <div class="modal-body">
                    Naozaj chcete odstrániť lekciu <strong>"${lessonTitle}"</strong>?<br>
                    Táto akcia je nevratná.
                </div>
                <div class="modal-actions">
                    <button class="btn-secondary" id="cancel-delete">Zrušiť</button>
                    <button class="btn-primary" id="confirm-delete" style="background: #DC2626;">Odstrániť</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        document.getElementById('confirm-delete').addEventListener('click', () => {
            modal.remove();
            resolve(true);
        });
        
        document.getElementById('cancel-delete').addEventListener('click', () => {
            modal.remove();
            resolve(false);
        });
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
                resolve(false);
            }
        });
    });
}

/**
 * Add error handling for images in preview
 */
document.addEventListener('DOMContentLoaded', () => {
    // Add error handling for all images in markdown preview
    const observer = new MutationObserver(() => {
        document.querySelectorAll('.markdown-preview img').forEach(img => {
            if (!img.dataset.errorHandlerAdded) {
                img.dataset.errorHandlerAdded = 'true';
                
                img.addEventListener('error', function() {
                    this.style.border = '2px dashed #DC2626';
                    this.style.padding = '20px';
                    this.style.background = '#FEE2E2';
                    this.style.minHeight = '100px';
                    this.style.display = 'flex';
                    this.style.alignItems = 'center';
                    this.style.justifyContent = 'center';
                    this.alt = `⚠️ Obrázok sa nepodarilo načítať: ${this.src}`;
                });
                
                img.addEventListener('load', function() {
                    this.style.border = '1px solid #E5E5E5';
                });
            }
        });
    });
    
    const previewElements = document.querySelectorAll('.markdown-preview');
    previewElements.forEach(preview => {
        observer.observe(preview, { childList: true, subtree: true });
    });
});
