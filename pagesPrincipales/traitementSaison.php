<?php
if(isset($_POST['id']))
{
    $id_saison = $_POST['id'];
    $id_saison = htmlspecialchars($id_saison);
}
if(isset($_POST['numero']))
{
    $numero = $_POST['numero'];
    $numero = htmlspecialchars($numero);
}
if(isset($_POST['affiche']))
{
    $affiche = $_POST['affiche'];
    $affiche = htmlspecialchars($affiche);
}
if(isset($_POST['serie']))
{
    $id_serie = $_POST['serie'];
    $id_serie = htmlspecialchars($id_serie);
}
$episodes_trait = isset($_POST['episodes']) ? $_POST['episodes'] : [];
$acteurs_trait = isset($_POST['acteurs']) ? $_POST['acteurs'] : [];

$episodes=array();
$acteurs=array();

foreach($episodes_trait as $episode){
    array_push($episodes, htmlspecialchars($episode));
}

foreach($acteurs_trait as $acteur){
    array_push($acteurs, htmlspecialchars($acteur));
}

require "../class/Autoloader.php" ;
Autoloader::register();

$mod = new \BD\Modifieur();
$select = new \BD\Selecteur();

$saison = $select->saisonParId($id_saison);
$episodes_originel = $select->selectionEpisodes($saison);
$acteurs_originel = $select->selectionActeurs( $saison);

$mod->numSaison($id_saison, $numero);
$mod->afficheSaison($id_saison, $affiche);
$allEpisodes = $select->episodes();
$allActeurs = $select->acteurs();
$acteurs_originel_id = array();
foreach($acteurs_originel as $acteur){
    array_push($acteurs_originel_id,$acteur->getId());
}

foreach($allActeurs as $acteur){
    if (in_array($acteur->getId(), $acteurs_originel_id) && !in_array($acteur->getId(), $acteurs)) {
        $mod->supprimerActeurSaison($acteur->getId(), $id_saison);
    }
}

foreach($acteurs as $id){
    if (!in_array($id, $acteurs_originel_id)) {
        $mod->ajouterActeurSaison($id, $id_saison);
    }
}

foreach($episodes as $id){
    $mod->saisonEpisode($id_saison, $id);
}


$mod->serieSaison($id_serie, $id_saison);


$saison = $select->serieParId($id_saison);

\objet\TemplateSaison::renderAdmin($saison);


?>