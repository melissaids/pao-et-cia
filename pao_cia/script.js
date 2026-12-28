document.addEventListener('DOMContentLoaded', () => {
    // On récupère tous les boutons qui ont la classe "btn-nav"
    const boutons = document.querySelectorAll('.btn-nav');

    boutons.forEach(bouton => {
        bouton.addEventListener('click', () => {
            // On récupère l'adresse PHP stockée dans "data-url"
            const destination = bouton.getAttribute('data-url');
            
            if (destination) {
                window.location.href = destination;
            }
        });
    });
});

document.querySelectorAll('.btn-delete-js').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const nom = this.getAttribute('data-nom');
        
        if (confirm(`Voulez-vous vraiment supprimer "${nom}" ?`)) {
            console.log("Suppression du produit ID : " + id);
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const cards = document.querySelectorAll('.admin-card');

    // Fonction de filtrage
    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCat = categoryFilter.value;

        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            const cat = card.getAttribute('data-cat');

            const matchesSearch = name.includes(searchTerm);
            const matchesCat = (selectedCat === 'all' || cat === selectedCat);

            if (matchesSearch && matchesCat) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
    }

    // Écouteurs
    if(searchInput) searchInput.addEventListener('input', filterProducts);
    if(categoryFilter) categoryFilter.addEventListener('change', filterProducts);

    // Logique de suppression (Confirmation)
    const deleteButtons = document.querySelectorAll('.btn-delete-js');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nom = this.getAttribute('data-nom');
            if (confirm(`Voulez-vous vraiment supprimer le produit "${nom}" ?`)) {
                // Redirection vers un script de traitement de suppression ou admin_page avec paramètre
                window.location.href = `admin_page.php?delete_id=${id}`;
            }
        });
    });
});