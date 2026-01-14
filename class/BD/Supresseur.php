<?php
namespace BD;
class Suppresseur{
    private $pdo;

    public function deleteEpisode($id){
        //Suppression des relations entre l'episode et les realisateurs voulus
        $sql = "DELETE FROM Realisation WHERE (id_ep = :id_ep)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_ep', $id) ;
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        //suppression de l'Episode
        $sql = "DELETE FROM Episode WHERE (id_ep = :id_ep)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_ep', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function deleteSaison($id){
        //Suppression des relations entre la saison et les acteurs voulus
        $sql = "DELETE FROM Casting WHERE (id_saison = :id_saison)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_saison', $id) ;
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        // recup des titres des épisodes
        $sql = "SELECT * FROM Episode WHERE (id_saison = :id_saison)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_saison', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $episodes = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode");
        //suppression des Episodes
        foreach($episodes as $episode){
            $this->deleteEpisode($episode->getIdEp());
        }
        //suppression de la Saison
        $sql = "DELETE FROM Saison WHERE (id_saison = :id_saison)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_saison', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function deleteSerie($id){
        //Suppression des relations entre la serie et les tags voulus
        $sql = "DELETE FROM Series_Tag WHERE (id_serie = :id_serie)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_serie', $id) ;
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        // recup des titres des saisons
        $sql = "SELECT * FROM Saison WHERE (id_serie = :id_serie)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_serie', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        $saisons = $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison");
        //suppression des Saisons
        foreach($saisons as $saison){
            $this->deleteSaison($saison->getIdSaison());
        }
        //suppression de la serie
        $sql = "DELETE FROM Series WHERE (id_serie = :id_serie)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_serie', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function deleteTags($id){
        //supression des liens du Tag avec les Series
        //Suppression des relations entre le tags et les Series
        $sql = "DELETE FROM Series_Tag WHERE (id_tag = :id_tag)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_tag', $id) ;
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        //Suppression Tag
        $sql = "DELETE FROM Tag WHERE (id_tag = :id_tag)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_tag', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function deleteActeurs($id){
        //supression des liens de l'acteur avec les Saisons
        //Suppression des relations entre l'acteur et les saisons
        $sql = "DELETE FROM Casting WHERE (id_act = :id_act)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_act', $id) ;
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        //Suppression Acteur
        $sql = "DELETE FROM Acteur WHERE (id_act = :id_act)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_act', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
    }

    public function deleteRealisateurs($id){
        //Suppression des relations entre le Realisateur et les episodes
        $sql = "DELETE FROM Realisation WHERE (id_real = :id_real)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue('id_real', $id );
        $statement->execute() or die(var_dump($statement->errorInfo())) ;
        //Suppression Realisateur
        $sql = "DELETE FROM Acteur WHERE (id_real = :id_real)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id_real', $id);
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