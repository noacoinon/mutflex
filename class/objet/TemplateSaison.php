<?php

namespace objet ;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class TemplateSaison
{
    public static function render($saison)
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
                <?php include "./../pages/saison.css" ?>
            </style>

        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <?php
                    $sql = new \BD\Selecteur();
                    $serie = $sql->serieParId($saison->getIdSerie());
                    $acteurs = $sql->selectionActeurs($saison);
                    $episodes = $sql->selectionEpisodes($saison)?>
                    <div id="saison">
                        <img src=<?= $saison->getAffiche()?>>
                        <div id="info_saison">
                            <h3><?= $serie->getTitre() ?></h3>
                            <h2><?= "Saison " . $saison->getNumero() ?></h2>
                            <h3><?= count($episodes) . " épisodes :"?></h3>

                            <ul>
                                <?php foreach($episodes as $episode){?>
                                    <li>
                                        <form method="post" action="./../Verif/episodeClick.php">
                                            <button type="submit">Episode <?= $episode->getNumero() ?> : <?= $episode->getTitre() ?></button>
                                            <input type="hidden" name="id" value="<?php echo $episode->getIdEp() ?>">
                                        </form>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <div id="acteurs">
                        <?php foreach($acteurs as $acteur)
                        {?>
                            <div class='acteur'>
                            <form method="post" action="./../Verif/acteurClick.php">
                                <button type="submit">
                                    <img src=<?= $acteur->getPhoto() ?>>
                                    <?= $acteur->getNom() ?>
                                </button>
                                <input name="id" type="hidden" value="<?php echo $acteur->getId() ?>"/>
                            </form>
                            </div>
                            <?php
                        }?>
                    </div> 
            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
        </body>
        </html>
        <?php
    }

    public static function renderAdmin($saison)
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
                <?php include "./../pages/saison.css" ?>
            </style>

        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminSerie.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <?php
                    $sql = new \BD\Selecteur();
                    $serie = $sql->serieParId($saison->getIdSerie());
                    $acteurs = $sql->selectionActeurs($saison);
                    $episodes = $sql->selectionEpisodes($saison)?>
                    <div id="saison">
                        <img src=<?= $saison->getAffiche()?>>
                        <form name="form-saison" action="./../pagesPrincipales/modificationSaison.php" method="post">
                            <button class="button-modif" type="submit">Modifier</button>
                            <input name="id" type="hidden" value="<?php echo $saison->getIdSaison(); ?>" />
                        </form>
                        <div id="info_saison">
                            <h3><?= $serie->getTitre() ?></h3>
                            <h2><?= "Saison " . $saison->getNumero() ?></h2>
                            <h3><?= count($episodes) . " épisodes :"?></h3>
                            
                            <ul>
                                <?php foreach($episodes as $episode){?>
                                    <li>
                                        <form method="post" action="./../Verif/episodeAdminClick.php">
                                            <button type="submit">Episode <?= $episode->getNumero() ?> : <?= $episode->getTitre() ?></button>
                                            <input type="hidden" name="id" value="<?php echo $episode->getIdEp() ?>">
                                        </form>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <div id="acteurs">
                        <?php foreach($acteurs as $acteur)
                        {?>
                            <div class='acteur'>
                            <form method="post" action="./../Verif/acteurAdminClick.php">
                                <button type="submit">
                                    <img src=<?= $acteur->getPhoto() ?>>
                                    <?= $acteur->getNom() ?>
                                </button>
                                <input name="id" type="hidden" value="<?php echo $acteur->getId() ?>"/>
                            </form>
                            </div>
                            <?php
                        }?>
                    </div> 
            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
        </body>
        </html>
        <?php
    }
}
?>