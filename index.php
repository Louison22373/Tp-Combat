
<?php

require_once 'config/autoload.php';
require_once 'config/db.php';

$manager = new HeroesManager($db);
$monImage = "images/images1.jpg";
$monImage2 = "images/images2.jpg";
$monImage3 = "images/images3.jpg";

$message = '';

if (isset($_POST['name']) && !empty(trim($_POST['name']))) {

    $name = trim($_POST['name']);
    $class = $_POST['class'];

    if (
        $class != 'guerrier' &&
        $class != 'mage' &&
        $class != 'archer'
    ) {
        $message = 'Classe invalide !';
    } else {

        $request = $db->prepare(
            'SELECT * FROM heroes WHERE name = ?'
        );

        $request->execute([$name]);

        $existingHero = $request->fetch(PDO::FETCH_ASSOC);

        if ($existingHero) {
            $message = 'Ce héros existe déjà ! Choisis un autre nom.';
        } else {
            $hero = new Hero($name, 100, $class);

            $manager->add($hero);

            header('Location: index.php');
            exit;
        }
    }
}

$heroes = $manager->findAllAlive();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TP Combat POO</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-page">

<div class="container">

    <h1> Game Fight !</h1>

    <p class="subtitle">
        Prépare toi a combattre et à vivre une grande aventure ! 
    </p>

    <h2>Créer un héros</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Nom du héros"
            required
        >

        <select name="class" required>

            <option value="guerrier">Guerrier</option>

            <option value="mage">Mage</option>

            <option value="archer">Archer</option>

        </select>

        <button type="submit">Créer</button>

    </form>

    <?php if (!empty($message)) { ?>

        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <h2>Choisir un héros</h2>

    <div class="hero-list">

        <?php foreach ($heroes as $hero) { ?>

            <div class="hero-card">

                <h3>Héros existant</h3>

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

                <p class="hero-name">
                    <?php echo htmlspecialchars($hero->getName()); ?>
                </p>

                <p>
                    Classe : <?php echo htmlspecialchars($hero->getClass()); ?>
                </p>

                <p class="hp">
                     <?php echo $hero->getHealthPoint(); ?> HP
                </p>

                <form action="fight.php" method="POST">

                    <input
                        type="hidden"
                        name="hero_id"
                        value="<?php echo $hero->getId(); ?>"
                    >

                    <button type="submit">Choisir</button>

                </form>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
