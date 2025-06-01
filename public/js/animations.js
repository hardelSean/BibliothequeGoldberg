document.addEventListener("DOMContentLoaded", function () {
    // Animation simple : la navbar glisse du haut vers sa position
    gsap.from("nav.navbar", {
        duration: 1,
        y: -50,
        opacity: 0,
        ease: "power3.out"
    });
});
