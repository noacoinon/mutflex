<?php

namespace objet ;

class TemplateSerie
{
    public static function render($serie)
    {?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Mutflex</title>
            <link rel="stylesheet" href="./../pages/main.css">
            <link rel="stylesheet" href="./../pages/global.css">
            <link rel="stylesheet" href="./../pages/series.css">
            
        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?> 
            </header>
            <div id="infos">
                <?php
                $sql = new \BD\Selecteur();
                $saisons = $sql->selectionSaison($serie);

                $tags = $sql->selectionTags($serie);
                if(!empty($saisons))
                {?>
                    <img src=<?php echo "'" . $saisons[0]->getAffiche() . "'" ;?>/>
                    <?php
                }
                else
                {?>
                    <img src="./../data/allocine.png"/>
                    <?php
                }?>
                <div id="infos-serie">
                    <h1>
                        <?php echo $serie->getTitre(); ?>
                    </h1>
                    <p>
                        <?php echo count($saisons) . "saison(s)" ?>
                    </p>
                    <p>
                        <?php
                        foreach($tags as $tag)
                        {
                            echo $tag->getNom() . " ";
                        }
                        ?>
                    </p>

                    <p id="synopsis">
                        <?= $serie->getSynopsis()?>
                    </p>
                    </div>
                </div>
                <div id="saisons">
                <?php
                    foreach($saisons as $saison)
                    {
                        ?>
                        <form method="post" action="./../Verif/saisonClick.php">
                            <input type="hidden" name="id" value='<?php echo $saison->getIdSaison() ?>'/>
                            <button type="submit">
                                <img src="<?php echo $saison->getAffiche() ?>"/>
                            </button>
                        </form>
                        <?php
                    }?>
                </div>

            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
        </body>
        </html>
        <?php
    }

    public static function renderAdmin($serie)
    {?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Mutflex</title>
            <link rel="stylesheet" href="./../pages/main.css">
            <link rel="stylesheet" href="./../pages/global.css">
            <link rel="stylesheet" href="./../pages/series.css">
            
        </head>
        <body>
            <header>
                <?php include "./../pages/headerAdminSerie.php" ?> 
            </header>
            <div id="infos">
                <?php
                $sql = new \BD\Selecteur();
                $saisons = $sql->selectionSaison($serie);

                $tags = $sql->selectionTags($serie);
                if(!empty($saisons))
                {?>
                    <img src=<?php echo "'" . $saisons[0]->getAffiche() . "'" ;?>/>
                    <?php
                }
                else
                {?>
                    <img src="./../data/allocine.png"/>
                    <?php
                }?>
                <form name="form-serie" action="./../pagesPrincipales/modificationSerie.php" method="post">
                    <button class="button-modif" type="submit">Modifier</button>
                    <input name="id" type="hidden" value="<?php echo $serie->getIdSerie(); ?>" />
                </form>
                <div id="infos-serie">
                    <h1>
                        <?php echo $serie->getTitre(); ?>
                    </h1>
                    <p>
                        <?php echo count($saisons) . "saison(s)" ?>
                    </p>
                    <p>
                        <?php
                        foreach($tags as $tag)
                        {
                            echo $tag->getNom() . " ";
                        }
                        ?>
                    </p>
                    <p id="synopsis">
                        <?= $serie->getSynopsis()?>
                    </p>
                    </div>
                </div>
                <div id="saisons">
                    <?php
                    foreach($saisons as $saison)
                    {
                        ?>
                        <form method="post" action="./../Verif/saisonAdminClick.php">
                            <input type="hidden" name="id" value='<?php echo $saison->getIdSaison() ?>'/>
                            <button type="submit">
                                <img src="<?php echo $saison->getAffiche() ?>"/>
                            </button>
                        </form>
                        <?php
                    }?>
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
