<?php
if(isset($_POST['id']))
{
    $id_acteur= $_POST['id'];
    $id_acteur = htmlspecialchars($id_acteur);
}

require "../class/Autoloader.php" ;
Autoloader::register();

$selecteur = new \BD\Selecteur();
$saisons = $selecteur->saisons();
$acteur = $selecteur->acteurParID($id_acteur);
$saison_acteur = $selecteur->saisonParActeur($id_acteur);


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
        <?php include "../pages/headerAdminActeur.php" ?>
    </header>
    <form name="modification-acteur" action="./../pagesPrincipales/traitementActeur.php" method="post" style="background-color: aliceblue;">
        <input name="id" type="hidden" value="<?= $id_acteur?>">
        <label name ="saison">Saison</label>
        <select name="saison[]" multiple>
        <?php 
            foreach($saisons as $saison){
                ?>
                <option value="<?= $saison->getIdSaison()?>" <?php if(in_array($saison,$saison_acteur)){echo 'selected';} ?>>
                <?php 
                $serie = $selecteur->serieParId($saison->getIdSerie());
                echo $serie->getTitre() . " Saison " . $saison->getNumero();
                ?>
                </option>
                <?php
            }
        ?>
        </select>
        <label name="nom">Nom</label>
        <input name="nom" type="text" required value="<?= $acteur->getNom(); ?>">
        <label name="photo">Photo</label>
        <input name="photo" type="text" value="<?= $acteur->getPhoto(); ?>">
        </select>

        <button type="submit">Valider</button>
    </form>
    <footer>
        <?php include "../pages/footer.php" ?>
    </footer>
</body>
</html>