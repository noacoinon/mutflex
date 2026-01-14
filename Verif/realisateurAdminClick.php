<?php

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['id']))
{
    $id = $_POST['id'];

    $sql = new \BD\Selecteur();
    $realisateur = $sql->realParId($id);

    \objet\TemplateRealisateur::renderAdmin($realisateur);
}
?>