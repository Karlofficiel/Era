const champ = document.getElementById('photo');

        document.getElementById('changer-photo').addEventListener('click', () => champ.click());

        // Aperçu de la photo choisie (enregistrée avec le bouton "Enregistrer")
        champ.addEventListener('change', () => {
            if (!champ.files[0]) return;
            const image = document.createElement('img');
            image.src = URL.createObjectURL(champ.files[0]);
            image.style.cssText = 'width:100%;height:100%;object-fit:cover';
            document.getElementById('avatar').replaceChildren(image);
        });