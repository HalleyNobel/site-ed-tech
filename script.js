// Navigation entre les sections
function showSection(sectionId) {
    document.querySelectorAll('.admin-section').forEach(section => {
        section.style.display = 'none';
    });
    document.getElementById(sectionId).style.display = 'block';
    
    // Mettre à jour le titre
    const titles = {
        'stats': 'Tableau de Bord',
        'media': 'Gestion Médias',
        'services': 'Nos Services',
        'team': 'L\'Équipe',
        'leads': 'Messages Reçus',
        'profile': 'Mon Profil & Paramètres'
    };
    document.getElementById('section-title').innerText = titles[sectionId];
}


// Fonction pour basculer entre les sections
function showSection(id) {
    document.querySelectorAll('.admin-section').forEach(s => s.style.display = 'none');
    document.getElementById(id).style.display = 'block';
}

// 1. Graphique d'Interactions (Barres)
const ctxInter = document.getElementById('interactionChart').getContext('2d');
new Chart(ctxInter, {
    type: 'bar',
    data: {
        labels: ['Vues Vidéos', 'Clics WhatsApp', 'Formulaires', 'Téléchargements'],
        datasets: [{
            label: 'Interactions',
            data: [1200, 450, 150, 80],
            backgroundColor: '#D90429'
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

// 2. Graphique Utilisateurs (Ligne - Jour/Mois)
const ctxUser = document.getElementById('userChart').getContext('2d');
new Chart(ctxUser, {
    type: 'line',
    data: {
        labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
        datasets: [{
            label: 'Utilisateurs par Mois',
            data: [500, 800, 650, 1100],
            borderColor: '#fff',
            tension: 0.3
        }]
    }
});