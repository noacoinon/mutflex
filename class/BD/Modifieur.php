<?php
namespace BD;
class Modifieur{
    private $pdo;

    public function titreSerie($id_serie, $titre){
        $sql = "UPDATE Serie SET titre_serie = :titre WHERE id_serie = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":titre",$titre);
        $statement->bindValue(":id", $id_serie);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function synopsisSerie($id_serie, $synopsis){
        $sql = "UPDATE Serie SET synopsis_serie = :synopsis WHERE id_serie = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":synopsis",$synopsis);
        $statement->bindValue(":id", $id_serie);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function serieSaison($id_serie, $id_saison){
        $sql = "UPDATE Saison SET id_serie = :serie WHERE id_saison = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":serie",$id_serie);
        $statement->bindValue(":id", $id_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function numSaison($id_saison, $num){
        $sql = "UPDATE Saison SET num_saison = :num WHERE id_saison = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":num",$num);
        $statement->bindValue(":id", $id_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function afficheSaison($id_saison, $affiche){
        $sql = "UPDATE Saison SET affiche_saison = :affiche WHERE id_saison = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":affiche",$affiche);
        $statement->bindValue(":id", $id_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function saisonEpisode($id_saison, $id_episode){
        $sql = "UPDATE Episode SET id_saison = :saison WHERE id_ep = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":saison",$id_saison);
        $statement->bindValue(":id", $id_episode);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function numEpisode($id_ep, $num){
        $sql = "UPDATE Episode SET num_ep = :num WHERE id_ep = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":num",$num);
        $statement->bindValue(":id", $id_ep);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function titreEpisode($id_ep, $titre){
        $sql = "UPDATE Episode SET titre_ep = :titre WHERE id_ep = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":titre",$titre);
        $statement->bindValue(":id", $id_ep);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function synopsisEpisode($id_ep, $synopsis){
        $sql = "UPDATE Episode SET synopsis_ep = :synopsis WHERE id_ep = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":synopsis",$synopsis);
        $statement->bindValue(":id", $id_ep);
        $statement->execute() or die((var_dump($statement->errorInfo())));

    }

    public function dureeEpisode($id_ep, $duree){
        $sql = "UPDATE Episode SET duree = :duree WHERE id_ep = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":duree",$duree);
        $statement->bindValue(":id", $id_ep);
        $statement->execute() or die((var_dump($statement->errorInfo())));

    }

    public function nomTag($id_tag, $nom_tag){
        $sql = "UPDATE Tag SET nom_tag = :nom WHERE id_tag = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":nom",$nom_tag);
        $statement->bindValue(":id", $id_tag);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function nomActeur($id_act, $nom){
        $sql = "UPDATE Acteur SET nom_act = :nom WHERE id_act = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":nom",$nom);
        $statement->bindValue(":id", $id_act);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function photoActeur($id_act, $photo){
        $sql = "UPDATE Acteur SET photo_act = :photo WHERE id_act = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":photo",$photo);
        $statement->bindValue(":id", $id_act);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function nomRealisateur($id_real, $nom){
        $sql = "UPDATE Realisateur SET nom_real = :nom WHERE (id_real = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":nom",$nom);
        $statement->bindValue(":id", $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function photoRealisateur($id_real, $photo){
        $sql = "UPDATE Realisateur SET photo_real = :photo WHERE (id_real = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":photo",$photo);
        $statement->bindValue(":id", $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function ajouterTagSerie($id_tag, $id_serie){
        $sql = "INSERT INTO Serie_Tag (id_serie, id_tag) VALUES (:id_serie, :id_tag)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":id_serie",$id_serie);
        $statement->bindValue(":id_tag", $id_tag);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function supprimerTagSerie($id_tag, $id_serie){
        $sql = "DELETE FROM Serie_Tag WHERE (id_tag = :id_tag AND id_serie = :id_serie)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":id_serie",$id_serie);
        $statement->bindValue(":id_tag", $id_tag);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function ajouterActeurSaison($id_acteur, $id_saison){
        $sql = "INSERT INTO Casting (id_saison, id_act) VALUES (:saison, :acteur)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":acteur",$id_acteur);
        $statement->bindValue(":saison", $id_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function supprimerActeurSaison($id_acteur, $id_saison){
        $sql = "DELETE FROM Casting WHERE (id_act = :acteur AND id_saison = :saison)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":acteur",$id_acteur);
        $statement->bindValue(":saison", $id_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function ajouterRealisateurEpisode($id_ep, $id_real){
        $sql = "INSERT INTO Realisation (id_ep, id_real) VALUES (:id_ep, :id_real)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":id_ep",$id_ep);
        $statement->bindValue(":id_real", $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function supprimerRealisateurEpisode($id_ep, $id_real){
        $sql = "DELETE FROM Realisation WHERE (id_ep = :id_ep AND id_real = :id_real)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(":id_ep",$id_ep);
        $statement->bindValue(":id_real", $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function __construct(){
        //information de la BD
        $db_name = 'ncoinon'; $db_host = 'localhost'; $db_port = '3306';
        // information d'authentification
        $db_user = 'root'; $db_pwd = 'Overborne99?!';

        //Connexion
        try{
        $dsn = 'mysql:dbname=' . $db_name . ';host=' . $db_host . ';port=' . $db_port;
        $pdo = new \PDO($dsn, $db_user, $db_pwd);
        } catch (\Exception $ex){ ?>
            <!-- Affichage des informations liées à l'erreur-->
            <div style="color: red">
            <b>!!! ERREUR DE CONNEXION !!!</b><br>
            Code : <?= $ex->getCode() ?><br>
            Message : <?= $ex->getMessage() ?>
            </div><?php
            // Arrêt de l'exécution du script PHP
            die("-> Exécution stoppée <-") ;
        }
        $this->pdo = $pdo;
    }
}