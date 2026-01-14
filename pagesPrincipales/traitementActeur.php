<?php
if(isset($_POST['id']))
{
    $id_acteur = $_POST['id'];
    $id_acteur = htmlspecialchars($id_acteur);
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

$saisons_trait = isset($_POST['saison']) ? $_POST['saison'] : [];

$saisons=array();

foreach($saisons_trait as $saison){
    array_push($saisons, htmlspecialchars($saison));
}

require "../class/Autoloader.php" ;
Autoloader::register();

$mod = new \BD\Modifieur();
$select = new \BD\Selecteur();

$acteur = $select->acteurParId($id_acteur);
$saisons_originel = $select->saisonParActeur($id_acteur);

$mod->nomActeur($id_acteur, $nom);
$mod->photoActeur($id_acteur, $photo);
$allSaisons = $select->saisons();
$saisons_originel_id = array();
foreach($saisons_originel as $saison){
    array_push($saisons_originel_id,$saison->getIdSaison());
}

foreach($allSaisons as $saison){
    if (in_array($saison->getIdSaison(), $saisons_originel_id) && !in_array($saison->getIdSaison(), $saisons)) {
        $mod->supprimerActeurSaison($id_acteur, $saison->getIdSaison());
    }
}

foreach($saisons as $id){
    if (!in_array($id, $saisons_originel_id)) {
        $mod->ajouterActeurSaison($id_acteur, $id);
    }
}


$acteur = $select->acteurParId($id_acteur);

\objet\TemplateActeur::renderAdmin($acteur);


?>