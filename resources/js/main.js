const navbar = document.querySelector(".navbar");
const header = document.querySelector(".header");

window.addEventListener("scroll", () => {
    // la navbar diventa scura appena finisce l'header, qualunque sia l'altezza dello schermo
    const limit = header ? header.offsetHeight - navbar.offsetHeight : 0;

    if (window.scrollY > limit) {
        navbar.classList.remove("bg-transparent");
        navbar.classList.add("bg-dark");
    } else {
        navbar.classList.remove("bg-dark");
        navbar.classList.add("bg-transparent");
    }
});
