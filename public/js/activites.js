  const dialogue = document.getElementById('dialog-suppression');

        document.querySelectorAll('[data-form]').forEach(bouton => {
            bouton.addEventListener('click', () => {
                // Le bouton "Oui" enverra le formulaire de cette activité
                document.getElementById('confirmer-suppression').setAttribute('form', bouton.dataset.form);
                dialogue.showModal();
            });
        });

        document.getElementById('annuler-suppression').addEventListener('click', () => dialogue.close());