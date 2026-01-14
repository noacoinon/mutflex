<?php

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['id']))
{
    $id = $_POST['id'];

    $sql = new \BD\Selecteur();
    $saison = $sql->saisonParId($id);

    \objet\TemplateSaison::renderAdmin($saison);
}
?>