<?php
require_once "connexion.php";
require_once "includes/header.php";


$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID événement manquant");
}

// ===============================
// INFOS ÉVÉNEMENT
// ===============================
$stmt = $pdo->prepare("SELECT * FROM EVENEMENT WHERE id_evt = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    die("Événement introuvable");
}

// ===============================
// PARTICIPANTS
// ===============================
$stmt = $pdo->prepare("
    SELECT A.nom, A.prenom, P.presence_effective
    FROM PARTICIPATION P
    JOIN ALUMNI A ON P.id_alumni = A.id_alumni
    WHERE P.id_evt = ?
");
$stmt->execute([$id]);
$participants = $stmt->fetchAll();
?>

<link rel="stylesheet" href="css/evenements.css">
<a href="evenements.php" class="btn-retour">← Retour aux événements</a>

<div class="event-detail-container">
    <h2><?= htmlspecialchars($event['titre']) ?></h2>

    <p><strong>Date :</strong> <?= $event['date_evt'] ?></p>
    <p><strong>Type :</strong> <?= $event['type'] ?></p>

    <br>

    <h3>Participants</h3>
</div>

<?php if (empty($participants)): ?>

    <p class="empty">Aucun participant</p>

<?php else: ?>

<table class="event-table">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Inscrit</th>
        <th>Présent</th>
    </tr>

    <?php foreach ($participants as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['prenom']) ?></td>

            <!-- Inscrit = toujours oui car présent dans PARTICIPATION -->
            <td class="center">✔️</td>

            <!-- Présent ou non -->
            <td class="center">
                <?= $p['presence_effective'] ? "✔️" : "❌" ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<br>


<?php require_once "includes/footer.php"; ?>