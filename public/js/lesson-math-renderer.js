/**
 * Math Renderer Module
 * Рендеринг математических формул с помощью KaTeX
 */

export function renderMath(contentElement) {
    if (typeof renderMathInElement !== 'function') {
        console.error('renderMathInElement is not available');
        return;
    }
    
    renderMathInElement(contentElement, {
        delimiters: [
            {left: '$$', right: '$$', display: true},
            {left: '$', right: '$', display: false}
        ],
        throwOnError: false,
        trust: true
    });
    
    console.log('KaTeX rendering complete');
}
