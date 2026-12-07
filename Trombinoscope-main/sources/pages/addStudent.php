<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include_once '../database/db_connect.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $grade = filter_input(INPUT_POST, 'grade', FILTER_SANITIZE_SPECIAL_CHARS);
    $sentence = filter_input(INPUT_POST, 'sentence', FILTER_SANITIZE_SPECIAL_CHARS);

    $regexName = "/^[a-zA-ZÀ-ÿ\s\-]{2,50}$/";
    $regexGrade = "/^(Bachelor 1|Bachelor 2|Bachelor 3|Master 1|Master 2)$/";
    $regexSentence = "/^.{2,200}$/";

    $errors = [];

    if (!preg_match($regexName, $first_name)) {
        $errors[] = "Le prénom est invalide.";
    }

    if (!preg_match($regexName, $last_name)) {
        $errors[] = "Le nom est invalide.";
    }

    if (!preg_match($regexGrade, $grade)) {
        $errors[] = "Le niveau doit être l'un de ceux proposés.";
    }

    if (!preg_match($regexSentence, $sentence)) {
        $errors[] = "La phrase doit contenir uniquement des lettres, des chiffres, des espaces et les signes de ponctuation autorisés.";
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $file_upload = $_SERVER['DOCUMENT_ROOT'] . '/publics/uploads';
        $name = $_FILES['photo']['name'];
        $size = $_FILES['photo']['size'];
        $tmpName = $_FILES['photo']['tmp_name'];

        $fileExtension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $errors[] = "Le fichier doit être une image (jpg, jpeg, png, gif).";
        }
        if ($size > 10000000) {
            $errors[] = "La taille du fichier est trop lourd (maximum 10 Mo).";
        }
    } else {
        $errors[] = "Une photo est requise ou n'est pas valide.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_values'] = [
            'last_name'  => $last_name,
            'first_name' => $first_name,
            'grade'      => $grade,
            'sentence'   => $sentence,
        ];
        header('Location: /Trombinoscope-main/sources/pages/addStudent.php');
        exit();
    }

    // if (empty($errors)) {

    $final_name = time() . '_' . $name;
    $photo_path = $final_name;
    if (move_uploaded_file($tmpName, $file_upload . $final_name)) {
        $sql = 'SELECT * FROM `grades` WHERE `name_grade` = :grade';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':grade', $grade, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $grade_id = $result['id_grade'];

        $sql = 'INSERT INTO students (last_name_student, first_name_student, description_student, photo_student, grade) 
                VALUES (:last_name, :first_name, :sentence, :photo, :grade_id)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindValue(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindValue(':sentence', $sentence, PDO::PARAM_STR);
        $stmt->bindValue(':photo', $photo_path, PDO::PARAM_STR);
        $stmt->bindValue(':grade_id', $grade_id, PDO::PARAM_INT);
        $stmt->execute();



        $_SESSION['success'] = "Félicitations ! L'étudiant a été ajouté avec succès.";
        header('Location: /Trombinoscope-main/sources/pages/addStudent.php');
        exit();
    } else {
        $_SESSION['errors'] = ["Une erreur est survenue lors du téléchargement de la photo."];
        header('Location: /Trombinoscope-main/sources/pages/addStudent.php');
        exit();
    }
}


$errors    = $_SESSION['errors']     ?? [];
$oldValues = $_SESSION['old_values'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_values']);
?>


<?php include_once '../partials/header.php' ?>
<link rel="stylesheet" href="../../assets/css/addstudent.css">

<main class="inscriptionfond">
    <section class="inscrire-titre">
        <h1>Ajouter un étudiant</h1>
    </section>

    <section class="add_student_form">

        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li style="color: red;"><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- Affichage du message de succès (si redirect depuis une autre page) -->
        <?php if (isset($_SESSION['success'])): ?>
            <p style="color: green;"><?php echo htmlspecialchars($_SESSION['success']);
                                        unset($_SESSION['success']); ?></p>
        <?php endif; ?>

        <form action="/Trombinoscope-main/sources/pages/addStudent.php" method="POST" enctype="multipart/form-data">

            <div class="form-grid">

                <div class="last_name_add">
                    <label for="last_name">Nom :</label>
                    <input type="text" id="last_name" name="last_name" placeholder="Nom"
                        value="<?php echo htmlspecialchars($oldValues['last_name'] ?? ''); ?>" />
                </div>

                <div>
                    <label for="sentence">Décris-toi en une phrase :</label>
                    <textarea name="sentence" id="sentence"
                        placeholder="..."><?php echo htmlspecialchars($oldValues['sentence'] ?? ''); ?></textarea>
                </div>

                <div class="photo-zone">
                    <label for="photo" class="photo-label">
                        <div class="plus-icon">+</div>
                    </label>
                    <p class="photo-label-text">Demander a ajouter une image</p>
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.gif" />
                </div>

                <div class="first_name_add">
                    <label for="first_name">Prénom :</label>
                    <input type="text" id="first_name" name="first_name" placeholder="Prénom"
                        value="<?php echo htmlspecialchars($oldValues['first_name'] ?? ''); ?>" />
                </div>

                <div class="grade_add">
                    <label for="grade">Classe :</label>
                    <select id="grade" name="grade">
                        <option value="">B1/B2/B3</option>
                        <?php foreach (['Bachelor 1', 'Bachelor 2', 'Bachelor 3', 'Master 1', 'Master 2'] as $option): ?>
                            <option value="<?php echo $option; ?>"
                                <?php echo (($oldValues['grade'] ?? '') === $option) ? 'selected' : ''; ?>>
                                <?php echo $option; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="submit-div">
                    <button type="submit">Valider</button>
                </div>

            </div>

        </form>
    </section>
</main>

<?php include_once '../partials/footer.php' ?>