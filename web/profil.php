<?php
require_once "connexion.php";
require_once "includes/header.php";
?>
<link rel="stylesheet" href="css/profile.css">
<?php
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID manquant");
}

/*
========================
INFOS ALUMNI
========================
*/
$stmt = $pdo->prepare("SELECT * FROM ALUMNI WHERE id_alumni = ?");
$stmt->execute([$id]);
$alumni = $stmt->fetch();

if (!$alumni) {
    die("Alumni introuvable");
}

/*
========================
EXPÉRIENCES (du + récent au + ancien)
========================
*/
$stmt = $pdo->prepare("
    SELECT * FROM EXPERIENCE_PRO 
    WHERE id_alumni = ?
    ORDER BY date_debut DESC
");
$stmt->execute([$id]);
$experiences = $stmt->fetchAll();

/*
========================
POSTE ACTUEL
========================
*/
$posteActuel = $experiences[0] ?? null;

/*
========================
ÉVÉNEMENTS
========================
*/
$stmt = $pdo->prepare("
    SELECT E.*
    FROM EVENEMENT E
    JOIN PARTICIPATION P ON E.id_evt = P.id_evt
    WHERE P.id_alumni = ?
    ORDER BY E.date_evt DESC
");
$stmt->execute([$id]);
$evenements = $stmt->fetchAll();
?>

<div class="profile-container">

    <div class="profile-card">
        <a href="javascript:history.back()" class="btn-back">← Retour</a>
        <h1><?= htmlspecialchars($alumni['prenom'] . " " . $alumni['nom']) ?></h1>

        <p><strong>Promo :</strong> <?= htmlspecialchars($alumni['promo']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($alumni['email']) ?></p>

        <?php if ($posteActuel): ?>
            <div class="current-job">
                <h3>Poste actuel</h3>
                <p>
                    <?= htmlspecialchars($posteActuel['poste']) ?>
                    chez <?= htmlspecialchars($posteActuel['entreprise']) ?>
                </p>
            </div>
        <?php endif; ?>

        <h2>Parcours professionnel</h2>

        <?php if (!$experiences): ?>
            <p>Aucune expérience.</p>
        <?php else: ?>
            <ul class="timeline">
                <?php foreach ($experiences as $e): ?>
                    <li>
                        <strong><?= htmlspecialchars($e['poste']) ?></strong><br>
                        <?= htmlspecialchars($e['entreprise']) ?><br>
                        <small>
                            <?= $e['date_debut'] ?> → <?= $e['date_fin'] ?? 'Aujourd’hui' ?>
                        </small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2>Événements suivis</h2>

        <?php if (!$evenements): ?>
            <p>Aucun événement.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($evenements as $ev): ?>
                    <li>
                        <?= htmlspecialchars($ev['titre']) ?>
                        (<?= $ev['date_evt'] ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    </div>
</div>

<?php require_once "includes/footer.php"; ?>