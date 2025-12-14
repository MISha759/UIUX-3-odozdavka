/**
 * Table of Contents Module
 * Управление оглавлением с табами и раскрывающимися темами
 */

export function initializeSidebar() {
    initializeTabs();
    attachThemeListeners();
    observeActiveSection();
    attachBackToTopicListener();
}

function attachBackToTopicListener() {
    const backButton = document.querySelector('.btn-back-to-topic');
    if (backButton) {
        backButton.addEventListener('click', () => {
            const themesTab = document.querySelector('.sidebar-tab[data-tab="themes"]');
            if (themesTab) {
                themesTab.click();
            }
        });
    }
}

function initializeTabs() {
    const tabs = document.querySelectorAll('.sidebar-tab');
    const navs = document.querySelectorAll('.sidebar-nav');
    const lessonContent = document.getElementById('lesson-content');
    const testContent = document.getElementById('test-content');
    const sidebar = document.getElementById('lesson-sidebar');
    
    if (tabs.length === 0) {
        console.warn('No sidebar tabs found');
        return;
    }
    
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetTab = tab.dataset.tab;
            
            tabs.forEach(t => t.classList.remove('active'));
            navs.forEach(n => n.classList.remove('active'));
            
            tab.classList.add('active');
            const targetNav = document.getElementById(`${targetTab}-nav`);
            if (targetNav) {
                targetNav.classList.add('active');
            }
            
            if (targetTab === 'themes') {
                if (lessonContent) lessonContent.style.display = 'block';
                if (testContent) {
                    testContent.style.display = 'none';
                    testContent.classList.remove('fullscreen');
                }
                if (sidebar) sidebar.classList.remove('hidden');
            } else if (targetTab === 'tests') {
                if (lessonContent) lessonContent.style.display = 'none';
                if (testContent) {
                    testContent.style.display = 'flex';
                    testContent.classList.add('fullscreen');
                }
                if (sidebar) sidebar.classList.add('hidden');
            }
        });
    });
}

function attachThemeListeners() {
    const themeHeaders = document.querySelectorAll('.theme-header:not(.test-header)');
    const subthemeItems = document.querySelectorAll('.subtheme-item');
    
    themeHeaders.forEach(header => {
        header.addEventListener('click', (e) => {
            e.preventDefault();
            const themeId = header.dataset.themeId;
            const sublist = document.querySelector(`.theme-sublist[data-theme-id="${themeId}"]`);
            
            if (sublist) {
                const isExpanded = header.classList.contains('expanded');
                
                if (isExpanded) {
                    // Второй клик - закрыть подтемы и перейти к контенту
                    header.classList.remove('expanded');
                    sublist.classList.remove('expanded');
                    
                    const heading = document.getElementById(themeId);
                    if (heading) {
                        const elementPosition = heading.getBoundingClientRect().top + window.pageYOffset;
                        const offsetPosition = elementPosition - 40;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                } else {
                    // Первый клик - открыть подтемы
                    header.classList.add('expanded');
                    sublist.classList.add('expanded');
                }
            } else {
                // Нет подтем - сразу перейти к контенту
                const heading = document.getElementById(themeId);
                if (heading) {
                    const elementPosition = heading.getBoundingClientRect().top + window.pageYOffset;
                    const offsetPosition = elementPosition - 90;
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    subthemeItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const subthemeId = item.dataset.subthemeId;
            const heading = document.getElementById(subthemeId);
            
            if (heading) {
                const elementPosition = heading.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - 100;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                subthemeItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            }
        });
    });
}

function observeActiveSection() {
    const headings = document.querySelectorAll('#lesson-content h1, #lesson-content h2, #lesson-content h3');
    const subthemeItems = document.querySelectorAll('.subtheme-item');
    
    if (headings.length === 0) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.id;
                
                subthemeItems.forEach(item => item.classList.remove('active'));
                
                const activeItem = document.querySelector(`.subtheme-item[data-subtheme-id="${id}"]`);
                if (activeItem) {
                    activeItem.classList.add('active');
                }
            }
        });
    }, {
        rootMargin: '-20% 0px -70% 0px'
    });
    
    headings.forEach(heading => observer.observe(heading));
}

export function generateTableOfContents() {
    initializeSidebar();
}
