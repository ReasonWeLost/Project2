document.addEventListener('DOMContentLoaded', async () => {
    const englishInput = document.getElementById('english-input');
    const darijaOutput = document.getElementById('darija-output');
    const translateBtn = document.getElementById('translate-btn');

    // 1. Grab the highlighted text we saved in Chrome's memory
    const storageData = await chrome.storage.session.get('selectedText');
    if (storageData.selectedText) {
        englishInput.value = storageData.selectedText;
        // Clear it so it doesn't get stuck there forever
        chrome.storage.session.remove('selectedText');
    }

    // 2. Handle the translation button click
    translateBtn.addEventListener('click', async () => {
        const textToTranslate = englishInput.value.trim()
            .replace(/[\n\r]+/g, ' ')
            .replace(/"/g, "'");
        if (!textToTranslate) return;

        darijaOutput.value = "Translating... please wait! :]";

        try {
            // The btoa() function automatically creates the Base64 "admin:admin123" string!
            const response = await fetch('http://localhost:8080/api/translator/translate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'text/plain',
                    'Authorization': 'Basic ' + btoa('admin:admin123')
                },
                body: textToTranslate
            });

            if (response.ok) {
                const darijaText = await response.text();
                darijaOutput.value = darijaText;
            } else {
                darijaOutput.value = "Error: request blocked! (Check credentials)";
            }
        } catch (error) {
            darijaOutput.value = "Error: Backend unreachable. Please check if Grizzly is still running? ";
        }
    });
});