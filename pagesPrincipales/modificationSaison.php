<?php
if(isset($_POST['id']))
{
    $id_saison = $_POST['id'];
    $id_saison = htmlspecialchars($id_saison);
}

require "../class/Autoloader.php" ;
Autoloader::register();

$selecteur = new \BD\Selecteur();
$series = $selecteur->selectionSeries();
$saison = $selecteur->saisonParID($id_saison);
$acteur_saison = $selecteur->selectionActeurs($saison);
$acteurs = $selecteur->acteurs();
$episodes = $selecteur->episodes();
$episodes_saison = $selecteur->selectionEpisodes($saison);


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
        <?php include "../pages/headerAdminSaison.php" ?>
    </header>
    <form name="modification-saison" action="./../pagesPrincipales/traitementSaison.php" method="post" style="background-color: aliceblue;">
        <input name="id" type="hidden" value="<?= $id_saison?>">
        <label name ="serie">Serie</label>
        <select name="serie" required>
        <?php 
            foreach($series as $serie){
                ?>
                <option value="<?= $serie->getIdSerie()?>" <?php if($serie->getIdSerie() == $saison->getIdSerie()){echo 'selected';} ?>>
                <?= $serie->getTitre() ?>
                </option>
                <?php
            }
        ?>
        </select>
        <label name="numero">Saison Numéro</label>
        <input name="numero" type="number" required value="<?= $saison->getNumero(); ?>">
        <label name="affiche">Affiche</label>
        <input name="affiche" type="text" value="<?= $saison->getAffiche(); ?>">
        <label name="episodes[]">Episodes</label>
        <select name="episodes[]" multiple>
        <?php 
            foreach($episodes as $episode){
                ?>
                <option value="<?= $episode->getIdEp()?>" <?php if(array_search($episode, $episodes_saison) !== false){echo 'selected';} ?>>
                <?= $episode->getTitre() ?>
                </option>
                <?php
            }
        ?>
        </select> 
        <label name="acteurs[]">Acteurs</label>
        <select name="acteurs[]" multiple>
        <?php
            foreach($acteurs as $acteur){
                ?>
                <option value="<?= $acteur->getId()?>" <?php if(array_search($acteur, $acteur_saison) !== false){echo 'selected';}?>>
                <?= $acteur->getNom() ?>
                </option>
                <?php
            }
        ?>
        </select>

        <button type="submit">Valider</button>
    </form>
    <footer>
        <?php include "../pages/footer.php" ?>
    </footer>
</body>
</html>