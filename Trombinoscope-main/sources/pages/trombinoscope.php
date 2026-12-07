<?php include_once '../partials/header.php';
include_once '../database/db_connect.php';


$db = db();
$sql = "SELECT s.*, g.name_grade, g.level_grade, g.id_grade
        FROM `students` s 
        JOIN `grades` g ON s.grade = g.id_grade";
$stmt = $db->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();

$grouped = [];
foreach ($users as $user) {
    $grouped[$user['name_grade']][] = $user;
}

$order = ['Bachelor 1', 'Bachelor 2', 'Bachelor 3', 'Master 1', 'Master 2'];
?>

<link rel="stylesheet" href="../../assets/css/trombinoscope.css">

<div class="trombo-page">

    <div class="filter-bar">
        <button class="filter-chip active" onclick="setFilter(this, 'tous')">Tous</button>
        <?php foreach ($order as $niveau): ?>
            <?php if (isset($grouped[$niveau])): ?>
                <button class="filter-chip" onclick="setFilter(this, '<?= htmlspecialchars($niveau) ?>')">
                    <?= htmlspecialchars($niveau) ?>
                </button>
            <?php endif; ?>
        <?php endforeach; ?>
        <span class="count-badge" id="count">
            <?= count($users) ?> élève<?= count($users) > 1 ? 's' : '' ?>
        </span>
    </div>

    <div class="cards-grid">
        <?php foreach ($order as $niveau): ?>
            <?php if (!isset($grouped[$niveau])) continue; ?>
            <?php foreach ($grouped[$niveau] as $user): ?>
                <div class="perso" data-level="<?= htmlspecialchars($niveau) ?>">
                    <div class="image-container">
                        <?php
                        $prenom      = strtolower($user['first_name_student']);
                        $photoPath   = "../../assets/image_etdudian/{$prenom}.svg";
                        $photoServer = __DIR__ . "/../../assets/image_etdudiant/{$prenom}.svg";
                        ?>
                        <?php if (file_exists($photoServer)): ?>
                            <img src="<?= $photoPath ?>" alt="<?= htmlspecialchars($user['first_name_student']) ?>">
                        <?php else: ?>
                            <p class="no-photo">Pas de photo</p>
                        <?php endif; ?>
                    </div>
                    <div class="content">
                        <h3><?= htmlspecialchars($user['last_name_student']) ?></h3>
                        <h3><?= htmlspecialchars($user['first_name_student']) ?></h3>
                        <h4>" <?= htmlspecialchars($user['description_student'])?>"</h4>
                        <p class="classe"><?= htmlspecialchars($niveau) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php include_once '../partials/footer.php' ?>