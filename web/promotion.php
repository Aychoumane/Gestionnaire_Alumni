<link rel="stylesheet" href="css/promotion.css">
<?php

require_once "connexion.php";
require_once "includes/header.php";


/*
========================
PROMO SELECTIONNÉE
========================
*/
$promo = $_GET['promo'] ?? null;

/*
========================
LISTE DES PROMOS
========================
*/
$promos = $pdo->query("SELECT DISTINCT promo FROM ALUMNI ORDER BY promo DESC")->fetchAll();

/*
========================
ALUMNI DE LA PROMO
========================
*/
$sql = "
SELECT A.*,
       (SELECT COUNT(*) FROM EXPERIENCE_PRO E WHERE E.id_alumni = A.id_alumni) AS nb_exp
FROM ALUMNI A
WHERE 1=1
";

$params = [];

if ($promo) {
    $sql .= " AND A.promo = :promo";
    $params[':promo'] = $promo;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$alumni = $stmt->fetchAll();

/*
========================
STATS
========================
*/
$total = count($alumni);

$insere = 0;
$entreprises = [];

foreach ($alumni as $a) {
    if ($a['nb_exp'] > 0) {
        $insere++;
    }

    // top employeurs
    $q = $pdo->prepare("
        SELECT entreprise
        FROM EXPERIENCE_PRO
        WHERE id_alumni = ?
    ");
    $q->execute([$a['id_alumni']]);

    foreach ($q->fetchAll() as $e) {
        $entreprises[] = $e['entreprise'];
    }
}

$taux = $total > 0 ? round(($insere / $total) * 100, 2) : 0;

/*
========================
TOP ENTREPRISES
========================
*/
$top = array_count_values($entreprises);
arsort($top);
$top = array_slice($top, 0, 5, true);
?>

<div class="container">

<h2>Vue par promotion</h2>

<!-- FILTRE -->
<form method="GET">
    <select name="promo">
        <option value="">Toutes les promotions</option>
        <?php foreach ($promos as $p): ?>
            <option value="<?= $p['promo'] ?>" <?= $promo == $p['promo'] ? 'selected' : '' ?>>
                <?= $p['promo'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filtrer</button>
</form>

<br>

<!-- STATS -->
<div class="dashboard">

    <div class="card">
        <h3>Total alumni</h3>
        <p><?= $total ?></p>
    </div>

    <div class="card">
        <h3>Taux insertion</h3>
        <p><?= $taux ?>%</p>
    </div>

</div>

<br>

<!-- TOP ENTREPRISES -->
<h3>Top employeurs</h3>

<ul>
    <?php foreach ($top as $entreprise => $count): ?>
        <li><?= htmlspecialchars($entreprise) ?> (<?= $count ?>)</li>
    <?php endforeach; ?>
</ul>

<br>

<!-- LISTE ALUMNI -->
<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Expériences</th>
        <th>Profil</th>
    </tr>

    <?php foreach ($alumni as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['nom']) ?></td>
            <td><?= htmlspecialchars($a['prenom']) ?></td>
            <td><?= $a['nb_exp'] ?></td>
            <td>
                <a href="profil.php?id=<?= $a['id_alumni'] ?>">Voir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</div>

<?php require_once "includes/footer.php"; ?>