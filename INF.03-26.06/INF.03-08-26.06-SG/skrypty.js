function licznik() {
    const liczba = Number(localStorage.getItem('liczbaWejsc') || 0) + 1;
    localStorage.setItem('liczbaWejsc', String(liczba));
    document.getElementById('licznik').textContent = `Liczba wejść na stronę: ${liczba}`;
}

licznik();

const opisy = document.getElementById('opisy');
if (opisy) {
    fetch('data/teksty_marketingowe.txt')
        .then((response) => {
            if (!response.ok) throw new Error('Nie można odczytać tekstów marketingowych.');
            return response.text();
        })
        .then((text) => {
            text.trim().split(/\n\s*\n/).forEach((fragment) => {
                const paragraph = document.createElement('p');
                fragment.split(/(\*[^*]+\*|_[^_]+_)/g).forEach((part) => {
                    if (part.startsWith('*') && part.endsWith('*')) {
                        const strong = document.createElement('strong');
                        strong.textContent = part.slice(1, -1);
                        paragraph.appendChild(strong);
                    } else if (part.startsWith('_') && part.endsWith('_')) {
                        const emphasis = document.createElement('em');
                        emphasis.textContent = part.slice(1, -1);
                        paragraph.appendChild(emphasis);
                    } else {
                        paragraph.appendChild(document.createTextNode(part));
                    }
                });
                opisy.appendChild(paragraph);
            });
        })
        .catch((error) => {
            opisy.textContent = error.message;
        });
}
