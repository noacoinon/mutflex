<?php
if(isset($_POST['id']))
{
    $id_realisateur= $_POST['id'];
    $id_realisateur = htmlspecialchars($id_realisateur);
}

require "../class/Autoloader.php" ;
Autoloader::register();

$selecteur = new \BD\Selecteur();
$episodes = $selecteur->episodes();
$realisateur = $selecteur->realParID($id_realisateur);
$episodes_realisateur = $selecteur->episodeParReal($id_realisateur);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutflex</title>
    <link rel="stylesheet" href="../pages/global.css">
    <link rel="stylesheet" href="../pages/modification.css">
    <link rel="stylesheet" href="../pages/main.css">
</head>
<body>
    <header>
        <?php include "../pages/headerAdminRealisateur.php" ?>
    </header>
    <form name="modification-realisateur" action="./../pagesPrincipales/traitementRealisateur.php" method="post" style="background-color: aliceblue;">
        <input name="id" type="hidden" value="<?= $id_realisateur?>">
        <label name ="episode">Episode</label>
        <select name="episode[]" multiple>
        <?php 
            foreach($episodes as $episode){
                ?>
                <option value="<?= $episode->getIdEp()?>" <?php if(in_array($episode, $episodes_realisateur)){echo 'selected';} ?>>
                <?php 
                echo $episode->getTitre();
                ?>
                </option>
                <?php
            }
        ?>
        </select>
        <label name="nom">Nom</label>
        <input name="nom" type="text" required value="<?= $realisateur->getNom(); ?>">
        <label name="photo">Photo</label>
        <input name="photo" type="text" value="<?= $realisateur->getPhoto(); ?>">
        </select>

        <button type="submit">Valider</button>
    </form>
    <footer>
        <?php include "../pages/footer.php" ?>
    </footer>
</body>
</html>