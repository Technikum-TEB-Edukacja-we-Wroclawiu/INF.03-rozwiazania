const sekcjaUczestnik = document.getElementById('daneUczestnika');
const sekcjaRezerwacja = document.getElementById('daneRezerwacji');
const przyciskUczestnik = document.getElementById('przyciskUczestnik');
const przyciskRezerwacja = document.getElementById('przyciskRezerwacja');

function uczestnik() {
    sekcjaUczestnik.disabled = false;
    sekcjaRezerwacja.disabled = true;
    przyciskUczestnik.style.backgroundColor = 'DodgerBlue';
    przyciskRezerwacja.style.backgroundColor = 'SkyBlue';
}

function rezerwacja() {
    sekcjaUczestnik.disabled = true;
    sekcjaRezerwacja.disabled = false;
    przyciskUczestnik.style.backgroundColor = 'SkyBlue';
    przyciskRezerwacja.style.backgroundColor = 'DodgerBlue';
}

let indeksWycieczki = 1;
const miejsca = ['Barcelona', 'Rzym', 'Londyn'];
function zmienWycieczke(kierunek) {
    indeksWycieczki = (indeksWycieczki - 1 + kierunek + miejsca.length) % miejsca.length + 1;
    document.getElementById('zdjecie').src = `pliki4/${indeksWycieczki}.jpg`;
    document.getElementById('nazwaWycieczki').textContent = miejsca[indeksWycieczki - 1];
}
