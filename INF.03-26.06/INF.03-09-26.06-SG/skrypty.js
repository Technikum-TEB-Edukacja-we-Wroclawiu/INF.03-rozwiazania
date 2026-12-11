const listaZamowienia = document.getElementById('listaZamowienia');

document.querySelectorAll('.danie').forEach((danie) => {
    danie.addEventListener('click', () => {
        const pozycja = document.createElement('li');
        pozycja.textContent = danie.querySelector('p').textContent;
        listaZamowienia.appendChild(pozycja);
    });
});

document.getElementById('wyczysc').addEventListener('click', () => {
    listaZamowienia.replaceChildren();
});

document.getElementById('zatwierdz').addEventListener('click', () => {
    alert('Zamówienie zostało przekazane do realizacji');
    listaZamowienia.replaceChildren();
});
