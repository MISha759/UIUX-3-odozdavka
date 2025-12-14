/**
 * Tests Panel Module
 * Управление панелью тестов
 */

export function initializeTestsPanel() {
    const testsTab = document.querySelector('[data-tab="tests"]');
    const lessonContent = document.getElementById('lesson-content');
    const testContent = document.getElementById('test-content');
    const backButton = document.getElementById('back-to-lesson');
    const startButtons = document.querySelectorAll('.btn-start-test-card');
    
    if (!lessonContent || !testContent || !testsTab) return;
    
    testsTab.addEventListener('click', () => {
        lessonContent.style.display = 'none';
        testContent.style.display = 'block';
    });
    
    if (backButton) {
        backButton.addEventListener('click', () => {
            testContent.style.display = 'none';
            lessonContent.style.display = 'block';
        });
    }
    
    startButtons.forEach(button => {
        button.addEventListener('click', () => {
            const testId = button.dataset.testId;
            startTest(testId);
        });
    });
}

function startTest(testId) {
    console.log('Starting test:', testId);
    // Здесь будет логика запуска теста
}
