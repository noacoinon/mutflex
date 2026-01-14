<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "../class/Autoloader.php" ;
Autoloader::register();

if(isset($_POST['username']))
{
    $username = $_POST['username'];
    $username = htmlspecialchars($username);
}
if(isset($_POST['password']))
{
    $password = $_POST['password'];
    $password = htmlspecialchars($password);
}
?>

<?php
if(empty($_POST['username']) && empty($_POST['password']))
{
    objet\TemplateLogin::render("Veuillez remplir les zones de texte", $_POST['username'], $_POST['password']);
}
elseif(empty($_POST['username']))
{
    objet\TemplateLogin::render("Veuillez inserer un username", $_POST['username'], $_POST['password']);
}
elseif(empty($_POST['password']))
{
    objet\TemplateLogin::render("Veuillez inserer un password", $_POST['username'], $_POST['password']);
}
else
{
    if($_POST['username'] == "admin" && $_POST['password'] =="1234")
    {
        objet\TemplateMain::renderAdminSerie();
    }
    else
    {
        objet\TemplateLogin::render("Mauvais username / password", $_POST['username'], $_POST['password']); 
    }
}
?>
