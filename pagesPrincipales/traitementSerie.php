<?php
if(isset($_POST['id']))
{
    $id_serie = $_POST['id'];
    $id_serie = htmlspecialchars($id_serie);
}
if(isset($_POST['titre']))
{
    $titre_serie = $_POST['titre'];
    $titre_serie = htmlspecialchars($titre_serie);
}
if(isset($_POST['synopsis']))
{
    $synopsis_serie = $_POST['synopsis'];
    $synopsis_serie = htmlspecialchars($synopsis_serie);
}
$tags_trait = isset($_POST['tags']) ? $_POST['tags'] : [];
$saisons_trait = isset($_POST['saisons']) ? $_POST['saisons'] : [];

$tags=array();
$saisons=array();

foreach($tags_trait as $tag){
    array_push($tags, htmlspecialchars($tag));
}

foreach($saisons_trait as $saison){
    array_push($saisons, htmlspecialchars($saison));
}

require "../class/Autoloader.php" ;
Autoloader::register();

$mod = new \BD\Modifieur();
$select = new \BD\Selecteur();

$serie = $select->serieParId($id_serie);
$tags_originel = $select->selectionTags($serie);
$saisons_originel = $select->selectionSaison( $serie);

$mod->titreSerie($id_serie, $titre_serie);
$mod->synopsisSerie($id_serie, $synopsis_serie);
$allTags = $select->tags();
$allSaisons = $select->saisons();
$tags_originel_id = array();
foreach($tags_originel as $tag){
    array_push($tags_originel_id,$tag->getId());
}

foreach($allTags as $tag){
    if (in_array($tag->getId(), $tags_originel_id) && !in_array($tag->getId(), $tags)) {
        $mod->supprimerTagSerie($tag->getId(), $id_serie);
    }
}

foreach($tags as $id){
    if (!in_array($id, $tags_originel_id)) {
        $mod->ajouterTagSerie($id, $id_serie);
    }
}

foreach($saisons as $id){
    $mod->serieSaison($id_serie, $id);
}

$serie = $select->serieParId($id_serie);

\objet\TemplateSerie::renderAdmin($serie);


?>