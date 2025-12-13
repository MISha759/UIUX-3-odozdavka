/**
 * Table of Contents Module
 * Генерация и управление оглавлением с табами и раскрывающимися темами
 */

export function initializeSidebar() {
    initializeTabs();
    generateThemesList();
    observeActiveSection();
}

function initializeTabs() {
    const tabs = document.querySelectorAll('.sidebar-tab');
    const navs = document.querySelectorAll('.sidebar-nav');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetTab = tab.dataset.tab;
            
            tabs.forEach(t => t.classList.remove('active'));
            navs.forEach(n => n.classList.remove('active'));
            
            tab.classList.add('active');
            document.getElementById(`${targetTab}-nav`).classList.add('active');
        });
    });
}

function generateThemesList() {
    const contentElement = document.getElementById('lesson-content');
    const themesNav = document.getElementById('themes-nav');
    
    if (!contentElement || !themesNav) return;
    
    const headings = contentElement.querySelectorAll('h1, h2, h3');
    
    if (headings.length === 0) {
        themesNav.innerHTML = '<p class="sidebar-empty">Žiadne nadpisy</p>';
        return;
    }
    
    const themes = buildThemeHierarchy(headings);
    renderThemes(themes, themesNav);
    
    // Вызываем attachThemeListeners после рендеринга с небольшой задержкой
    setTimeout(() => {
        attachThemeListeners();
    }, 100);
}

function buildThemeHierarchy(headings) {
    const themes = [];
    let currentTheme = null;
    
    headings.forEach((heading, index) => {
        const id = `heading-${index}`;
        heading.id = id;
        
        const level = parseInt(heading.tagName.substring(1));
        const item = {
            id,
            text: heading.textContent,
            level,
            element: heading
        };
        
        if (level === 1 || level === 2) {
            currentTheme = {
                ...item,
                subthemes: []
            };
            themes.push(currentTheme);
        } else if (level === 3 && currentTheme) {
            currentTheme.subthemes.push(item);
        }
    });
    
    return themes;
}

function renderThemes(themes, container) {
    container.innerHTML = '';
    
    themes.forEach((theme, index) => {
        const themeItem = document.createElement('div');
        themeItem.className = 'theme-item';
        
        const themeHeader = document.createElement('button');
        themeHeader.className = 'theme-header';
        themeHeader.dataset.themeId = theme.id;
        themeHeader.innerHTML = `
            <span>${theme.text}</span>
            <svg class="theme-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        `;
        
        themeItem.appendChild(themeHeader);
        
        if (theme.subthemes.length > 0) {
            const sublist = document.createElement('div');
            sublist.className = 'theme-sublist';
            sublist.dataset.themeId = theme.id;
            
            theme.subthemes.forEach(subtheme => {
                const subthemeLink = document.createElement('a');
                subthemeLink.className = 'subtheme-item';
                subthemeLink.href = `#${subtheme.id}`;
                subthemeLink.dataset.subthemeId = subtheme.id;
                subthemeLink.innerHTML = `
                    <svg class="subtheme-icon" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span>${subtheme.text}</span>
                `;
                
                sublist.appendChild(subthemeLink);
            });
            
            themeItem.appendChild(sublist);
        }
        
        container.appendChild(themeItem);
    });
}

function attachThemeListeners() {
    const themeHeaders = document.querySelectorAll('.theme-header');
    const subthemeItems = document.querySelectorAll('.subtheme-item');
    
    console.log('Found theme headers:', themeHeaders.length);
    console.log('Found subtheme items:', subthemeItems.length);
    
    themeHeaders.forEach(header => {
        header.addEventListener('click', (e) => {
            e.preventDefault();
            const themeId = header.dataset.themeId;
            const sublist = document.querySelector(`.theme-sublist[data-theme-id="${themeId}"]`);
            
            console.log('Theme clicked:', themeId);
            console.log('Sublist found:', sublist);
            console.log('Is expanded:', header.classList.contains('expanded'));
            
            if (sublist) {
                const isExpanded = header.classList.contains('expanded');
                
                if (isExpanded) {
                    // Второй клик - скрыть подтемы и перейти к контенту
                    header.classList.remove('expanded');
                    sublist.classList.remove('expanded');
                    
                    const heading = document.getElementById(themeId);
                    if (heading) {
                        heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                } else {
                    // Первый клик - показать подтемы
                    header.classList.add('expanded');
                    sublist.classList.add('expanded');
                }
            } else {
                // Нет подтем - сразу перейти к контенту
                const heading = document.getElementById(themeId);
                if (heading) {
                    heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
                heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
                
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
