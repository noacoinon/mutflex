<?php

namespace objet ;

class TemplateRealisateur
{

    public static function render($realisateur)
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
                <?php include "./../pages/act_real.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <?php
                    $sql = new \BD\Selecteur();
                    $affiche = $realisateur->getPhoto();
                    $nom = $realisateur->getNom();
                    $series = $sql->serieParReal($realisateur->getId());
                ?>
                <div id="infos">
                    <img src=<?= $affiche ?>>
                    <p id="name"><?= $nom ?></p>
                </div>

            <?php if(!empty($series))
            { ?>
                <div id="Series">
                    <?php foreach($series as $serie){?>
                        <div id="serie">
                            <?php $saisons = $sql->selectionSaison($serie); ?>
                            <?php if(!empty($saisons))
                            {?>
                                <form method="post" action="./../Verif/serieClick.php">
                                    <button type="submit">
                                        <img src=<?= $saisons[0]->getAffiche() ?>>
                                        <p><?= $serie->getTitre() ?></p>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>"/>
                                </form>
                                <?php
                            }
                            else
                            {?>
                                <form method="post" action="./../Verif/SerieClick.php">
                                    <button type="submit">
                                        <img src=<?="image de base" ?>>
                                        <p><?= $serie->getTitre() ?></p>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>"/>
                                </form>
                                <?php
                            }?> 
                            
                        </div>
                    <?php
                    }?>
                </div>
                <?php
            }?>
            </div>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
            <script src="./../pages/main.js"></script>
        </body>
        </html>
        <?php
    }

    public static function renderAdmin($realisateur)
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
                <?php include "./../pages/act_real.css" ?>
            </style>
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminRealisateur.php" ?>
            </header>
            <div id="main-page" class="scroll">
                <?php
                    $sql = new \BD\Selecteur();
                    $affiche = $realisateur->getPhoto();
                    $nom = $realisateur->getNom();
                    $series = $sql->serieParReal($realisateur->getId());
                ?>
                <div id="infos">
                    <img src=<?= $affiche ?>>
                    <form name="form-realisateur" action="./../pagesPrincipales/modificationRealisateur.php" method="post">
                        <button class="button-modif" type="submit">Modifier</button>
                        <input name="id" type="hidden" value="<?php echo $realisateur->getId(); ?>" />
                    </form>
                    <p id="name"><?= $nom ?></p>

                </div>

            <?php if(!empty($series))
            { ?>
                <div id="Series">
                    <?php foreach($series as $serie){?>
                        <div id="serie">
                            <?php $saisons = $sql->selectionSaison($serie); ?>
                            <?php if(!empty($saisons))
                            {?>
                                <form method="post" action="./../Verif/serieAdminClick.php">
                                    <button type="submit">
                                        <img src=<?= $saisons[0]->getAffiche() ?>>
                                        <p><?= $serie->getTitre() ?></p>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>"/>
                                </form>
                                <?php
                            }
                            else
                            {?>
                                <form method="post" action="./../Verif/SerieAdminClick.php">
                                    <button type="submit">
                                        <img src=<?="image de base" ?>>
                                        <p><?= $serie->getTitre() ?></p>
                                    </button>
                                    <input type="hidden" name="id" value="<?php echo $serie->getIdSerie() ?>"/>
                                </form>
                                <?php
                            }?> 
                            
                        </div>
                    <?php
                    }?>
                </div>
                <?php
            }?>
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