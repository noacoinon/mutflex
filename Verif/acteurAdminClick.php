<?php

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['id']))
{
    $id = $_POST['id'];

    $sql = new \BD\Selecteur();
    $acteur = $sql->acteurParId($id);

    \objet\TemplateActeur::renderAdmin($acteur);
}
?>