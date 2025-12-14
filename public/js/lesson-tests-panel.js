/**
 * Tests Panel Module
 * Управление панелью тестов
 */

const TEST_DATA = {
    sk: {
        questions: [
            {
                id: 1,
                title: "Aká je jednotka elektrického prúdu v sústave SI?",
                options: [
                    { id: "a", text: "Volt (V)" },
                    { id: "b", text: "Ampér (A)" },
                    { id: "c", text: "Ohm (Ω)" }
                ],
                correctAnswer: "b"
            },
            {
                id: 2,
                title: "Čo meria voltmeter?",
                options: [
                    { id: "a", text: "Elektrický prúd" },
                    { id: "b", text: "Elektrické napätie" },
                    { id: "c", text: "Elektrický odpor" }
                ],
                correctAnswer: "b"
            },
            {
                id: 3,
                title: "Aký je vzorec Ohmovho zákona?",
                options: [
                    { id: "a", text: "U = R × I" },
                    { id: "b", text: "U = I / R" },
                    { id: "c", text: "U = R + I" }
                ],
                correctAnswer: "a"
            },
            {
                id: 4,
                title: "Čo je to elektrický obvod?",
                options: [
                    { id: "a", text: "Uzavretá dráha pre tok elektrónov" },
                    { id: "b", text: "Otvorená dráha pre tok elektrónov" },
                    { id: "c", text: "Zariadenie na meranie prúdu" }
                ],
                correctAnswer: "a"
            },
            {
                id: 5,
                title: "Aká je jednotka elektrického odporu?",
                options: [
                    { id: "a", text: "Volt (V)" },
                    { id: "b", text: "Ampér (A)" },
                    { id: "c", text: "Ohm (Ω)" }
                ],
                correctAnswer: "c"
            }
        ],
        ui: {
            questionOf: "Otázka {current} z {total}",
            progress: "Pokrok",
            back: "Späť",
            next: "Ďalej",
            testCompleted: "Test dokončený!",
            restartTest: "Opakovať test",
            backToTopic: "Späť k téme",
            excellentResult: "Výborne! Môžete pokračovať na ďalšiu tému.",
            goodResult: "Dobrá práca! Skúste ešte raz pre lepší výsledok.",
            tryAgain: "Skúste to znova. Odporúčame si najprv prejsť tému."
        }
    },
    en: {
        questions: [
            {
                id: 1,
                title: "What is the unit of electric current in SI system?",
                options: [
                    { id: "a", text: "Volt (V)" },
                    { id: "b", text: "Ampere (A)" },
                    { id: "c", text: "Ohm (Ω)" }
                ],
                correctAnswer: "b"
            },
            {
                id: 2,
                title: "What does a voltmeter measure?",
                options: [
                    { id: "a", text: "Electric current" },
                    { id: "b", text: "Electric voltage" },
                    { id: "c", text: "Electric resistance" }
                ],
                correctAnswer: "b"
            },
            {
                id: 3,
                title: "What is the formula for Ohm's law?",
                options: [
                    { id: "a", text: "U = R × I" },
                    { id: "b", text: "U = I / R" },
                    { id: "c", text: "U = R + I" }
                ],
                correctAnswer: "a"
            },
            {
                id: 4,
                title: "What is an electric circuit?",
                options: [
                    { id: "a", text: "Closed path for electron flow" },
                    { id: "b", text: "Open path for electron flow" },
                    { id: "c", text: "Device for measuring current" }
                ],
                correctAnswer: "a"
            },
            {
                id: 5,
                title: "What is the unit of electric resistance?",
                options: [
                    { id: "a", text: "Volt (V)" },
                    { id: "b", text: "Ampere (A)" },
                    { id: "c", text: "Ohm (Ω)" }
                ],
                correctAnswer: "c"
            }
        ],
        ui: {
            questionOf: "Question {current} of {total}",
            progress: "Progress",
            back: "Back",
            next: "Next",
            testCompleted: "Test Completed!",
            restartTest: "Restart Test",
            backToTopic: "Back to Topic",
            excellentResult: "Excellent! You can proceed to the next topic.",
            goodResult: "Good job! Try again for a better score.",
            tryAgain: "Try again. We recommend reviewing the topic first."
        }
    }
};

let currentLanguage = 'sk';
let currentQuestionIndex = 0;
let userAnswers = [];

