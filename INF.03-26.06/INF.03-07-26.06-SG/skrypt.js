let kolejGracza = 'kolko';
const graKolko = document.getElementById('graKolko');
const graKrzyzyk = document.getElementById('graKrzyzyk');

document.querySelectorAll('td').forEach((komorka) => {
    komorka.addEventListener('click', () => {
        const obraz = komorka.querySelector('img');
        if (!obraz.src.endsWith('/nic.png')) return;
        obraz.src = kolejGracza === 'kolko' ? 'pliki8/o.png' : 'pliki8/x.png';
        obraz.alt = kolejGracza === 'kolko' ? 'kółko' : 'krzyżyk';
        komorka.style.backgroundColor = 'SeaGreen';
        kolejGracza = kolejGracza === 'kolko' ? 'krzyzyk' : 'kolko';
        graKolko.style.visibility = kolejGracza === 'kolko' ? 'visible' : 'hidden';
        graKrzyzyk.style.visibility = kolejGracza === 'krzyzyk' ? 'visible' : 'hidden';
    });
});
