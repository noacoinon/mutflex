<?php
if(isset($_POST['id']))
{
    $id_realisateur = $_POST['id'];
    $id_realisateur = htmlspecialchars($id_realisateur);
}
if(isset($_POST['nom']))
{
    $nom = $_POST['nom'];
    $nom = htmlspecialchars($nom);
}
if(isset($_POST['photo']))
{
    $photo = $_POST['photo'];
    $photo = htmlspecialchars($photo);
}

$episodes_trait = isset($_POST['episode']) ? $_POST['episode'] : [];

$episodes=array();

foreach($episodes_trait as $episode){
    array_push($episodes, htmlspecialchars($episode));
}

require "../class/Autoloader.php" ;
Autoloader::register();

$mod = new \BD\Modifieur();
$select = new \BD\Selecteur();

$realisateur = $select->realParId($id_realisateur);
$episodes_originel = $select->episodeParReal( $id_realisateur);

$mod->nomRealisateur($id_realisateur, $nom);
$mod->photoRealisateur($id_realisateur, $photo);
$allEpisodes = $select->episodes();
$episodes_originel_id = array();
foreach($episodes_originel as $episode){
    array_push($episodes_originel_id,$episode->getIdEp());
}

foreach($allEpisodes as $episode){
    if (in_array($episode->getIdEp(), $episodes_originel_id) && !in_array($episode->getIdEp(), $episodes)) {
        $mod->supprimerRealisateurEpisode($episode->getIdEp(), $id_realisateur);
    }
}

foreach($episodes as $id){
    if (!in_array($id, $episodes_originel_id)) {
        $mod->ajouterRealisateurEpisode($id, $id_realisateur );
    }
}


$realisateur = $select->realParId($id_realisateur);

\objet\TemplateRealisateur::renderAdmin($realisateur);


?>