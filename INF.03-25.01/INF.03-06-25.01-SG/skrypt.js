document.getElementById("przelicz").addEventListener("click", () => {
    const input = document.getElementById("liczba");
    const wynik = document.getElementById("wynik");
    const tekst = input.value.trim();

    if (!/^\d+$/.test(tekst)) {
        wynik.textContent = "Wpisz nieujemną liczbę całkowitą.";
        return;
    }

    const liczba = BigInt(tekst);
    const binarnie = liczba.toString(2).replace(/\B(?=(\d{4})+(?!\d))/g, " ");
    wynik.innerHTML = `${binarnie} <sub>(2)</sub>`;
});
