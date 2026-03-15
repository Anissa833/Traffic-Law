// Sélection des éléments
const addPostButton = document.getElementById("add-post-btn"); // Bouton pour afficher le formulaire
const createPostWrapper = document.querySelector(".create-post-wrapper"); // Conteneur du formulaire
const descriptionSize = document.querySelector(".post-content-description"); // Contenu de la description
const showError = document.querySelector(".create-post-wrapper .create-post p"); // Message d'erreur
const createPostForm = document.querySelector(".create-post"); // Formulaire
const createPostButton = document.getElementById("create-post-btn"); // Bouton de soumission du formulaire
const searchBar = document.getElementById("search-bar");
const postsContainer = document.querySelector(".posts"); // Conteneur des posts

/* ----------------------------------------------------------------------------------- */
// Gestion de l'affichage du formulaire
addPostButton.addEventListener("click", () => {
    // Bascule la visibilité du formulaire
    createPostWrapper.classList.toggle("active");
    
    if(createPostWrapper.classList.contains("active"))
        addPostButton.innerHTML = "- Annuler post";
    else
        addPostButton.innerHTML = "+ Nouveau Post";
});

/* ----------------------------------------------------------------------------------- */
// Gestion de la taille de la description
descriptionSize.addEventListener("input", () =>{
  descriptionSize.style.height = `150px` // !!! à changer en une variable !!!
  descriptionSize.style.height = `${descriptionSize.scrollHeight}px`
})

/* ----------------------------------------------------------------------------------- */
// Gestion de l'envoi du formulaire
createPostForm.addEventListener("submit", (event) => {
    const postTitle = document.querySelector(".post-content-title").value.trim();
    const postDescription = document.querySelector(".post-content-description").value.trim();

    // Vérifie que les champs ne sont pas vides
    if (!postTitle || !postDescription) {
        event.preventDefault(); // Empêche l'envoi du formulaire

        // Afficher message d'erreur
        showError.classList.add("show-error");
        var delayErrorMessage = 4000;

        // Délais pour cacher le message d'erreur
        setTimeout(()=>{
            showError.classList.remove("show-error");
        }, delayErrorMessage);

        return;
    }

    // Masquer le formulaire après l'envoi
    createPostWrapper.classList.remove("active");
});

/* ----------------------------------------------------------------------------------- */

searchBar.addEventListener("input", function () {
    const query = searchBar.value.trim();

    // Si la barre de recherche est vide, recharger les posts initiaux
    if (!query) {
        // Charger tous les posts
        loadPosts();
        return;
    }

    // Requête AJAX pour la recherche
    fetch(`../../model/search_posts.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Effacer les posts actuels
                postsContainer.innerHTML = '';

                // Ajouter les résultats de la recherche
                data.results.forEach(post => {
                    const postElement = document.createElement("div");
                    postElement.classList.add("post");

                    postElement.innerHTML = `
                        <a href="../../model/post_detail.php?id=${post.Id}">
                            <div class="post-header">
                                <h2 class="post-title">${post.Titre}</h2>
                            </div>
                            <p class="post-description">${post.Description}</p>
                            <div class="post-info">
                                <span class="comments-count">${post.NbCommentaires || 0} commentaires</span>
                                <span class="post-date">${post.Date}</span>
                            </div>
                        </a>
                    `;

                    postsContainer.appendChild(postElement);
                });
            }
            else {
                postsContainer.innerHTML = `<p>${data.message}</p>`;
            }
        })
        .catch(error => {
            console.error("Erreur lors de la recherche :", error);
        });
});

/* ----------------------------------------------------------------------------------- */
// Fonction pour charger tous les posts (utilisée au besoin)
function loadPosts() {
    fetch("../../model/Update_page.php")
        .then(response => response.json())
        .then(posts => {
            postsContainer.innerHTML = '';
            posts.forEach(post => {
                const postElement = document.createElement("div");
                postElement.classList.add("post");

                if(post.Image){
                    postElement.innerHTML = `
                    <a href="../../model/post_detail.php?id=${post.Id}">
                        <div class="post-header">
                            <h2 class="post-title">${post.Titre}</h2>
                        </div>
                        <p class="post-description">${post.Description}</p>
                        <img src="${post.Image}" alt="Erreur génération d'image" width=50% height=50%>
                        <div class="post-info">
                            <span class="comments-count">${post.NbCommentaires || 0} commentaires</span>
                            <span class="post-date">${post.Date}</span>
                        </div>
                    </a>
                `;
                }
                else {
                    postElement.innerHTML = `
                    <a href="../../model/post_detail.php?id=${post.Id}">
                        <div class="post-header">
                            <h2 class="post-title">${post.Titre}</h2>
                        </div>
                        <p class="post-description">${post.Description}</p>
                        <div class="post-info">
                            <span class="comments-count">${post.NbCommentaires || 0} commentaires</span>
                            <span class="post-date">${post.Date}</span>
                        </div>
                    </a>
                `;
                }

                postsContainer.appendChild(postElement);
            });
        })
        .catch(error => {
            console.error("Erreur lors du chargement des posts :", error);
});
}

// Charger les posts initiaux au démarrage
document.addEventListener("DOMContentLoaded", loadPosts);