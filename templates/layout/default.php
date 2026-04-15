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