function t(key) {
    const lang = TEST_DATA[currentLanguage];
    if (!lang) return key;
    
    const keys = key.split('.');
    let value = lang;
    for (const k of keys) {
        value = value[k];
        if (!value) return key;
    }
    return value;
}

export function initializeTestsPanel() {
    const testsTab = document.querySelector('[data-tab="tests"]');
    const lessonContent = document.getElementById('lesson-content');
    const testContent = document.getElementById('test-content');
    const backButton = document.getElementById('back-to-lesson');
    const startButtons = document.querySelectorAll('.btn-start-test-main');
    const backToTopicButtons = document.querySelectorAll('.btn-back-to-topic, .btn-test-back-to-topic');
    
    if (!lessonContent || !testContent || !testsTab) return;
    
    testsTab.addEventListener('click', () => {
        lessonContent.style.display = 'none';
        testContent.style.display = 'flex';
        showStartPanel();
    });
    
    if (backButton) {
        backButton.addEventListener('click', () => {
            testContent.style.display = 'none';
            lessonContent.style.display = 'block';
        });
    }
    
    backToTopicButtons.forEach(button => {
        button.addEventListener('click', () => {
            const sidebar = document.getElementById('lesson-sidebar');
            const testContent = document.getElementById('test-content');
            const lessonContent = document.getElementById('lesson-content');
            const themesTab = document.querySelector('.sidebar-tab[data-tab="themes"]');
            
            if (testContent) {
                testContent.style.display = 'none';
                testContent.classList.remove('fullscreen');
            }
            if (lessonContent) lessonContent.style.display = 'block';
            if (sidebar) sidebar.classList.remove('hidden');
            if (themesTab) themesTab.click();
            
            showStartPanel();
        });
    });
    
    startButtons.forEach(button => {
        button.addEventListener('click', () => {
            startTest();
        });
    });
    
    const btnTestBack = document.getElementById('btn-test-back');
    const btnTestNext = document.getElementById('btn-test-next');
    const btnTestRestart = document.getElementById('btn-test-restart');
    const btnExitTest = document.getElementById('btn-exit-test');
    
    if (btnExitTest) {
        btnExitTest.addEventListener('click', () => {
            const sidebar = document.getElementById('lesson-sidebar');
            const testContent = document.getElementById('test-content');
            const lessonContent = document.getElementById('lesson-content');
            const themesTab = document.querySelector('.sidebar-tab[data-tab="themes"]');
            
            if (testContent) {
                testContent.style.display = 'none';
                testContent.classList.remove('fullscreen');
            }
            if (lessonContent) lessonContent.style.display = 'block';
            if (sidebar) sidebar.classList.remove('hidden');
            if (themesTab) themesTab.click();
            
            showStartPanel();
        });
    }
    
    if (btnTestBack) {
        btnTestBack.addEventListener('click', () => {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                renderQuestion();
            }
        });
    }
    
    if (btnTestNext) {
        btnTestNext.addEventListener('click', () => {
            const questions = TEST_DATA[currentLanguage].questions;
            if (currentQuestionIndex < questions.length - 1) {
                currentQuestionIndex++;
                renderQuestion();
            } else {
                showResults();
            }
        });
    }
    
    if (btnTestRestart) {
        btnTestRestart.addEventListener('click', () => {
            startTest();
        });
    }
}

function showStartPanel() {
    const startPanel = document.querySelector('.test-start-panel');
    const questionPanel = document.querySelector('.test-question-panel');
    const resultsPanel = document.querySelector('.test-results-panel');
    
    if (startPanel) startPanel.style.display = 'block';
    if (questionPanel) questionPanel.style.display = 'none';
    if (resultsPanel) resultsPanel.style.display = 'none';
}

function startTest() {
    currentQuestionIndex = 0;
    userAnswers = [];
    
    const startPanel = document.querySelector('.test-start-panel');
    const questionPanel = document.querySelector('.test-question-panel');
    const resultsPanel = document.querySelector('.test-results-panel');
    
    if (startPanel) startPanel.style.display = 'none';
    if (questionPanel) questionPanel.style.display = 'block';
    if (resultsPanel) resultsPanel.style.display = 'none';
    
    renderQuestion();
}

