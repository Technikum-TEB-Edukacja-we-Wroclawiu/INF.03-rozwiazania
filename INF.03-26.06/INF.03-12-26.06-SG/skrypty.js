const suwak = document.getElementById('suwak');
const wzrost = document.getElementById('wzrost');
const wynik = document.getElementById('wynik');

suwak.addEventListener('input', () => {
    wzrost.value = suwak.value;
});

document.getElementById('sprawdz').addEventListener('click', () => {
    const typ = document.querySelector('input[name="typ"]:checked');
    const rozmiar = Math.round(Number(wzrost.value) * Number(typ.value) / 2.54);
    wynik.textContent = `Zalecany rozmiar ramy to: ${rozmiar} cali`;
});

const dzisiaj = new Date();
document.getElementById('data').textContent = [
    String(dzisiaj.getDate()).padStart(2, '0'),
    String(dzisiaj.getMonth() + 1).padStart(2, '0'),
    dzisiaj.getFullYear(),
].join('.');
