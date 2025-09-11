<?php

/**
 * Contrôleur de la partie admin.
 */

class AdminController
{

    /**
     * Affiche la page d'administration.
     * @return void
     */
    public function showAdmin(): void
    {
        // On vérifie que l'utilisateur est connecté.
        $this->checkIfUserIsConnected();

        // On récupère les articles.
        $articleManager = new ArticleManager();
        $articles = $articleManager->getAllArticles();

        // On affiche la page d'administration.
        $view = new View("Administration");
        $view->render("admin", [
            'articles' => $articles
        ]);
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     * @return void
     */
    private function checkIfUserIsConnected(): void
    {
        // On vérifie que l'utilisateur est connecté.
        if (!isset($_SESSION['user'])) {
            Utils::redirect("connectionForm");
        }
    }

    /**
     * Affichage du formulaire de connexion.
     * @return void
     */
    public function displayConnectionForm(): void
    {
        $view = new View("Connexion");
        $view->render("connectionForm");
    }

    /**
     * Connexion de l'utilisateur.
     * @return void
     */
    public function connectUser(): void
    {
        // On récupère les données du formulaire.
        $login = Utils::request("login");
        $password = Utils::request("password");

        // On vérifie que les données sont valides.
        if (empty($login) || empty($password)) {
            throw new Exception("Tous les champs sont obligatoires. 1");
        }

        // On vérifie que l'utilisateur existe.
        $userManager = new UserManager();
        $user = $userManager->getUserByLogin($login);
        if (!$user) {
            throw new Exception("L'utilisateur demandé n'existe pas.");
        }

        // On vérifie que le mot de passe est correct.
        if (!password_verify($password, $user->getPassword())) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            throw new Exception("Le mot de passe est incorrect : $hash");
        }

        // On connecte l'utilisateur.
        $_SESSION['user'] = $user;
        $_SESSION['idUser'] = $user->getId();

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Déconnexion de l'utilisateur.
     * @return void
     */
    public function disconnectUser(): void
    {
        // On déconnecte l'utilisateur.
        unset($_SESSION['user']);

        // On redirige vers la page d'accueil.
        Utils::redirect("home");
    }

    /**
     * Affichage du formulaire d'ajout d'un article.
     * @return void
     */
    public function showUpdateArticleForm(): void
    {
        $this->checkIfUserIsConnected();

        // On récupère l'id de l'article s'il existe.
        $id = Utils::request("id", -1);

        // On récupère l'article associé.
        $articleManager = new ArticleManager();
        $article = $articleManager->getArticleById($id);

        // Si l'article n'existe pas, on en crée un vide. 
        if (!$article) {
            $article = new Article();
        }

        // On affiche la page de modification de l'article.
        $view = new View("Edition d'un article");
        $view->render("updateArticleForm", [
            'article' => $article
        ]);
    }

    /**
     * Ajout et modification d'un article. 
     * On sait si un article est ajouté car l'id vaut -1.
     * @return void
     */
    public function updateArticle(): void
    {
        $this->checkIfUserIsConnected();

        // On récupère les données du formulaire.
        $id = Utils::request("id", -1);
        $title = Utils::request("title");
        $content = Utils::request("content");

        // On vérifie que les données sont valides.
        if (empty($title) || empty($content)) {
            throw new Exception("Tous les champs sont obligatoires. 2");
        }

        // On crée l'objet Article.
        $article = new Article([
            'id' => $id, // Si l'id vaut -1, l'article sera ajouté. Sinon, il sera modifié.
            'title' => $title,
            'content' => $content,
            'id_user' => $_SESSION['idUser']
        ]);

        // On ajoute l'article.
        $articleManager = new ArticleManager();
        $articleManager->addOrUpdateArticle($article);

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Suppression d'un article.
     * @return void
     */
    public function deleteArticle(): void
    {
        $this->checkIfUserIsConnected();

        $id = Utils::request("id", -1);

        // On supprime l'article.
        $articleManager = new ArticleManager();
        $articleManager->deleteArticle($id);

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Affiche la page de monitoring avec tri.
     * CORRECTION: Ajout du tri et du calcul du nombre de commentaires
     * @return void
     */
    public function showMonitoring(): void
    {
        $this->checkIfUserIsConnected();

        // Récupération des paramètres de tri
        $sortBy = Utils::request('sort', 'id');
        $sortOrder = Utils::request('order', 'ASC');

        // Mapping des colonnes pour éviter l'injection SQL
        $columnMapping = [
            'title' => 'title',
            'date' => 'date_creation', 
            'views' => 'views',
            'comments' => 'id' // On triera par ID puis on appliquera le tri des commentaires côté PHP
        ];

        // Validation du tri
        $dbSortBy = $columnMapping[$sortBy] ?? 'id';
        
        // Récupération des données
        $articleManager = new ArticleManager();
        $commentManager = new CommentManager();
        $userManager = new UserManager();

        // Articles avec tri (sauf pour les commentaires qu'on gère côté PHP)
        if ($sortBy === 'comments') {
            $articles = $articleManager->getAllArticles();
        } else {
            $articles = $articleManager->getAllArticlesSorted($dbSortBy, $sortOrder);
        }
        
        $comments = $commentManager->getAllComments();
        $users = $userManager->getAllUsers();
        
        // Calcul du nombre de commentaires par article
        $commentCounts = $commentManager->getCommentCountsByArticle();
        
        // Ajout du nombre de commentaires à chaque article
        foreach ($articles as $article) {
            $articleId = $article->getId();
            $commentCount = $commentCounts[$articleId] ?? 0;
            $article->setCommentCount($commentCount);
        }
        
        // Tri par nombre de commentaires si nécessaire (côté PHP)
        if ($sortBy === 'comments') {
            usort($articles, function($a, $b) use ($sortOrder) {
                $result = $a->getCommentCount() - $b->getCommentCount();
                return ($sortOrder === 'DESC') ? -$result : $result;
            });
        }

        // Appel de la vue
        $view = new View("Monitoring Admin");
        $view->render("adminMonitoring", [
            'articles' => $articles,
            'comments' => $comments,
            'users' => $users,
            'currentSort' => $sortBy,
            'currentOrder' => $sortOrder
        ]);
    }

    /**
     * Suppression d'un commentaire.
     * CORRECTION: Utilisation de CommentManager au lieu d'ArticleManager
     * @return void
     */
    public function deleteComment(): void 
    {
        $this->checkIfUserIsConnected();
        
        $commentId = Utils::request('id');
        if ($commentId) {
            $commentManager = new CommentManager();
            $commentManager->deleteComment($commentId);
        }
        
        // Redirection vers la page de monitoring
        Utils::redirect('showMonitoring');
    }
}