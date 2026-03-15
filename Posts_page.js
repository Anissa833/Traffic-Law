// Gérer la création de commentaire
const createComment = document.querySelector(".create_comment");

createComment.addEventListener("submit", (event) => {
    const Comment = document.querySelector(".create_comment textarea").value.trim();
    const showError = document.querySelector(".create_comment p");

    // Vérifie que le commentaire n'est pas vide
    if (!Comment) {
        // Empêche l'envoi du formulaire
        event.preventDefault();

        // Afficher message d'erreur
        showError.classList.add("show-error");
        var delayErrorMessage = 4000;

        // Délai pour cacher le message d'erreur
        setTimeout(() => {
            showError.classList.remove("show-error");
        }, delayErrorMessage);

        return;
    }
});

// Gérer l'affichage du menu d'actions
document.querySelectorAll('.dots-btn').forEach(button => {
    button.addEventListener('click', (event) => {
        // Masquer tous les autres menus
        document.querySelectorAll('.actions-menu').forEach(menu => {
            if (menu !== button.nextElementSibling) {
                menu.style.display = 'none';
            }
        });

        // Afficher/masquer le menu correspondant
        const actionsMenu = button.nextElementSibling;
        actionsMenu.style.display = actionsMenu.style.display === 'flex' ? 'none' : 'flex';

        // Empêcher la propagation pour éviter la fermeture immédiate
        event.stopPropagation();
    });
});

// Fermer le menu si l'utilisateur clique ailleurs
document.addEventListener('click', () => {
    document.querySelectorAll('.actions-menu').forEach(menu => {
        menu.style.display = 'none';
    });
});

// *** Gérer les commentaires ***

// Gérer la modification des commentaires
document.querySelectorAll('.edit-btn').forEach(button => {
    button.addEventListener('click', function (event) {
        const commentElement = button.closest('.comment');
        const textArea = commentElement.querySelector('.edit-comment-textarea');
        const saveButton = commentElement.querySelector('.save-comment-btn');
        const cancelButton = commentElement.querySelector('.cancel-comment-btn');
        const originalText = commentElement.querySelector('.comment-text');

        // Ajouter la classe 'editing' pour cacher les '...'
        commentElement.classList.add('editing');

        // Afficher la section d'édition
        commentElement.querySelector('.edit-comment-section').style.display = 'block';

        // Masquer le texte original du commentaire
        originalText.style.display = 'none';

        // Sauvegarder les modifications
        saveButton.addEventListener('click', function () {
            const newCommentText = textArea.value.trim();
            if (newCommentText) {
                // Envoi AJAX pour mettre à jour le commentaire
                const commentId = commentElement.id.split('-')[1];
                const postId = new URLSearchParams(window.location.search).get('id');

                const formData = new FormData();
                formData.append('commentId', commentId);
                formData.append('newText', newCommentText);

                fetch('../../model/Update_comment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mettre à jour le texte du commentaire
                        originalText.innerText = newCommentText;
                    }
                    else {
                        alert('Erreur: ' + data.message);
                    }
                    // Masquer l'édition et réafficher le texte original
                    commentElement.querySelector('.edit-comment-section').style.display = 'none';
                    originalText.style.display = 'block';
                })
                .catch(err => alert('Erreur de communication avec le serveur'));

                // Retirer la classe 'editing' pour réafficher les '...'
                commentElement.classList.remove('editing');
            }
            else {
                alert('Le commentaire ne peut pas être vide.');
            }
        });

        // Annuler l'édition
        cancelButton.addEventListener('click', function () {
            // Retirer la classe 'editing' pour réafficher les '...'
            commentElement.classList.remove('editing');
            
            // Masquer la zone d'édition et réafficher le texte original
            commentElement.querySelector('.edit-comment-section').style.display = 'none';
            originalText.style.display = 'block';
        });
    });
});

