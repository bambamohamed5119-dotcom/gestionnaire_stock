document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("modalProduit");
    const boutonOuvrir = document.getElementById("ouvrirModal");
    const boutonFermer = document.getElementById("fermerModal");
    const boutonAnnuler = document.getElementById("annulerModal");
    const champReference = document.getElementById("reference");

    // Vérifier que les éléments existent sur la page
    if (!modal || !boutonOuvrir || !boutonFermer ||
        !boutonAnnuler || !champReference) {
        return;
    }

    // Ouvrir la fenêtre
    boutonOuvrir.addEventListener("click", function () {
        modal.classList.add("active");
        modal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        champReference.focus();
    });

    // Fermer la fenêtre
    function fermerFenetre() {
        modal.classList.remove("active");
        modal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
        boutonOuvrir.focus();
    }

    boutonFermer.addEventListener("click", fermerFenetre);
    boutonAnnuler.addEventListener("click", fermerFenetre);

    // Fermer en cliquant sur le fond sombre
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            fermerFenetre();
        }
    });

    // Fermer avec la touche Échap
    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            modal.classList.contains("active")
        ) {
            fermerFenetre();
        }
    });
});


        document.addEventListener("DOMContentLoaded", function () {
            if (typeof gsap === "undefined") {
                return;
            }

            // Animation du logo
            gsap.from(".logo", {
                opacity: 0,
                x: -30,
                duration: 0.8,
                ease: "power3.out"
            });

            // Animation du menu
            gsap.from(".menu a", {
                opacity: 0,
                y: -15,
                duration: 0.6,
                stagger: 0.1,
                ease: "power2.out"
            });

            // Animation de l'accueil
            gsap.from(".accueil h1, .accueil > p", {
                opacity: 0,
                y: 20,
                duration: 0.7,
                stagger: 0.15,
                delay: 0.2,
                ease: "power2.out"
            });

            // Animation des statistiques
            gsap.from(".stat-card", {
                opacity: 0,
                y: 25,
                duration: 0.6,
                stagger: 0.12,
                delay: 0.3,
                ease: "power2.out"
            });

            // Animation des produits au défilement
            if (typeof ScrollTrigger !== "undefined") {
                gsap.registerPlugin(ScrollTrigger);

                if (document.querySelector(".produit")) {
                    gsap.from(".produit", {
                        scrollTrigger: {
                            trigger: ".produits",
                            start: "top 85%"
                        },
                        opacity: 0,
                        y: 30,
                        duration: 0.6,
                        stagger: 0.1,
                        ease: "power2.out"
                    });
                }
            }
        });
    