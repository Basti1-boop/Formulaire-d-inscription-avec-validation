<?php

$errors = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'age' => '',
    'conditions' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';
    $conditions = isset($_POST['conditions']) ? true : false;

    if (empty($nom)) {
        $errors['nom'] = "<span style='color:red;'>Le nom est requis.</span><br>";
    } elseif (strlen($nom) < 2) {
        $errors['nom'] = "<span style='color:red;'>Le nom ne peut pas être inférieur à 2 caractères.</span><br>";
    } elseif (strlen($nom) > 50) {
        $errors['nom'] = "<span style='color:red;'>Le nom ne peut pas dépasser 50 caractères.</span><br>";
    }

    if (empty($prenom)) {
        $errors['prenom'] = "<span style='color:red;'>Le prénom est requis.</span><br>";
    } elseif (strlen($prenom) < 2) {
        $errors['prenom'] = "<span style='color:red;'>Le prénom ne peut pas être inférieur à 2 caractères.</span><br>";
    } elseif (strlen($prenom) > 50) {
        $errors['prenom'] = "<span style='color:red;'>Le prénom ne peut pas dépasser 50 caractères.</span><br>";
    }

    if (empty($email)) {
        $errors['email'] = "<span style='color:red;'>L'email est requis.</span><br>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "<span style='color:red;'>L'email est incorrect.</span><br>";
    }

    if (empty($age)) {
        $errors['age'] = "<span style='color:red;'>L'âge est requis.</span><br>";
    } elseif ($age < 16) {
        $errors['age'] = "<span style='color:red;'>Vous devez avoir au moins 16 ans pour vous inscrire.</span><br>";
    }

    if (!$conditions) {
        $errors['conditions'] = "<span style='color:red;'>Vous devez accepter les conditions générales pour vous inscrire.</span><br>";
    }

    if (empty($errors['nom']) && empty($errors['prenom']) && empty($errors['email']) && empty($errors['age']) && empty($errors['conditions'])) {
        $verification = True;
        $nom = '';
        $prenom = '';
        $email = '';
        $age = '';
        $conditions = false;
    }
    if (isset($verification) && $verification === True) {
        echo "<div style='color:green; font-weight:bold;'>
        Inscription réussie ! Bienvenue " . htmlspecialchars($_POST['prenom']) . " " . htmlspecialchars($_POST['nom']) . ".
        </div>";
}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Formulaire d'inscription</h2><br>
    <form action="" method="post">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($nom ?? ''); ?>"><br><br>
        <?php echo $errors['nom']; ?>

        <label for="prenom">Prénom:</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($prenom ?? ''); ?>"><br><br>
        <?php echo $errors['prenom']; ?>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>"><br><br>
        <?php echo $errors['email']; ?>

        <label for="age">Âge:</label>
        <input type="number" name="age" value="<?php echo htmlspecialchars($age ?? ''); ?>"><br><br>
        <?php echo $errors['age']; ?>

        <label>
            <input type="checkbox" name="conditions" <?php if (!empty($conditions)) echo 'checked'; ?>>
            J'accepte les conditions générales
        </label><br><br>
        <?php echo $errors['conditions']; ?>
        <input type="submit" value="Soumettre"><br><br>
    </form>
</body>

</html>