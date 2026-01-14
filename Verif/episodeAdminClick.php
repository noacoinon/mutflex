<?php

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['id']))
{
    $id = $_POST['id'];

    $sql = new \BD\Selecteur();
    $episode = $sql->episodeParId($id);
    \objet\TemplateEpisode::renderAdmin($episode);
}
?>