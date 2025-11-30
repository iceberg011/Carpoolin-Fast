document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('trajetForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Réinitialiser les erreurs
        clearErrors();
        
        // Valider tous les champs
        const isValid = validateForm();
        
        if (isValid) {
            // Si tout est valide, soumettre le formulaire
            form.submit();
        }
    });
    
    function validateForm() {
        let isValid = true;
        
        // Validation lieu de départ
        const lieuDepart = document.getElementById('lieu_depart');
        if (!lieuDepart.value.trim()) {
            showError('lieu_depart_error', 'Le lieu de départ est obligatoire');
            lieuDepart.classList.add('input-error');
            isValid = false;
        }
        
        // Validation lieu d'arrivée
        const lieuArrivee = document.getElementById('lieu_arrivee');
        if (!lieuArrivee.value.trim()) {
            showError('lieu_arrivee_error', 'Le lieu d\'arrivée est obligatoire');
            lieuArrivee.classList.add('input-error');
            isValid = false;
        }
        
        // Validation date de départ
        const dateDepart = document.getElementById('date_heure_depart');
        if (!dateDepart.value) {
            showError('date_heure_depart_error', 'La date de départ est obligatoire');
            dateDepart.classList.add('input-error');
            isValid = false;
        }
        
        // Validation date d'arrivée
        const dateArrivee = document.getElementById('date_heure_arrivee_prevue');
        if (!dateArrivee.value) {
            showError('date_heure_arrivee_prevue_error', 'La date d\'arrivée est obligatoire');
            dateArrivee.classList.add('input-error');
            isValid = false;
        } else if (dateDepart.value && new Date(dateArrivee.value) <= new Date(dateDepart.value)) {
            showError('date_heure_arrivee_prevue_error', 'La date d\'arrivée doit être après la date de départ');
            dateArrivee.classList.add('input-error');
            isValid = false;
        }
        
        // Validation nombre de places
        const nbPlaces = document.getElementById('nb_places_disponibles');
        if (!nbPlaces.value) {
            showError('nb_places_disponibles_error', 'Le nombre de places est obligatoire');
            nbPlaces.classList.add('input-error');
            isValid = false;
        } else if (parseInt(nbPlaces.value) < 1) {
            showError('nb_places_disponibles_error', 'Le nombre de places doit être au moins 1');
            nbPlaces.classList.add('input-error');
            isValid = false;
        }
        
        // Validation prix par place
        const prixPlace = document.getElementById('prix_par_place');
        if (!prixPlace.value) {
            showError('prix_par_place_error', 'Le prix par place est obligatoire');
            prixPlace.classList.add('input-error');
            isValid = false;
        } else if (parseFloat(prixPlace.value) <= 0) {
            showError('prix_par_place_error', 'Le prix doit être supérieur à 0');
            prixPlace.classList.add('input-error');
            isValid = false;
        }
        
        // Validation conducteur
        const conducteur = document.getElementById('id_conducteur');
        if (!conducteur.value) {
            showError('id_conducteur_error', 'Veuillez sélectionner un conducteur');
            conducteur.classList.add('input-error');
            isValid = false;
        }
        
        // Validation véhicule
        const vehicule = document.getElementById('id_vehicule');
        if (!vehicule.value) {
            showError('id_vehicule_error', 'Veuillez sélectionner un véhicule');
            vehicule.classList.add('input-error');
            isValid = false;
        }
        
        // Validation statut
        const statut = document.getElementById('statut');
        if (!statut.value) {
            showError('statut_error', 'Veuillez sélectionner un statut');
            statut.classList.add('input-error');
            isValid = false;
        }
        
        return isValid;
    }
    
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
    
    function clearErrors() {
        // Supprimer tous les messages d'erreur
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        
        // Supprimer les classes d'erreur
        document.querySelectorAll('.input-error').forEach(el => {
            el.classList.remove('input-error');
        });
    }
    
    // Ajouter la validation en temps réel
    document.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('input-error')) {
                this.classList.remove('input-error');
                const errorId = this.id + '_error';
                document.getElementById(errorId).style.display = 'none';
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('trajetForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Réinitialiser les erreurs
        clearErrors();
        
        // Valider tous les champs
        const isValid = validateForm();
        
        if (isValid) {
            // Si tout est valide, soumettre le formulaire
            form.submit();
        }
    });
    
    function validateForm() {
        let isValid = true;
        
        // Validation lieu de départ
        const lieuDepart = document.getElementById('lieu_depart');
        if (!lieuDepart.value.trim()) {
            showError('lieu_depart_error', 'Le lieu de départ est obligatoire');
            lieuDepart.classList.add('input-error');
            isValid = false;
        }
        
        // Validation lieu d'arrivée
        const lieuArrivee = document.getElementById('lieu_arrivee');
        if (!lieuArrivee.value.trim()) {
            showError('lieu_arrivee_error', 'Le lieu d\'arrivée est obligatoire');
            lieuArrivee.classList.add('input-error');
            isValid = false;
        }
        
        // Validation date de départ
        const dateDepart = document.getElementById('date_heure_depart');
        if (!dateDepart.value) {
            showError('date_heure_depart_error', 'La date de départ est obligatoire');
            dateDepart.classList.add('input-error');
            isValid = false;
        }
        
        // Validation date d'arrivée
        const dateArrivee = document.getElementById('date_heure_arrivee_prevue');
        if (!dateArrivee.value) {
            showError('date_heure_arrivee_prevue_error', 'La date d\'arrivée est obligatoire');
            dateArrivee.classList.add('input-error');
            isValid = false;
        } else if (dateDepart.value && new Date(dateArrivee.value) <= new Date(dateDepart.value)) {
            showError('date_heure_arrivee_prevue_error', 'La date d\'arrivée doit être après la date de départ');
            dateArrivee.classList.add('input-error');
            isValid = false;
        }
        
        // Validation nombre de places
        const nbPlaces = document.getElementById('nb_places_disponibles');
        if (!nbPlaces.value) {
            showError('nb_places_disponibles_error', 'Le nombre de places est obligatoire');
            nbPlaces.classList.add('input-error');
            isValid = false;
        } else if (parseInt(nbPlaces.value) < 1) {
            showError('nb_places_disponibles_error', 'Le nombre de places doit être au moins 1');
            nbPlaces.classList.add('input-error');
            isValid = false;
        }
        
        // Validation prix par place
        const prixPlace = document.getElementById('prix_par_place');
        if (!prixPlace.value) {
            showError('prix_par_place_error', 'Le prix par place est obligatoire');
            prixPlace.classList.add('input-error');
            isValid = false;
        } else if (parseFloat(prixPlace.value) <= 0) {
            showError('prix_par_place_error', 'Le prix doit être supérieur à 0');
            prixPlace.classList.add('input-error');
            isValid = false;
        }
        
        // Validation conducteur
        const conducteur = document.getElementById('id_conducteur');
        if (!conducteur.value) {
            showError('id_conducteur_error', 'Veuillez sélectionner un conducteur');
            conducteur.classList.add('input-error');
            isValid = false;
        }
        
        // Validation véhicule
        const vehicule = document.getElementById('id_vehicule');
        if (!vehicule.value) {
            showError('id_vehicule_error', 'Veuillez sélectionner un véhicule');
            vehicule.classList.add('input-error');
            isValid = false;
        }
        
        // Validation statut
        const statut = document.getElementById('statut');
        if (!statut.value) {
            showError('statut_error', 'Veuillez sélectionner un statut');
            statut.classList.add('input-error');
            isValid = false;
        }
        
        return isValid;
    }
    
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
    
    function clearErrors() {
        // Supprimer tous les messages d'erreur
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        
        // Supprimer les classes d'erreur
        document.querySelectorAll('.input-error').forEach(el => {
            el.classList.remove('input-error');
        });
    }
    
    // Ajouter la validation en temps réel
    document.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('input-error')) {
                this.classList.remove('input-error');
                const errorId = this.id + '_error';
                document.getElementById(errorId).style.display = 'none';
            }
        });
    });
});