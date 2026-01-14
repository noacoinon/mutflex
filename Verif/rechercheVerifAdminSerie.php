<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "../class/Autoloader.php" ;
Autoloader::register();

if($_POST['recherche'] != "")
{
    $recherche = $_POST['recherche'];
    $recherche = htmlspecialchars($recherche);
}
else
{
    header("Location: ../pagesPrincipales/indexAdmin.php");
}
?>

<?php
    if($_POST['recherche'] != "")
    {
        $sql = new \BD\Selecteur();
        $resultats = $sql->selectionSeries();
        $resultatFiltre;
        $stringArray = str_split(strtolower($recherche));
        $arrayResult = array();
        foreach($resultats as $resultat)
        {
            $resultatArray = str_split(strtolower($resultat->getTitre()));
            $flag = true;
            foreach($stringArray as $lettre)
            {
                if(!in_array($lettre, $resultatArray))
                {
                    $flag = false;
                }
            }
            if($flag == true)
            {
                array_push($arrayResult, $resultat);
            }
        }
        \objet\TemplateMain::renderRechercheAdminSerie($arrayResult);
    }
    
    
?>