function renderQuestion() {
    const questions = TEST_DATA[currentLanguage].questions;
    const question = questions[currentQuestionIndex];
    
    const questionNumber = document.getElementById('question-number');
    const questionTitle = document.getElementById('question-title');
    const questionOptions = document.getElementById('question-options');
    const progressLabel = document.getElementById('progress-label');
    const progressCount = document.getElementById('progress-count');
    const progressBarFill = document.getElementById('progress-bar-fill');
    const btnTestBack = document.getElementById('btn-test-back');
    const btnTestNext = document.getElementById('btn-test-next');
    const btnTestBackText = document.querySelector('.btn-test-back-text');
    const btnTestNextText = document.querySelector('.btn-test-next-text');
    
    if (questionNumber) {
        questionNumber.textContent = t('ui.questionOf')
            .replace('{current}', currentQuestionIndex + 1)
            .replace('{total}', questions.length);
    }
    
    if (questionTitle) {
        questionTitle.textContent = question.title;
    }
    
    if (questionOptions) {
        questionOptions.innerHTML = '';
        question.options.forEach(option => {
            const optionEl = document.createElement('div');
            optionEl.className = 'test-option';
            optionEl.dataset.optionId = option.id;
            
            if (userAnswers[currentQuestionIndex] === option.id) {
                optionEl.classList.add('selected');
            }
            
            optionEl.innerHTML = `
                <div class="test-option-radio"></div>
                <span>${option.text}</span>
            `;
            
            optionEl.addEventListener('click', () => {
                document.querySelectorAll('.test-option').forEach(el => {
                    el.classList.remove('selected');
                });
                optionEl.classList.add('selected');
                userAnswers[currentQuestionIndex] = option.id;
                
                if (btnTestNext) {
                    btnTestNext.disabled = false;
                }
            });
            
            questionOptions.appendChild(optionEl);
        });
    }
    
    if (progressLabel) {
        progressLabel.textContent = t('ui.progress');
    }
    
    if (progressCount) {
        progressCount.textContent = `${currentQuestionIndex + 1}/${questions.length}`;
    }
    
    if (progressBarFill) {
        const progress = ((currentQuestionIndex + 1) / questions.length) * 100;
        progressBarFill.style.width = `${progress}%`;
    }
    
    if (btnTestBack) {
        btnTestBack.disabled = currentQuestionIndex === 0;
    }
    
    if (btnTestNext) {
        btnTestNext.disabled = !userAnswers[currentQuestionIndex];
    }
    
    if (btnTestBackText) {
        btnTestBackText.textContent = t('ui.back');
    }
    
    if (btnTestNextText) {
        btnTestNextText.textContent = t('ui.next');
    }
}

function showResults() {
    const questions = TEST_DATA[currentLanguage].questions;
    let correctCount = 0;
    
    questions.forEach((question, index) => {
        if (userAnswers[index] === question.correctAnswer) {
            correctCount++;
        }
    });
    
    const startPanel = document.querySelector('.test-start-panel');
    const questionPanel = document.querySelector('.test-question-panel');
    const resultsPanel = document.querySelector('.test-results-panel');
    
    if (startPanel) startPanel.style.display = 'none';
    if (questionPanel) questionPanel.style.display = 'none';
    if (resultsPanel) resultsPanel.style.display = 'block';
    
    const testScore = document.getElementById('test-score');
    const resultsMessage = document.getElementById('results-message');
    const testResultsTitle = document.querySelector('.test-results-title');
    const btnTestRestart = document.getElementById('btn-test-restart');
    const btnTestBackToTopic = document.getElementById('btn-test-back-to-topic');
    
    if (testResultsTitle) {
        testResultsTitle.textContent = t('ui.testCompleted');
    }
    
    if (testScore) {
        testScore.textContent = `${correctCount}/${questions.length}`;
    }
    
    if (resultsMessage) {
        const percentage = (correctCount / questions.length) * 100;
        if (percentage >= 80) {
            resultsMessage.textContent = t('ui.excellentResult');
        } else if (percentage >= 60) {
            resultsMessage.textContent = t('ui.goodResult');
        } else {
            resultsMessage.textContent = t('ui.tryAgain');
        }
    }
    
    if (btnTestRestart) {
        const textSpan = btnTestRestart.querySelector('span');
        if (textSpan) {
            textSpan.textContent = t('ui.restartTest');
        }
    }
    
    if (btnTestBackToTopic) {
        const textSpan = btnTestBackToTopic.querySelector('span');
        if (textSpan) {
            textSpan.textContent = t('ui.backToTopic');
        }
    }
}

export function setTestLanguage(lang) {
    if (TEST_DATA[lang]) {
        currentLanguage = lang;
    }
}

