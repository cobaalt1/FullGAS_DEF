
import './stimulus_bootstrap.js';

/*
 * Welcome to your app's main JavaScript file!
 *
 * We recommend including the built version of this JavaScript file
 * (and its CSS file) in your base layout (base.html.twig).
 */

// CSS et Bootstrap
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'glightbox/dist/css/glightbox.css';

import './styles/app.css';
import './styles/home.css';
import './styles/nav.css';
import './styles/garage.css';
import './styles/carShow.css';
import './styles/vehicle-form.css';

const GLightbox = require('glightbox');

let vehicleGalleryLightbox;

function initializeVehicleGalleryLightbox() {
    vehicleGalleryLightbox?.destroy();

    if (!document.querySelector('.vehicle-gallery-lightbox')) {
        vehicleGalleryLightbox = undefined;
        return;
    }

    vehicleGalleryLightbox = GLightbox({
        selector: '.vehicle-gallery-lightbox',
        touchNavigation: true,
        loop: true,
    });
}

document.addEventListener('turbo:load', initializeVehicleGalleryLightbox);
document.addEventListener('turbo:before-cache', () => {
    vehicleGalleryLightbox?.destroy();
    vehicleGalleryLightbox = undefined;
});

initializeVehicleGalleryLightbox();

// ========================================
// GALERIE PHOTOS - AJOUT DE VÉHICULE
// ========================================

const collection = document.querySelector('#car-images-collection');
const addButton = document.querySelector('#add-image');

if (collection && addButton) {

    // Prototype généré par Symfony
    const prototype = collection.dataset.prototype;

    // Index du prochain champ
    let index = Number(collection.dataset.index);

    // Fonction d'ajout d'une image
    function addImage() {

        // Création du champ à partir du prototype
        const newForm = prototype.replace(/__name__/g, index);

        // Création du conteneur
        const wrapper = document.createElement('div');
        wrapper.classList.add('vehicle-image-entry');

        // Insertion du champ Symfony
        wrapper.innerHTML = newForm;

        // Création du bouton de suppression
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.classList.add('btn', 'btn-outline-danger');
        removeButton.textContent = 'Supprimer';

        // Suppression du champ
        removeButton.addEventListener('click', function () {
            wrapper.remove();
        });

        // Ajout du bouton au conteneur
        wrapper.appendChild(removeButton);

        // Ajout à la galerie
        collection.appendChild(wrapper);

        // Préparation du prochain index
        index++;
    }

    // Écoute du clic sur le bouton
    addButton.addEventListener('click', addImage);
}
