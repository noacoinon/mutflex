<?php
namespace BD;
class Createur{
    private $pdo;

    public function createSeries($titre, $synopsis, $Tags){
        //creation de la serie
        $sql = "INSERT INTO Series (titre_serie, synopsis_serie) VALUES (:titre, :synopsis)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $titre);
        $statement->bindValue(':synopsis', $synopsis);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        //recup de l'id de la serie
        $sql = "SELECT * FROM Series WHERE (titre_serie LIKE :titre)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $titre);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $id_serie = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie")[0]->getIdSerie();
        //Creation des relations entre la serie et les tags voulus
        $sql = "INSERT INTO Series_Tag (id_serie, id_tag) VALUES (:id_serie, :id_tag)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindParam('id_serie', $id_serie) ;
        $statement->bindParam(':id_tag', $id_tag) ;
        foreach($Tags as $tag){
            $id_tag = $tag->getId;
            $statement->execute() or die(var_dump($statement->errorInfo())) ;
        }
    }

    public function createTags($nom){
        $sql = "INSERT INTO Tag (nom_tag) VALUES (:nom)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':nom', $nom);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function createSaison($serie, $num_saison, $affiche_saison, $acteurs){
        //recup id serie
        $sql = "SELECT * FROM Series WHERE (titre_serie LIKE :titre)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $serie);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $id_serie = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie")[0]->getIdSerie();
        //creation de la Saison
        $sql = "INSERT INTO Saison (id_serie, num_saison, affiche_saison) VALUES (:id, :num, :affiche)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_serie);
        $statement->bindValue(':num', $num_saison);
        $statement->bindValue(':affiche', $affiche_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        //recup de l'id de la Saison
        $sql = "SELECT id_saison, id_serie, num_saison, affiche_saison FROM Saison INNER JOIN Serie USING (id_serie) WHERE (titre_serie LIKE :titre AND num_saison = :num)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $serie);
        $statement->bindValue(':num', $num_saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $id_saison = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison")[0]->getIdSaison();
        //Creation des relations entre la Saison les Acteurs voulus
        $sql = "INSERT INTO Casting (id_saison, id_act) VALUES (:id_saison, :id_act)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindParam('id_saison', $id_saison) ;
        $statement->bindParam(':id_act', $id_act) ;
        foreach($acteurs as $acteur){
            $id_act = $acteur->getId;
            $statement->execute() or die(var_dump($statement->errorInfo())) ;
        }
    }

    public function createActeurs($nom, $photo){
        $sql = "INSERT INTO Acteur (nom_act, photo_act) VALUES (:nom, :photo)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':nom', $nom);
        $statement->bindValue(':photo', $photo);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function createEpisodes($serie, $saison, $num, $titre, $synopsis, $duree, $reals){
        //recup de l'id de la Saison
        $sql = "SELECT id_saison, id_serie, num_saison, affiche_saison FROM Saison INNER JOIN Serie USING (id_serie) WHERE (titre_serie LIKE :titre AND num_saison = :num)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $serie);
        $statement->bindValue(':num', $saison);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $id_saison = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison")[0]->getIdSaison();
        //creation de l'Episode
        $sql = "INSERT INTO Episode (id_saison, num_ep, titre_ep, synopsis_ep, duree) VALUES (:id, :num, :titre, :synopsis, :duree)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_saison);
        $statement->bindValue(':num', $num);
        $statement->bindValue(':titre', $titre);
        $statement->bindValue(':synopsis', $synopsis);
        $statement->bindValue(':duree', $duree);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        //recup de l'id de l'episode
        $sql = "SELECT id_ep, id_saison, num_ep, titre_ep, synopsis_ep, duree FROM Episode INNER JOIN Saison USING (id_saison) INNER JOIN Serie USING (id_serie) WHERE (titre_serie LIKE :titre AND num_saison = :num_saison AND num_ep = :num_ep)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':titre', $serie);
        $statement->bindValue(':num_saison', $saison);
        $statement->bindValue(':num_ep', $num);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $id_ep = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode")[0]->getIdEp();
        //Creation des relations entre l'episode les Realisateurs voulus
        $sql = "INSERT INTO Realisation (id_ep, id_real) VALUES (:id_ep, :id_real)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindParam('id_ep', $id_ep) ;
        $statement->bindParam(':id_real', $id_real) ;
        foreach($reals as $real){
            $id_real = $real->getId;
            $statement->execute() or die(var_dump($statement->errorInfo())) ;
        }
    }

    public function createRealisateurs($nom, $photo){
        $sql = "INSERT INTO Realisateur (nom_real, photo_real) VALUES (:nom, :photo)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':nom', $nom);
        $statement->bindValue(':photo', $photo);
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