<?php

namespace objet ;



class TemplateEpisode
{

    public static function render($episode)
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
                <?php include "./../pages/realisateur.css" ?>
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
                    $saison = $sql->saisonParId($episode->getIdSaison());
                    $serie = $sql->serieParId($saison->getIdSerie());
                    $realisateurs = $sql->selectionRealisateurs($episode);
                ?>
                    <div id="episode">
                        <div id="info_episode">
                            <h3><?= $serie->getTitre() ?></h3>
                            <h3><?= "Saison " . $saison->getNumero() ?></h3>
                            <h2><?= "Episode ". $episode->getNumero() . " : " . $episode->getTitre() ?></h2>
                            <h3><?= $episode->getDuree() . " min"?></h3>
                            <p><?= $episode->getSynopsis()?></p>
                        </div>
                    </div>

                    <div id="realisateurs">
                        <?php foreach($realisateurs as $real)
                        {?>
                            <div class=realisateur>
                                <form method="post" action="./../Verif/realisateurClick.php">
                                    <button type="submit">
                                        <img src=<?= $real->getPhoto() ?>>
                                        <?= $real->getNom() ?>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $real->getId() ?>"/>
                                </form>
                            </div>
                            <?php
                        }?>
                    </div>
            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderAdmin($episode)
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
                <?php include "./../pages/realisateur.css" ?>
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
                    $saison = $sql->saisonParId($episode->getIdSaison());
                    $serie = $sql->serieParId($saison->getIdSerie());
                    $realisateurs = $sql->selectionRealisateurs($episode);
                ?>
                    <div id="episode">
                        <div id="info_episode">
                            <h3><?= $serie->getTitre() ?></h3>
                            <h3><?= "Saison " . $saison->getNumero() ?></h3>
                            <h2><?= "Episode ". $episode->getNumero() . " : " . $episode->getTitre() ?></h2>
                            <h3><?= $episode->getDuree() . " min"?></h3>
                            <p><?= $episode->getSynopsis()?></p>
                            <form name="form-Episode" action="./../pagesPrincipales/modificationEpisode.php" method="post">
                                <button class="button-modif" type="submit">Modifier</button>
                                <input name="id" type="hidden" value="<?php echo $episode->getIdEp(); ?>" />
                            </form>
                        </div>
                    </div>
                    <div id="realisateurs">
                        <?php foreach($realisateurs as $real){?>
                            <div class=realisateur>
                                <form method="post" action="./../Verif/realisateurAdminClick.php">
                                    <button type="submit">
                                        <img src=<?= $real->getPhoto() ?>>
                                        <?= $real->getNom() ?>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $real->getId() ?>"/>
                                </form>
                            </div>
                            <?php
                        }?>
                    </div>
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