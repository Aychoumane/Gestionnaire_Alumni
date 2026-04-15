<?php require_once "connexion.php"; ?>
<?php require_once "includes/header.php"; ?>

<link rel="stylesheet" href="css/stats.css">

<main class="stats-container">

<h2>Statistiques Alumni</h2>


<?php $promo = $_GET['promo'] ?? null; ?>

<!-- ===================== R1 ===================== -->
<section class="stats-card">
<h3>R1 - Taux d'insertion</h3>
<p class="consignes">
R1 : Calcul du taux d'insertion des alumni par formation et promotion.
</p>
 </br>

<?php
$stmt = $pdo->query("
    SELECT F.intitule, A.promo,
        COUNT(DISTINCT A.id_alumni) AS total,
        COUNT(DISTINCT CASE 
            WHEN E.date_debut <= DATE_ADD(DATE(CONCAT(A.promo,'-09-01')), INTERVAL 6 MONTH)
            THEN A.id_alumni END
        ) AS inseres,
        (COUNT(DISTINCT CASE 
            WHEN E.date_debut <= DATE_ADD(DATE(CONCAT(A.promo,'-09-01')), INTERVAL 6 MONTH)
            THEN A.id_alumni END)
        / COUNT(DISTINCT A.id_alumni)) * 100 AS taux
    FROM ALUMNI A
    JOIN FORMATION F ON A.id_formation = F.id_form
    LEFT JOIN EXPERIENCE_PRO E ON A.id_alumni = E.id_alumni
    GROUP BY F.id_form, A.promo
");

foreach ($stmt as $r) {
    echo "<p>{$r['intitule']} - Promo {$r['promo']} : "
        . round($r['taux'], 2) . "%</p>";
}
?>
</section>

<!-- ===================== R2 ===================== -->
<section class="stats-card">
<h3>R2 - Alumni à l'étranger</h3>
<p class="consignes">
R2 : Identification des pays étrangers où travaillent les alumni de l’UFR, avec un classement par nombre d’alumni installés à l’étranger.
</p>

<?php
$stmt = $pdo->query("
    SELECT L.pays, COUNT(DISTINCT E.id_alumni) AS nb
    FROM EXPERIENCE_PRO E
    JOIN LOCALISATION L ON E.id_loc = L.id_loc
    WHERE L.pays != 'France'
    GROUP BY L.pays
    ORDER BY nb DESC
");

foreach ($stmt as $r) {
    echo "<p>{$r['pays']} : {$r['nb']}</p>";
}
?>
</section>

<!-- ===================== R3 ===================== -->
<section class="stats-card">
<h3>R3 - Promotions cadres</h3>
<p class="consignes">
R3 : Détection des promotions où plus de 50% des alumni occupent actuellement un poste de cadre (expérience en cours uniquement).
</p>

<?php
$stmt = $pdo->query("
    SELECT A.promo,
        SUM(CASE WHEN E.grade='Cadre' AND E.date_fin IS NULL THEN 1 ELSE 0 END) /
        COUNT(DISTINCT A.id_alumni) * 100 AS taux
    FROM ALUMNI A
    LEFT JOIN EXPERIENCE_PRO E ON A.id_alumni = E.id_alumni
    GROUP BY A.promo
    HAVING taux > 50
");

foreach ($stmt as $r) {
    echo "<p>Promo {$r['promo']} : " . round($r['taux'], 2) . "% cadres</p>";
}
?>
</section>

<!-- ===================== R4 ===================== -->
<section class="stats-card">
<h3>R4 - Jamais venus aux événements</h3>
<p class="consignes">
R4 : Liste des alumni n’ayant jamais participé à un événement (présence effective = true) depuis leur diplomation.
</p>

<?php
$stmt = $pdo->query("
    SELECT A.*
    FROM ALUMNI A
    WHERE NOT EXISTS (
        SELECT 1 FROM PARTICIPATION P
        WHERE P.id_alumni = A.id_alumni
        AND P.presence_effective = 1
    )
");

foreach ($stmt as $a) {
    echo "<p>{$a['prenom']} {$a['nom']}</p>";
}
?>
</section>

<!-- ===================== R5 ===================== -->
<section class="stats-card">
<h3>R5 - Secteurs dominants</h3>
<p class="consignes">
R5 : Analyse des secteurs d’activité dominants par formation, basée sur les postes actuels des alumni.
</p>

<?php
$stmt = $pdo->query("
    SELECT F.intitule, E.secteur, COUNT(*) AS nb
    FROM EXPERIENCE_PRO E
    JOIN ALUMNI A ON A.id_alumni = E.id_alumni
    JOIN FORMATION F ON A.id_formation = F.id_form
    GROUP BY F.id_form, E.secteur
    ORDER BY nb DESC
");

foreach ($stmt as $r) {
    echo "<p>{$r['intitule']} - {$r['secteur']} : {$r['nb']}</p>";
}
?>
</section>

<!-- ===================== R6 ===================== -->
<section class="stats-card">
<h3>R6 - Entreprises fidèles</h3>
<p class="consignes">
R6 : Identification des entreprises ayant recruté au moins 3 alumni de l’UFR, avec analyse de fidélité des employeurs.
</p>

<?php
$stmt = $pdo->query("
    SELECT entreprise, COUNT(DISTINCT id_alumni) AS nb
    FROM EXPERIENCE_PRO
    GROUP BY entreprise
    HAVING nb >= 3
");

foreach ($stmt as $r) {
    echo "<p>{$r['entreprise']} : {$r['nb']} alumni</p>";
}
?>
</section>

<!-- ===================== R7 ===================== -->
<section class="stats-card">
<h3>R7 - Participation événements</h3>
<p class="consignes">
R7 : Calcul du taux de participation aux événements selon le type (forum, conférence, atelier), basé sur les inscriptions et présences effectives.
</p>

<?php
$stmt = $pdo->query("
    SELECT E.type,
        SUM(P.presence_effective) / COUNT(*) * 100 AS taux
    FROM PARTICIPATION P
    JOIN EVENEMENT E ON P.id_evt = E.id_evt
    GROUP BY E.type
");

foreach ($stmt as $r) {
    echo "<p>{$r['type']} : " . round($r['taux'], 2) . "%</p>";
}
?>
</section>

<!-- ===================== R8 ===================== -->
<section class="stats-card">
<h3>R8 - Évolution des grades</h3>
<p class="consignes">
R8 : Analyse de l’évolution des carrières par promotion, en comparant la proportion de cadres et non-cadres.
</p>

<?php
$stmt = $pdo->query("
    SELECT A.promo,
        SUM(CASE WHEN E.grade='Cadre' THEN 1 ELSE 0 END) AS cadres,
        SUM(CASE WHEN E.grade='Non-cadre' THEN 1 ELSE 0 END) AS non_cadres
    FROM ALUMNI A
    LEFT JOIN EXPERIENCE_PRO E ON A.id_alumni = E.id_alumni
    GROUP BY A.promo
");

foreach ($stmt as $r) {
    echo "<p>Promo {$r['promo']} - Cadres: {$r['cadres']} / Non-cadres: {$r['non_cadres']}</p>";
}
?>
</section>

<!-- ===================== BONUS ===================== -->
<section class="stats-card bonus">

<h3>Bonus - Matching mentor (junior → mentor)</h3>

<p class="consignes">
Un alumni junior (< 2 ans d'expérience réelle) est sélectionné aléatoirement. On lui associe ensuite des mentors (> 5 ans d'expérience réelle) ayant la même formation et une proximité géographique (ville ou pays).
Ici, la localisation proche est soit la même ville de formation, soit une même ville concernant une expérience.
</p>

<?php

// ======================================================
// SÉLECTION JUNIOR
// ======================================================
$stmt = $pdo->query("
    SELECT 
        A.id_alumni,
        A.nom,
        A.prenom,
        A.id_formation,
        F.intitule AS formation,

        COALESCE(
            SUM(
                TIMESTAMPDIFF(
                    YEAR,
                    E.date_debut,
                    COALESCE(E.date_fin, CURDATE())
                )
            ),
            0
        ) AS years_exp,

        L.ville,
        L.pays

    FROM ALUMNI A
    LEFT JOIN FORMATION F ON A.id_formation = F.id_form
    LEFT JOIN EXPERIENCE_PRO E ON A.id_alumni = E.id_alumni
    LEFT JOIN LOCALISATION L ON E.id_loc = L.id_loc

    GROUP BY 
        A.id_alumni,
        A.nom,
        A.prenom,
        A.id_formation,
        F.intitule,
        L.ville,
        L.pays

    HAVING years_exp < 2

    ORDER BY RAND()

    LIMIT 1
");

$junior = $stmt->fetch();

if (!$junior) {

    echo "<p>Aucun junior trouvé.</p>";

} else {

    echo "<h4>Junior sélectionné</h4>";
    echo "<p><strong>{$junior['prenom']} {$junior['nom']}</strong></p>";
    echo "<p>Formation : {$junior['formation']}</p>";
    echo "<p>Localisation : {$junior['ville']} / {$junior['pays']}</p>";
    echo "<p>Expérience : {$junior['years_exp']} ans</p>";

    // ======================================================
    // MENTORS DE MÊME FORMATION 
    // ======================================================
    $stmt = $pdo->prepare("
        SELECT 
            A.id_alumni,
            A.nom,
            A.prenom,

            F.intitule AS formation,

            COALESCE(
                SUM(
                    TIMESTAMPDIFF(
                        YEAR,
                        E.date_debut,
                        COALESCE(E.date_fin, CURDATE())
                    )
                ),
                0
            ) AS years_exp,

            L.ville,
            L.pays

        FROM ALUMNI A
        JOIN FORMATION F ON A.id_formation = F.id_form
        JOIN EXPERIENCE_PRO E ON A.id_alumni = E.id_alumni
        JOIN LOCALISATION L ON E.id_loc = L.id_loc

        WHERE A.id_alumni != ?
          AND A.id_formation = ?   -- même formation obligatoire

        GROUP BY 
            A.id_alumni,
            A.nom,
            A.prenom,
            F.intitule,
            L.ville,
            L.pays

        HAVING years_exp > 5
          AND (L.ville = ? OR L.pays = ?)

        ORDER BY years_exp DESC

        LIMIT 5
    ");

    $stmt->execute([
        $junior['id_alumni'],
        $junior['id_formation'],
        $junior['ville'],
        $junior['pays']
    ]);

    $mentors = $stmt->fetchAll();

    echo "<h4>Mentors recommandés</h4>";

    // ======================================================
    // AFFICHAGE
    // ======================================================
    if (!$mentors) {
        echo "<p>Aucun mentor trouvé pour cette formation et localisation.</p>";
    } else {
        foreach ($mentors as $m) {

            echo "<div style='background:white; padding:10px; margin:8px 0; border-radius:6px;'>";
            echo "<strong>{$m['prenom']} {$m['nom']}</strong><br>";
            echo "Formation : {$m['formation']}<br>";
            echo "Expérience : {$m['years_exp']} ans<br>";
            echo "Localisation : {$m['ville']} / {$m['pays']}";
            echo "</div>";
        }
    }
}

?>

</section>

</main>

<?php require_once "includes/footer.php"; ?>