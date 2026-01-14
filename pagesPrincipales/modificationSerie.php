<?php
if(isset($_POST['id']))
{
    $id_serie = $_POST['id'];
    $id_serie = htmlspecialchars($id_serie);
}

require "../class/Autoloader.php" ;
Autoloader::register();

$selecteur = new \BD\Selecteur();
$serie = $selecteur->serieParID($id_serie);
$tags_serie = $selecteur->selectionTags($serie);
$tags = $selecteur->tags();
$saisons = $selecteur->saisons();
$saisons_serie = $selecteur->selectionSaison($serie);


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
    <form name="modification-serie" action="./../pagesPrincipales/traitementSerie.php" method="post" style="background-color: aliceblue;">
        <input name="id" type="hidden" value="<?= $id_serie ?>">
        <label name="titre">Titre</label>
        <input name="titre" type="text" required="true" value="<?= $serie->getTitre(); ?>">
        <label name="synopsis">Synopsis</label>
        <input name="synopsis" type="text" value="<?= $serie->getSynopsis(); ?>">
        <label name="tags[]">Tags</label>
        <select name="tags[]" multiple>
        <?php 
            foreach($tags as $tag){
                ?>
                <option value="<?= $tag->getId()?>" <?php if(array_search($tag, $tags_serie) !== false){echo 'selected';} ?>>
                <?= $tag->getNom() ?>
                </option>
                <?php
            }
        ?>
        </select> 
        <label name="saisons[]">Saisons</label>
        <select name="saisons[]" multiple>
        <?php
            foreach($saisons as $saison){
                ?>
                <option value="<?= $saison->getIdSaison()?>" <?php if(array_search($saison, $saisons_serie) !== false){echo 'selected';}?>>
                <?php 
                $serie = $selecteur->serieParId($saison->getIdSerie());
                echo $serie->getTitre() . " Saison " . $saison->getNumero();
                ?>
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