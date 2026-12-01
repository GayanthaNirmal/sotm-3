/* Local file: Pagetheme.js
   Separated from user-provided source. */

function updateTheme(container) {
    const body = document.body;
    const mainWrapper = container.querySelector('.main-wrapper');

    // Remove previous theme classes & reset variables
    body.classList.remove('light-theme', 'color-theme', 'warm', 'cold');
    body.style.removeProperty('--BgColor');
    body.style.removeProperty('--BgHue');

    if (mainWrapper) {
        mainWrapper.classList.remove('light-theme', 'color-theme', 'warm', 'cold');
        mainWrapper.style.removeProperty('background-color');
    }

    // Find the .case-theme div inside the new container
    const caseTheme = container.querySelector('.case-theme');
    if (caseTheme) {
        // Light mode detection
        const lightMode = caseTheme.querySelector('.light-mode:not(.w-condition-invisible)');
        if (lightMode) {
            body.classList.add('light-theme');
            if (mainWrapper) mainWrapper.classList.add('light-theme');
        }

        // Background color handling
        const caseBgColor = caseTheme.querySelector('.case-bg-color');
        if (caseBgColor) {
            const bgColor = caseBgColor.getAttribute('case-bg');
            if (bgColor) {
                body.style.setProperty('--BgColor', bgColor);
                body.classList.add('color-theme');
                if (mainWrapper) {
                    mainWrapper.style.setProperty('background-color', 'var(--BgColor)', 'important');
                }
            }
        }

        // **Color Type Handling (Sets --BgHue)**
        const colorTypeElement = caseTheme.querySelector('.color-type');
        if (colorTypeElement) {
            const colorType = colorTypeElement.getAttribute('color-type');
            if (colorType) {
                const hue = getHueFromColorType(colorType);
                if (hue !== null) {
                    body.style.setProperty('--BgHue', hue);
                }
            }
        }

        // **Warm/Cold Theme Tone Handling (Fix)**
        const themeTone = caseTheme.querySelector('.theme-tone');
        if (themeTone) {
            const toneValue = themeTone.getAttribute('tone');
            if (toneValue === 'Warm') {
                body.classList.add('warm');
                if (mainWrapper) mainWrapper.classList.add('warm');
            } else if (toneValue === 'Cold') {
                body.classList.add('cold');
                if (mainWrapper) mainWrapper.classList.add('cold');
            }
        }
    }
}

// **Function to Map Color Types to Hue**
function getHueFromColorType(color) {
    const colorMap = {
        "Red": 0,
        "Orange": 30,
        "Yellow": 50,
        "Green": 120,
        "Blue": 220,
        "Purple": 280,
        "Turquoise": 180
    };
    return colorMap[color] ?? null;
}
