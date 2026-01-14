<?php
if(isset($_POST['id']))
{
    $id_episode= $_POST['id'];
    $id_episode = htmlspecialchars($id_episode);
}

require "../class/Autoloader.php" ;
Autoloader::register();

$selecteur = new \BD\Selecteur();
$saisons = $selecteur->saisons();
$episode = $selecteur->episodeParID($id_episode);
$realisateur_episode = $selecteur->selectionRealisateurs($episode);
$realisateurs = $selecteur->realisateurs();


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
        <?php include "../pages/headerAdminSerie.php" ?>
    </header>
    <form name="modification-episode" action="./../pagesPrincipales/traitementEpisode.php" method="post" style="background-color: aliceblue;">
        <input name="id" type="hidden" value="<?= $id_episode?>">
        <label name ="saison">Saison</label>
        <select name="saison" required>
        <?php 
            foreach($saisons as $saison){
                ?>
                <option value="<?= $saison->getIdSaison()?>" <?php if($saison->getIdSaison() == $episode->getIdSaison()){echo 'selected';} ?>>
                <?php 
                $serie = $selecteur->serieParId($saison->getIdSerie());
                echo $serie->getTitre() . " Saison " . $saison->getNumero();
                ?>
                </option>
                <?php
            }
        ?>
        </select>
        <label name="numero">Episode Numéro</label>
        <input name="numero" type="number" required value="<?= $episode->getNumero(); ?>">
        <label name="synopsis">Synopsis</label>
        <input name="synopsis" type="text" value="<?= $episode->getSynopsis(); ?>">
        <label name="duree">Duree</label>
        <input name="duree" type="number" value="<?= $episode->getDuree()?>">
        <label name="realisateurs[]">Realisateurs</label>
        <select name="realisateurs[]" multiple>
        <?php
            foreach($realisateurs as $realisateur){
                ?>
                <option value="<?= $realisateur->getId()?>" <?php if(array_search($realisateur, $realisateur_episode) !== false){echo 'selected';}?>>
                <?= $realisateur->getNom() ?>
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