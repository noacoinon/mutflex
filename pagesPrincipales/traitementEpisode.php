<?php
if(isset($_POST['id']))
{
    $id_episode = $_POST['id'];
    $id_episode = htmlspecialchars($id_episode);
}
if(isset($_POST['numero']))
{
    $numero = $_POST['numero'];
    $numero = htmlspecialchars($numero);
}
if(isset($_POST['synopsis']))
{
    $synopsis = $_POST['synopsis'];
    $synopsis = htmlspecialchars($synopsis);
}
if(isset($_POST['duree']))
{
    $duree = $_POST['duree'];
    $duree = htmlspecialchars($duree);
}
if(isset($_POST['saison']))
{
    $id_saison = $_POST['saison'];
    $id_saison = htmlspecialchars($id_saison);
}
$realisateurs_trait = isset($_POST['realisateurs']) ? $_POST['realisateurs'] : [];

$realisateurs=array();

foreach($realisateurs_trait as $realisateur){
    array_push($realisateurs, htmlspecialchars($realisateur));
}

require "../class/Autoloader.php" ;
Autoloader::register();

$mod = new \BD\Modifieur();
$select = new \BD\Selecteur();

$episode = $select->episodeParId($id_episode);
$realisateurs_originel = $select->selectionRealisateurs( $episode);

$mod->numEpisode($id_episode, $numero);
$mod->synopsisEpisode($id_episode, $synopsis);
$mod->dureeEpisode($id_episode, $duree);
$allRealisateurs = $select->realisateurs();
$realisateurs_originel_id = array();
foreach($realisateurs_originel as $realisateur){
    array_push($realisateurs_originel_id,$realisateur->getId());
}

foreach($allRealisateurs as $realisateur){
    if (in_array($realisateur->getId(), $realisateurs_originel_id) && !in_array($realisateur->getId(), $realisateurs)) {
        $mod->supprimerRealisateurEpisode($realisateur->getId(), $id_episode);
    }
}

foreach($realisateurs as $id){
    if (!in_array($id, $realisateurs_originel_id)) {
        $mod->ajouterRealisateurEpisode($id, $id_episode);
    }
}


$mod->saisonEpisode($id_saison, $id_episode);


$episode = $select->episodeParId($id_episode);

\objet\TemplateEpisode::renderAdmin($episode);


?>