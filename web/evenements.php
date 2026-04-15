<?php
require_once "connexion.php";
require_once "includes/header.php";
?>

<link rel="stylesheet" href="css/evenements.css">

<h2 class="event-detail-container">Événements </h2>

<?php
// ===============================
// RÉCUPÉRATION DES ÉVÉNEMENTS
// ===============================
$stmt = $pdo->query("
    SELECT * 
    FROM EVENEMENT
    ORDER BY date_evt DESC
");

$events = $stmt->fetchAll();
?>

<?php if (!$events): ?>

    <p class="empty">Aucun événement disponible.</p>

<?php else: ?>

    <div class="events-container">

    <?php foreach ($events as $e): ?>

        <div class="event-card">

            <h3><?= htmlspecialchars($e['titre']) ?></h3>

            <p><strong>Date :</strong> <?= $e['date_evt'] ?></p>
            <p><strong>Type :</strong> <?= $e['type'] ?></p>

            <!-- ===============================
                 PARTICIPANTS
            =============================== -->
            <div class="participants">

                <h4>Participants</h4>

                <?php
                $stmt_part = $pdo->prepare("
                    SELECT A.nom, A.prenom, P.presence_effective
                    FROM PARTICIPATION P
                    JOIN ALUMNI A ON P.id_alumni = A.id_alumni
                    WHERE P.id_evt = ?
                    LIMIT 5
                ");
                $stmt_part->execute([$e['id_evt']]);
                $participants = $stmt_part->fetchAll();
                ?>

                <?php if (!$participants): ?>

                    <p class="empty">Aucun participant</p>

                <?php else: ?>

                    <ul>
                        <?php foreach ($participants as $p): ?>
                            <li>
                                <?= $p['prenom'] . " " . $p['nom'] ?>
                                <?php if ($p['presence_effective']): ?>
                                    <span class="badge present">Présent</span>
                                <?php else: ?>
                                    <span class="badge absent">Inscrit</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="evenement_detail.php?id=<?= $e['id_evt'] ?>" class="link">
                        Voir tous les participants →
                    </a>

                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; ?>

    </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>