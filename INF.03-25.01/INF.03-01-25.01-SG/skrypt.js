const cenyKursow = {
    react: 5000,
    javascript: 3000
};

document.getElementById("raty-form").addEventListener("submit", (event) => {
    event.preventDefault();

    const liczbaRat = Number(document.getElementById("liczba-rat").value);
    const react = document.getElementById("react").checked;
    const javascript = document.getElementById("javascript").checked;
    const wynik = document.getElementById("wynik");

    if (!Number.isInteger(liczbaRat) || liczbaRat <= 0 || (!react && !javascript)) {
        wynik.textContent = "Wybierz co najmniej jeden kurs i podaj dodatnią liczbę rat.";
        return;
    }

    const kwota = (react ? cenyKursow.react : 0) + (javascript ? cenyKursow.javascript : 0);
    const rata = kwota / liczbaRat;
    const miasto = document.getElementById("miasto").value;
    const format = (wartosc) => wartosc.toLocaleString("pl-PL", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    wynik.textContent = `Kurs odbędzie się w ${miasto}. Koszt całkowity: ${format(kwota)} zł. ` +
        `Płacisz ${liczbaRat} rat po ${format(rata)} zł`;
});
