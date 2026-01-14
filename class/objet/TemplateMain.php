<?php
namespace objet ;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
class TemplateMain
{
    public static array $series;

    
    public static function renderRealisateur()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <a href="#" onclick="beforePoster(); return false;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $realisateurs = $sql->Realisateurs();
                ?>
                <?php foreach($realisateurs as $realisateur): ?>
                    <form action="../Verif/realisateurClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $realisateur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($realisateur))
                                {?>
                                    <img src=<?= $realisateur->getPhoto()?>>
                                    <p><?= $realisateur->getNom()?></p>
                                    <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $realisateur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }
    public static function renderActeur()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerActeur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $resultat = $sql->Acteurs();
                ?>
                <?php foreach($resultat as $acteur): 
                    ?>
                    <form action="../Verif/acteurClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $acteur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($acteur))
                                {?>
                                <img src=<?= $acteur->getPhoto()?>>
                                <p><?= $acteur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $acteur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }
    public static function renderSerie()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $resultat = $sql->selectionSeries();
                ?>
                <?php foreach($resultat as $serie): 
                    $saisons = $sql->selectionSaison($serie)?>
                    <form action="../Verif/serieClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($saisons))
                                {?>
                                <img src=<?= $saisons[0]->getAffiche()?>>
                                <p><?= $serie->getTitre() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="./../data/allocine.png">
                                    <p><?= $serie->getTitre() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderAdminSerie()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $resultat = $sql->selectionSeries();
                ?>
                <?php foreach($resultat as $serie): 
                    $saisons = $sql->selectionSaison($serie)?>
                    <form action="../Verif/serieAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($saisons))
                                {?>
                                <img src=<?= $saisons[0]->getAffiche()?>>
                                <p><?= $serie->getTitre() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="./../data/allocine.png">
                                    <p><?= $serie->getTitre() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderAdminActeur()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminActeur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $resultat = $sql->Acteurs();
                ?>
                <?php foreach($resultat as $acteur):
                    ?>
                    <form action="../Verif/acteurAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $acteur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($acteur))
                                {?>
                                <img src=<?= $acteur->getPhoto()?>>
                                <p><?= $acteur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $acteur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderAdminRealisateur()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                $sql = new \BD\Selecteur();
                $resultat = $sql->Realisateurs();
                ?>
                <?php foreach($resultat as $realisateur): 
                    ?>
                    <form action="../Verif/realisateurAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $realisateur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($realisateur))
                                {?>
                                <img src=<?= $realisateur->getPhoto()?>>
                                <p><?= $realisateur->getNom()?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $realisateur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }
    
    public static function renderRechercheSerie($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                    $sql = new \BD\Selecteur();
                    $resultat = $sql->selectionSeries();
                ?>
                <?php foreach($array as $serie): 
                    $saisons = $sql->selectionSaison($serie)?>
                    <form action="../Verif/serieClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($saisons))
                                {?>
                                <img src=<?= $saisons[0]->getAffiche()?>>
                                <p><?= $serie->getTitre() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?= $serie->getTitre() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderRechercheActeur($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerActeur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php foreach($array as $acteur):?>
                    <form action="../Verif/acteurClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $acteur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($acteur))
                                {?>
                                <img src=<?= $acteur->getPhoto()?>>
                                <p><?= $acteur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $acteur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderRechercheRealisateur($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php foreach($array as $realisateur): ?>
                    <form action="../Verif/realisateurClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $realisateur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($realisateur))
                                {?>
                                <img src=<?= $realisateur->getPhoto()?>>
                                <p><?= $realisateur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $realisateur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderRechercheAdminSerie($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                    $sql = new \BD\Selecteur();
                    $resultat = $sql->selectionSeries();
                ?>
                <?php foreach($array as $serie): 
                    $saisons = $sql->selectionSaison($serie)?>
                    <form action="../Verif/serieAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($saisons))
                                {?>
                                <img src=<?= $saisons[0]->getAffiche()?>>
                                <p><?= $serie->getTitre() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="./../allocine.png">
                                    <p><?= $serie->getTitre() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderRechercheAdminActeur($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminActeur.php" ?>
            </header>
            <div id="main-page" class="scroll">
            <a href="#" onclick="beforePoster(); return false;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                    $sql = new \BD\Selecteur();
                    $resultat = $sql->Acteurs();
                ?>
                <?php foreach($array as $acteur): 
                    ?>
                    <form action="../Verif/acteurAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $acteur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($acteur))
                                {?>
                                <img src=<?= $acteur->getPhoto()?>>
                                <p><?= $acteur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $acteur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderRechercheAdminRealisateur($array)
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>MutFlex</title>
            <style>
                <?php include "./../pages/global.css" ?>
                <?php include "./../pages/main.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <a href="#" onclick="beforePoster(); return false;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg></a>
                <?php
                    $sql = new \BD\Selecteur();
                    $resultat = $sql->Realisateurs();
                ?>
                <?php foreach($array as $realisateur): 
                    ?>
                    <form action="../Verif/realisateurAdminClick.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $realisateur->getId() ?>">
                        <button type="submit">
                            <div class="vignettes">
                                <?php if(!empty($realisateur))
                                {?>
                                <img src=<?= $realisateur->getPhoto()?>>
                                <p><?= $realisateur->getNom() ?></p>
                                <?php
                                }
                                else
                                {?>
                                    <img src="ajouter image">
                                    <p><?php $realisateur->getNom() ?></p>
                                    <?php
                                }?>
                            </div>
                        </button> 
                    </form>
                <?php endforeach; ?>
                <a href="#" onclick="nextPoster(); return false;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Arrow / Arrow_Circle_Right"> <path id="Vector" d="M13 15L16 12M16 12L13 9M16 12H8M21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                </a>
            </div>
            <div id="tags">

            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }
}
?>