<?php

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['id']))
{
    $id = $_POST['id'];

    $sql = new \BD\Selecteur();
    $serie = $sql->serieParId($id);

    \objet\TemplateSerie::renderAdmin($serie);
}
?>