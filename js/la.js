        const languageSelect = document.getElementById('languageSelect');
        const langElements = document.querySelectorAll('.lang');

        languageSelect.addEventListener('change', () => {
            const selectedLang = languageSelect.value;
            langElements.forEach(elem => {
                elem.style.display = elem.lang === selectedLang ? 'initial' : 'none';
            });
        });
    