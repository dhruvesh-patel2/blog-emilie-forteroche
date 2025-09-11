<h2>Page de Monitoring</h2>

<!-- Styles spécifiques au monitoring adaptés au CSS global -->
<style>
    /* CORRECTION: CSS responsive pour 1366px-1920px */
    @media screen and (min-width: 1366px) and (max-width: 1920px) {
        .monitoring-container {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        table.adminArticle {
            width: 100%;
            font-size: 14px;
        }
        
        table.adminArticle th, 
        table.adminArticle td {
            padding: 12px 8px;
            word-wrap: break-word;
        }
        
        /* Colonnes avec largeurs optimisées */
        table.adminArticle th:nth-child(1),
        table.adminArticle td:nth-child(1) { width: 5%; }  /* ID */
        table.adminArticle th:nth-child(2),
        table.adminArticle td:nth-child(2) { width: 25%; } /* Titre */
        table.adminArticle th:nth-child(3),
        table.adminArticle td:nth-child(3) { width: 35%; } /* Contenu */
        table.adminArticle th:nth-child(4),
        table.adminArticle td:nth-child(4) { width: 8%; }  /* Vues */
        table.adminArticle th:nth-child(5),
        table.adminArticle td:nth-child(5) { width: 12%; } /* Date création */
        table.adminArticle th:nth-child(6),
        table.adminArticle td:nth-child(6) { width: 10%; } /* Nb commentaires */
        table.adminArticle th:nth-child(7),
        table.adminArticle td:nth-child(7) { width: 12%; } /* Date modif */
    }
    
    table.adminArticle {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        background-color: var(--commentPaleColor);
        color: white;
        margin-bottom: 30px;
    }
    
    table.adminArticle th, table.adminArticle td {
        border: 2px solid var(--backgroundColor);
        padding: 8px;
        text-align: left;
        vertical-align: top;
    }
    
    table.adminArticle th {
        background-color: var(--commentColor);
        color: white;
        position: relative;
    }
    
    /* CORRECTION: Lignes alternées déjà présentes dans le CSS, on les renforce */
    table.adminArticle tbody tr:nth-child(odd) {
        background-color: rgba(255,255,255,0.1);
    }
    
    table.adminArticle tbody tr:nth-child(even) {
        background-color: rgba(0,0,0,0.05);
    }
    
    /* AJOUT: Styles pour les liens de tri */
    .sort-link {
        color: white;
        text-decoration: none;
        display: block;
        padding: 5px;
    }
    
    .sort-link:hover {
        background-color: rgba(255,255,255,0.1);
    }
    
    .sort-link.active {
        font-weight: bold;
    }
    
    .sort-arrow {
        float: right;
        font-size: 12px;
    }
    
    a.submit {
        padding: 8px 15px;
        font-weight: bold;
        color: white;
        background-color: var(--commentColor);
        border: none;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        margin: 5px;
    }
    
    a.submit:hover {
        background-color: var(--commentPaleColor);
        color: white;
    }
    
    .content-cell {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="monitoring-container">
    <!-- CORRECTION: Section Articles avec tri sur les 4 colonnes demandées -->
    <section>
        <h2>Articles</h2>
        <table class="adminArticle">
            <thead>
                <tr>
                    <th>ID</th>
                    <!-- CORRECTION: Colonne Titre avec tri -->
                    <th>
                        <a href="index.php?action=showMonitoring&sort=title&order=<?= ($currentSort === 'title' && $currentOrder === 'ASC') ? 'DESC' : 'ASC' ?>" 
                           class="sort-link <?= $currentSort === 'title' ? 'active' : '' ?>">
                            Titre
                            <?php if ($currentSort === 'title'): ?>
                                <span class="sort-arrow"><?= $currentOrder === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>Contenu</th>
                    <!-- CORRECTION: Colonne Vues avec tri -->
                    <th>
                        <a href="index.php?action=showMonitoring&sort=views&order=<?= ($currentSort === 'views' && $currentOrder === 'ASC') ? 'DESC' : 'ASC' ?>" 
                           class="sort-link <?= $currentSort === 'views' ? 'active' : '' ?>">
                            Vues
                            <?php if ($currentSort === 'views'): ?>
                                <span class="sort-arrow"><?= $currentOrder === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <!-- CORRECTION: Colonne Date de publication avec tri -->
                    <th>
                        <a href="index.php?action=showMonitoring&sort=date&order=<?= ($currentSort === 'date' && $currentOrder === 'ASC') ? 'DESC' : 'ASC' ?>" 
                           class="sort-link <?= $currentSort === 'date' ? 'active' : '' ?>">
                            Date publication
                            <?php if ($currentSort === 'date'): ?>
                                <span class="sort-arrow"><?= $currentOrder === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <!-- CORRECTION: Colonne Nombre de commentaires avec tri -->
                    <th>
                        <a href="index.php?action=showMonitoring&sort=comments&order=<?= ($currentSort === 'comments' && $currentOrder === 'ASC') ? 'DESC' : 'ASC' ?>" 
                           class="sort-link <?= $currentSort === 'comments' ? 'active' : '' ?>">
                            Nb commentaires
                            <?php if ($currentSort === 'comments'): ?>
                                <span class="sort-arrow"><?= $currentOrder === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>Date modification</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($articles as $article): ?>
                <tr>
                    <td><?= $article->getId() ?></td>
                    <td><?= htmlspecialchars($article->getTitle()) ?></td>
                    <td class="content-cell"><?= htmlspecialchars($article->getContent(200)) ?></td>
                    <td><?= $article->getViews() ?></td>
                    <td><?= $article->getDateCreation()->format('d/m/Y') ?></td>
                    <!-- CORRECTION: Affichage du nombre de commentaires -->
                    <td><?= $article->getCommentCount() ?></td>
                    <td><?= $article->getDateUpdate() ? $article->getDateUpdate()->format('d/m/Y') : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Commentaires</h2>
        <table class="adminArticle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Article ID</th>
                    <th>Pseudo</th>
                    <th>Contenu</th>
                    <th>Date création</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($comments as $comment): ?>
                <tr>
                    <td><?= $comment->getId() ?></td>
                    <td><?= $comment->getIdArticle() ?></td>
                    <td><?= htmlspecialchars($comment->getPseudo()) ?></td>
                    <td class="content-cell"><?= htmlspecialchars($comment->getContent()) ?></td>
                    <td><?= $comment->getDateCreation()->format('d/m/Y') ?></td>
                    <td>
                        <!-- CORRECTION: Suppression commentaire fonctionnelle -->
                        <a class="submit" href="index.php?action=deleteComment&id=<?= $comment->getId() ?>" 
                           onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <a class="submit" href="index.php?action=admin">Retour</a>
</div>