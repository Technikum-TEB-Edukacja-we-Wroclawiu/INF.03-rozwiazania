let nazwyDrzew = [];
const informacje = document.getElementById('informacje');
let atlasReady = Promise.resolve();

async function pokazDrzewo(nazwa) {
    await atlasReady;
    const indeks = nazwyDrzew.indexOf(nazwa);
    if (indeks < 0) return;
    informacje.replaceChildren();
    const naglowek = document.createElement('h2');
    naglowek.textContent = nazwa;
    const opis = document.createElement('p');
    opis.className = 'opis';
    opis.textContent = opisyDrzew[indeks];
    informacje.append(naglowek, opis);
}

let opisyDrzew = [];
atlasReady = fetch('pliki21/do_strony.txt')
    .then((response) => {
        if (!response.ok) throw new Error('Nie można odczytać danych atlasu.');
        return response.text();
    })
    .then((text) => {
        const paragraf = text.match(/Tekst paragrafu z bloku głównego:\s*([\s\S]*?)\s*Kod w języku JavaScript:/);
        if (!paragraf) throw new Error('Nieprawidłowy format danych atlasu.');
        const tresc = paragraf[1].trim();
        const fragmenty = tresc.split('Atlasie drzew');
        const wstep = document.getElementById('wstep');
        wstep.append(document.createTextNode(fragmenty[0]));
        if (fragmenty.length > 1) {
            const wyroznienie = document.createElement('strong');
            wyroznienie.textContent = 'Atlasie drzew';
            wstep.append(wyroznienie, document.createTextNode(fragmenty.slice(1).join('Atlasie drzew')));
        }

        const sekcjaTablic = text.split('Kod w języku JavaScript:')[1] || '';
        const tablice = sekcjaTablic.match(/\[[\s\S]*?\]/g);
        if (!tablice || tablice.length < 2) throw new Error('Brak tablic drzew w pliku źródłowym.');
        const nazwy = JSON.parse(tablice[0]);
        opisyDrzew = JSON.parse(tablice[1]);
        if (nazwy.length !== opisyDrzew.length) throw new Error('Niezgodna liczba nazw i opisów drzew.');
        nazwyDrzew = nazwy;
    })
    .catch((error) => {
        document.getElementById('wstep').textContent = error.message;
    });

document.getElementById('przyciskSzukaj').addEventListener('click', async () => {
    await atlasReady;
    if (!nazwyDrzew.length) return;
    const nazwa = document.getElementById('szukaj').value.trim().toLocaleLowerCase('pl');
    const dopasowanie = nazwyDrzew.find((element) => element.toLocaleLowerCase('pl') === nazwa);
    if (dopasowanie) {
        pokazDrzewo(dopasowanie);
    } else {
        informacje.replaceChildren();
        informacje.textContent = 'Drzewa, o którym chcesz znaleźć informacje, nie ma w naszym Atlasie drzew.';
    }
});
