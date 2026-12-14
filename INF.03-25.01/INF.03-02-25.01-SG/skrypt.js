document.getElementById("koszty-form").addEventListener("submit", (event) => {
    event.preventDefault();

    const szerokosc = Number(document.getElementById("szerokosc").value);
    const dlugosc = Number(document.getElementById("dlugosc").value);
    const typPanelu = document.querySelector('input[name="typ"]:checked');
    const wynik = document.getElementById("wynik");

    if (!Number.isFinite(szerokosc) || szerokosc <= 0 ||
        !Number.isFinite(dlugosc) || dlugosc <= 0 || !typPanelu) {
        wynik.textContent = "Wprowadź poprawne dane.";
        return;
    }

    const powierzchnia = szerokosc * dlugosc;
    const koszt = powierzchnia * Number(typPanelu.value);
    const format = (wartosc) => wartosc.toLocaleString("pl-PL", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    wynik.textContent = `Pole powierzchni pomieszczenia: ${format(powierzchnia)} m², ` +
        `koszt montażu ${format(koszt)} zł`;
});