// Gérer l'événement de clic sur le bouton "supprimer" des commentaires
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function (event) {
        const commentElement = button.closest('.comment'); // Trouver l'élément parent li.comment
        const commentId = commentElement.id.split('-')[1];  // Extraire l'ID du commentaire
        const postId = new URLSearchParams(window.location.search).get('id'); // Récupérer l'ID du post via l'URL
        
        // Confirmer la suppression
        if (confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')) {
            // Envoi de la requête AJAX pour supprimer le commentaire
            const formData = new FormData();
            formData.append('commentId', commentId); // ID du commentaire à supprimer
            formData.append('postId', postId); // ID du post (facultatif si nécessaire)

            fetch('../Controller/delete_comment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Supprimer le commentaire du DOM si la suppression a réussi
                    commentElement.remove();

                    // Recharger la page
                    location.reload();
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(err => alert('Erreur de communication avec le serveur'));
        }
    });
});

// *** Gérer le post ***

// Gérer l'édition du post
document.querySelector('.edit-post-btn').addEventListener('click', () => {
    const postElement = document.querySelector('.post-content');
    const editSection = document.querySelector('.edit-post-section');
    const postTitle = document.querySelector('.post-title');
    const postDescription = document.querySelector('.post-description');
    const originalTitle = postTitle.innerText;
    const originalDescription = postDescription.innerText;

    // Montrer la zone d'édition
    postElement.style.display = 'none';
    editSection.style.display = 'block';

    // Remplir les zones de texte avec les données actuelles
    const titleInput = editSection.querySelector('.edit-post-title');
    const descriptionInput = editSection.querySelector('.edit-post-description');
    titleInput.value = originalTitle;
    descriptionInput.value = originalDescription;

    // Gérer le clic sur "Modifier"
    editSection.querySelector('.save-post-btn').addEventListener('click', () => {
        const newTitle = titleInput.value.trim();
        const newDescription = descriptionInput.value.trim();

        if (newTitle && newDescription) {
            const postId = new URLSearchParams(window.location.search).get('id');

            const formData = new FormData();
            formData.append('postId', postId);
            formData.append('title', newTitle);
            formData.append('description', newDescription);

            fetch('../Model/Update_post.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    postTitle.innerText = newTitle;
                    postDescription.innerText = newDescription;

                    postElement.style.display = 'block';
                    editSection.style.display = 'none';
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(err => alert('Erreur de communication avec le serveur'));
        } else {
            alert('Les champs ne peuvent pas être vides.');
        }
    });

    // Gérer le clic sur "Annuler"
    editSection.querySelector('.cancel-post-btn').addEventListener('click', () => {
        postElement.style.display = 'block';
        editSection.style.display = 'none';
    });
});


// Gérer la suppression du post
document.querySelector('.delete-post-btn').addEventListener('click', () => {
    const postId = new URLSearchParams(window.location.search).get('id');

    if (confirm('Êtes-vous sûr de vouloir supprimer ce post ?')) {
        const formData = new FormData();
        formData.append('postId', postId);

        fetch('../Controller/delete_post_user.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
                if (data.success) {
                    alert('Post supprimé avec succès');
                    if (data.redirect) {
                        window.location.href = 'http://localhost/trafficlawfinal/Traffic-law-tunisia/ismail/Forum/View/Forum.html'; // Remplace par l'URL de la page principale
                    }
                }
                else {
                    alert('Erreur: ' + data.message);
                }
        })
        .catch(err => alert('Erreur de communication avec le serveur'));
    }
});

// Gérer la fermeture du post
document.querySelector('.close-post-btn').addEventListener('click', () => {
    const postId = new URLSearchParams(window.location.search).get('id');

    if (confirm('Êtes-vous sûr de vouloir fermer ce post ?')) {
        const formData = new FormData();
        formData.append('postId', postId);

        fetch('../Controller/close_post.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Le post a été fermé.');
                document.querySelector('.add-comment-section').style.display = 'none';
                document.querySelector('.comments-section').insertAdjacentHTML(
                    'beforebegin',
                    '<p class="closed-post-message">Ce post a été fermé, vous ne pouvez plus y répondre.</p>'
                );
            }
            else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(err => alert('Erreur de communication avec le serveur'));
    }
});