
<?php

require_once 'config/autoload.php';
require_once 'config/db.php';

$heroesManager = new HeroesManager($db);
$monImage = "images/images1.jpg";
$monImage2 = "images/images2.jpg";
$monImage3 = "images/images3.jpg";

if (isset($_POST['hero_id'])) {
    $id = $_POST['hero_id'];
} else {
    header('Location: index.php');
    exit;
}

$hero = $heroesManager->find($id);

if ($hero == false) {
    echo 'Héros introuvable !';
    exit;
}

$fightManager = new FightManager();

$monster = $fightManager->createMonster();

$results = $fightManager->fight($hero, $monster);

if ($hero->getHealthPoint() <= 0) {
    $heroesManager->delete($hero);
    $message = 'Ton héros est définitivement mort !';
} else {
    $heroesManager->update($hero);
    $message = 'Ton héros a survécu au combat !';
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Résultat du combat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="fight-page">

<div class="container">

    <h1>Fight !</h1>

    <p class="subtitle">
        Résultat du combat
    </p>

    <div class="fight-card">

        <h3><?php echo htmlspecialchars($hero->getName()); ?></h3>

        <div class="hero-image">

            <?php
            if ($hero->getClass() == 'guerrier') {
                echo '<img src="' . $monImage2 . '" alt="Guts">';
            } elseif ($hero->getClass() == 'mage') {
                echo '<img src="' . $monImage . '" alt="Gandalf">';
            } else {
                echo '<img src="' . $monImage3 . '" alt="Archer dans Fate">';
            }
            ?>

        </div>

        <p>
            Classe : <?php echo htmlspecialchars($hero->getClass()); ?>
        </p>

        <p class="hp">
            <?php echo $hero->getHealthPoint(); ?> HP
        </p>

    </div>

    <p class="fight-message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <h2>
        <?php echo htmlspecialchars($monster->getName()); ?>
        (<?php echo htmlspecialchars($monster->getType()); ?>)
    </h2>

    <div class="fight-log">

        <?php foreach ($results as $index => $result) { ?>

    <div class="fight-line" style="animation-delay: <?php echo $index * 0.25; ?>s;">

        <?php echo htmlspecialchars($result); ?>

    </div>

<?php } ?>

    </div>

    <a href="index.php" class="back-button">
        Retour à l'accueil
    </a>

</div>

</body>
</html>
