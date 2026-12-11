function zmienObraz(miniatura) {
    document.getElementById('glownyObraz').src = miniatura.src;
}

function otworzOkno() {
    const obraz = document.getElementById('glownyObraz');
    document.getElementById('obrazOkno').src = obraz.src;
    document.getElementById('okno').style.display = 'block';
}

function zamknijOkno() {
    document.getElementById('okno').style.display = 'none';
}

fetch('pliki3/opisFotel.txt')
    .then((response) => {
        if (!response.ok) throw new Error('Nie można odczytać opisu fotela.');
        return response.text();
    })
    .then((text) => {
        const container = document.getElementById('opis');
        text.split(/\r?\n/).map((part) => part.trim()).filter(Boolean).forEach((part) => {
            const paragraph = document.createElement('p');
            paragraph.textContent = part;
            container.appendChild(paragraph);
        });
    })
    .catch((error) => {
        document.getElementById('opis').textContent = error.message;
    });
