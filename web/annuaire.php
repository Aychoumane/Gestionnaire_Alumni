<?php
require_once "connexion.php";
require_once "includes/header.php";

// ===============================
// PAGINATION
// ===============================
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ===============================
// REQUÊTE PRINCIPALE
// ===============================
$sql = "
SELECT 
    a.id_alumni,
    a.nom,
    a.prenom,
    a.promo,
    a.email,
    f.intitule AS formation
FROM ALUMNI a
JOIN FORMATION f ON a.id_formation = f.id_form
WHERE 1
";

$params = [];

// ===============================
// FILTRES
// ===============================

// promo
if (!empty($_GET['promo'])) {
    $sql .= " AND a.promo = :promo";
    $params[':promo'] = $_GET['promo'];
}

// formation
if (!empty($_GET['formation'])) {
    $sql .= " AND f.intitule = :formation";
    $params[':formation'] = $_GET['formation'];
}

// pays (via EXPERIENCE + LOCALISATION)
if (!empty($_GET['pays'])) {
    $sql .= " AND a.id_alumni IN (
        SELECT e.id_alumni
        FROM EXPERIENCE_PRO e
        JOIN LOCALISATION l ON e.id_loc = l.id_loc
        WHERE l.pays = :pays
    )";
    $params[':pays'] = $_GET['pays'];
}

// secteur
if (!empty($_GET['secteur'])) {
    $sql .= " AND a.id_alumni IN (
        SELECT id_alumni
        FROM EXPERIENCE_PRO
        WHERE secteur = :secteur
    )";
    $params[':secteur'] = $_GET['secteur'];
}

// tri
$sql .= " ORDER BY a.promo DESC";

// pagination
$sql .= " LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$alumni = $stmt->fetchAll();

// ===============================
// COMPTEUR TOTAL
// ===============================
$countSql = "
SELECT COUNT(DISTINCT a.id_alumni)
FROM ALUMNI a
JOIN FORMATION f ON a.id_formation = f.id_form
WHERE 1
";

$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute();
$total = $stmtCount->fetchColumn();
?>

<main>

<h2>Annuaire des Alumni</h2>

<!-- FILTRES -->
<form method="GET">

    <input type="number" name="promo" placeholder="Promo"
        value="<?= $_GET['promo'] ?? '' ?>">

    <input type="text" name="formation" placeholder="Formation"
        value="<?= $_GET['formation'] ?? '' ?>">

    <input type="text" name="pays" placeholder="Pays"
        value="<?= $_GET['pays'] ?? '' ?>">

    <input type="text" name="secteur" placeholder="Secteur"
        value="<?= $_GET['secteur'] ?? '' ?>">

    <button type="submit">Filtrer</button>

    <a href="annuaire.php">
        <button type="button">Reset</button>
    </a>

</form>

<br>

<!-- COMPTEUR -->
<p><strong><?= $total ?> alumni au total</strong></p>

<!-- TABLE -->
<?php if (empty($alumni)) : ?>

    <p>Aucun résultat.</p>

<?php else : ?>

<table>
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Promo</th>
        <th>Formation</th>
        <th>Email</th>
        <th>Profil</th>
    </tr>

    <?php foreach ($alumni as $a) : ?>
        <tr>
            <td><?= htmlspecialchars($a['nom']) ?></td>
            <td><?= htmlspecialchars($a['prenom']) ?></td>
            <td><?= htmlspecialchars($a['promo']) ?></td>
            <td><?= htmlspecialchars($a['formation']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td>
                <a href="profil.php?id=<?= $a['id_alumni'] ?>">
                    Voir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<br>

<!-- PAGINATION -->
<div>
<?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>">Précédent</a>
<?php endif; ?>

<span> Page <?= $page ?> </span>

<?php if (count($alumni) == $limit): ?>
    <a href="?page=<?= $page + 1 ?>">Suivant</a>
<?php endif; ?>
</div>

</main>

<?php require_once "includes/footer.php"; ?>