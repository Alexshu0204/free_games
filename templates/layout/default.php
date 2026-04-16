<?php
// default.php est le layout par défaut de ton application. C'est lui qui va entourer toutes les vues que tu vas créer.
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        FreeGames | <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- Appelle la feuille de style webroot/css/style.css en attendant le SASS -->
    <?= $this->Html->css('style') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <!-- Inclusion de la barre de navigation via un Element CakePHP -->
    <?= $this->element('navbar') ?>
    <?php 
    // J'ai pas compris comment ça marche à l'intérieur ?
    // C'est un peu magique, mais en gros ça va chercher la vue qui correspond à l'action appelée (ex: login.php pour l'action login) et ça l'inclut à cet endroit du layout.
    // Donc si tu appelles /users/login, ça va chercher templates/Users/login.php et l'afficher à la place de $this->fetch('content')
    // C'est pour ça que tu n'as pas besoin de faire un include ou require dans tes vues, CakePHP s'occupe de tout ça pour toi.
    // Et les divs container et main sont là pour que tu puisses styliser ton contenu plus facilement avec du CSS (ex: centrer le contenu, ajouter des marges, etc.)
    ?>
    <main class="main">
        <div class="container">
            <!-- Messages (Flash) -->
            <?= $this->Flash->render() ?>
            <!-- Contenu de tes pages (Vues) -->
            <?= $this->fetch('content') ?>
        </div>
    </main>
</body>
</html>
