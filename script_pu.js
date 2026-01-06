/**
 * ED_TECHNOLOGY - Script Public (Optimisé & Corrigé)
 */

// 1. Scroll fluide vers les annonces
function scrollToAnnouncements() {
    const target = document.getElementById('annonces');
    if (target) {
        window.scrollTo({
            top: target.offsetTop - 80, // -80 pour ne pas être caché par la navbar
            behavior: 'smooth'
        });
    } else {
        console.error("L'élément avec l'ID 'annonces' est introuvable.");
    }
}

// 2. Gestion de la Modale (Pop-up)
function openAnnonce(titre, texte, img) {
    const modal = document.getElementById('annonce-modal');
    const body = document.getElementById('modal-body');
    
    if (modal && body) {
        body.innerHTML = `
            <div style="text-align:center;">
                <img src="${img}" style="width:100%; border-radius:10px; margin-bottom:15px; border: 1px solid #e74c3c;">
                <h2 style="color: #e74c3c; margin-bottom: 10px;">${titre}</h2>
                <p style="color: #ccc; line-height: 1.6; margin-bottom:20px;">${texte}</p>
                <button class="btn-main" onclick="closeModal()">Fermer</button>
            </div>
        `;
        modal.style.display = "block";
        document.body.style.overflow = "hidden";
    }
}

function closeModal() {
    const modal = document.getElementById('annonce-modal');
    if (modal) {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }
}

// 3. Gestion du Diaporama (Automatique)
function startSlideshow(containerId, speed = 5000) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const slides = container.querySelectorAll('.slide');
    if (slides.length <= 1) return;

    let current = 0;
    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, speed);
}

// 4. Initialisation au chargement
document.addEventListener('DOMContentLoaded', () => {
    // Lancer les diaporamas (Vitesse : 5 secondes)
    startSlideshow('slideshow1', 5000);
    startSlideshow('slideshow2', 5000);

    // Fermeture modale (Bouton X)
    const closeX = document.querySelector('.close-modal');
    if (closeX) closeX.onclick = closeModal;

    // Fermeture clic extérieur
    window.onclick = (event) => {
        const modal = document.getElementById('annonce-modal');
        if (event.target == modal) closeModal();
    };
});