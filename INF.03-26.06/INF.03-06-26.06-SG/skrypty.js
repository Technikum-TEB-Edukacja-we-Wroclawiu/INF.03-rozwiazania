const listaRecept = document.getElementById('listaRecept');

fetch('pliki7/dane.json')
    .then((response) => {
        if (!response.ok) throw new Error('Nie można odczytać danych recept.');
        return response.text();
    })
    .then((text) => {
        const json = text.replace(/^\s*var\s+pacjenci\s*=\s*/, '').replace(/;\s*$/, '');
        return JSON.parse(json);
    })
    .then((pacjent) => {
        pacjent.recepty.forEach((recepta) => {
            const blok = document.createElement('article');
            blok.className = 'recepty';
            const data = document.createElement('p');
            data.textContent = `Data wystawienia: ${recepta.data}`;
            const leki = document.createElement('ol');
            ['lek1', 'lek2', 'lek3'].map((pole) => recepta[pole]).filter(Boolean).forEach((nazwa) => {
                const lek = document.createElement('li');
                lek.textContent = nazwa;
                leki.appendChild(lek);
            });
            const kod = document.createElement('h4');
            kod.textContent = `Kod: ${recepta.kod}`;
            blok.append(data, leki, kod);
            listaRecept.appendChild(blok);
        });
    })
    .catch((error) => {
        listaRecept.textContent = error.message;
    });
