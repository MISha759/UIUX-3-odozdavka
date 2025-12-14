/**
 * Lesson Viewer Main Module
 * Главный модуль для отображения лекций
 */

import { parseMarkdown } from './lesson-markdown-parser.js';
import { renderMath } from './lesson-math-renderer.js';
import { initializeSidebar } from './lesson-table-of-contents.js';
import { initializeTestsPanel } from './lesson-tests-panel.js';

document.addEventListener('DOMContentLoaded', function() {
    const contentElement = document.getElementById('lesson-content');
    
    if (!contentElement) {
        console.error('Lesson content element not found');
        return;
    }
    
    const rawContent = contentElement.textContent.trim();
    
    // Parse markdown to HTML
    const htmlContent = parseMarkdown(rawContent);
    contentElement.innerHTML = htmlContent;
    
    console.log('Content after parsing:', contentElement.innerHTML);
    
    // Render mathematical formulas
    renderMath(contentElement);
    
    // Initialize sidebar with tabs and themes
    initializeSidebar();
    
    // Initialize tests panel
    initializeTestsPanel();
});
