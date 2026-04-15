<?php
require_once "connexion.php";
require_once "includes/header.php";
?>

<main>

<h2>Dashboard Alumni</h2>

<p>Bienvenue dans le système de gestion des alumni.</p>

<div class="dashboard">

    <div class="card">
        <a href="annuaire.php">Annuaire</a>
        <p>Consulter tous les alumni</p>
    </div>

    <div class="card">
        <a href="evenements.php">Événements</a>
        <p>Voir les événements</p>
    </div>

    <div class="card">
        <a href="stats.php">Statistiques</a>
        <p>Analyser les données</p>
    </div>

</div>

</main>

<?php require_once "includes/footer.php"; ?>