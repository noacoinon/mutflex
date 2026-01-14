<?php
require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['titre_serie']))
{
    $titre_serie = $_POST['titre_serie'];
    $titre_serie = htmlspecialchars($titre_serie);
}
if(isset($_POST['sysnopsis_serie']))
{
    $sysnopsis_serie = $_POST['sysnopsis_serie'];
    $sysnopsis_serie = htmlspecialchars($sysnopsis_serie);
}
if(isset($_POST['tags']))
{
    $tags = $_POST['tags'];
    $tags = htmlspecialchars($tags);
}
?>

<?php
$msg = "";
if(!empty($titre_serie))
{
    if(!empty($sysnopsis_serie))
    {
        if(!empty($tags))
        {
            //ajouter
        }
    }
}
if(empty($titre_serie))
{
    $msg += "-Ajouter un titre !\n";
}
if(empty($tags))
{
    $msg += "-Ajouter un/des tag(s) !\n";
}
if(empty($sysnopsis_serie))
{
    $msg += "-Ajouter un synopsis !";
}
?>