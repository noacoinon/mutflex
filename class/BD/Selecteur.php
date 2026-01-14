<?php
namespace BD;
class Selecteur{
    private $pdo;

    public function selectionSeries(){
        $sql = "SELECT * FROM Serie";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie");
    }

    public function selectionTags($serie){
        $sql = "SELECT id_tag, nom_tag FROM Serie INNER JOIN Serie_Tag USING (id_serie) INNER JOIN Tag USING (id_tag) WHERE (id_serie = :id) ORDER BY nom_tag";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $serie->getIdSerie());
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Tag");
    }

    public function selectionSaison($serie){
        $sql ="SELECT id_saison, id_serie, num_saison, affiche_saison FROM Serie INNER JOIN Saison USING (id_serie) WHERE (id_serie = :id) ORDER BY num_saison";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $serie->getIdSerie());
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison");
    }

    public function selectionActeurs($saison){
        $sql ="SELECT id_act, nom_act, photo_act FROM Saison INNER JOIN Casting USING (id_saison) INNER JOIN Acteur USING (id_act) WHERE (id_saison = :id) ORDER BY nom_act";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $saison->getIdSaison());
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Acteur");
    }

    public function selectionEpisodes($saison){
        $sql ="SELECT id_ep, id_saison, num_ep, titre_ep, synopsis_ep, duree FROM Saison INNER JOIN Episode USING (id_saison) WHERE (id_saison = :id) ORDER BY num_ep";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $saison->getIdSaison());
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode");
    }

    public function selectionRealisateurs($episode){
        $sql ="SELECT id_real, nom_real, photo_real FROM Episode INNER JOIN Realisation USING (id_ep) INNER JOIN Realisateur USING (id_real) WHERE (id_ep = :id) ORDER BY nom_real";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $episode->getIdEp());
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Realisateur");
    }

    public function realisateurs(){
        $sql ="SELECT * FROM Realisateur";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Realisateur");
    }

    public function acteurs(){
        $sql ="SELECT * FROM Acteur";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Acteur");
    }

    public function tags(){
        $sql ="SELECT * FROM Tag";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Tag");
    }

    public function saisons(){
        $sql ="SELECT * FROM Saison";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison");
    }

    public function episodes(){
        $sql ="SELECT * FROM Episode";
        $statement = $this->pdo->prepare($sql);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode");
    }

    public function serieParTag($id_tag){
        $sql = "SELECT DISTINCT id_serie, titre_serie, synopsis_serie FROM Tag INNER JOIN Serie_Tag USING (id_tag) INNER JOIN Serie USING (id_serie) WHERE (id_tag = :id) ORDER BY titre_serie";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_tag);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie");
    }

    public function serieParReal($id_real){
        $sql = "SELECT DISTINCT id_serie, titre_serie, synopsis_serie FROM Realisateur INNER JOIN Realisation USING (id_real) INNER JOIN Episode USING (id_ep) INNER JOIN Saison USING (id_saison) INNER JOIN Serie USING (id_serie) WHERE (id_real = :id) ORDER BY titre_serie" ;
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie");
    }

    public function serieParActeur($id_act){
        $sql = "SELECT DISTINCT id_serie, titre_serie, synopsis_serie FROM Acteur INNER JOIN Casting USING (id_act) INNER JOIN Saison USING (id_saison) INNER JOIN Serie USING (id_serie) WHERE (id_act = :id) ORDER BY titre_serie";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_act);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie");
    }

    public function saisonParActeur($id_act){
        $sql = "SELECT DISTINCT id_saison, id_serie, num_saison, affiche_saison FROM Acteur INNER JOIN Casting USING (id_act) INNER JOIN Saison USING (id_saison) INNER JOIN Serie USING (id_serie) WHERE (id_act = :id) ORDER BY titre_serie";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_act);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\saison");
    }

    public function episodeParReal($id_real){
        $sql = "SELECT DISTINCT id_ep, id_saison, num_ep, titre_ep, synopsis_ep, duree FROM Realisateur INNER JOIN Realisation USING (id_real) INNER JOIN Episode USING (id_ep) INNER JOIN Saison USING (id_saison) INNER JOIN Serie USING (id_serie) WHERE (id_real = :id) ORDER BY titre_serie" ;
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id_real);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode");
    }


    public function serieParId($id){
        $sql = "SELECT * FROM Serie WHERE (id_serie = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Serie")[0];
    }

    public function saisonParId($id){
        $sql = "SELECT * FROM Saison WHERE (id_saison = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Saison")[0];
    }

    public function episodeParId($id){
        $sql = "SELECT * FROM Episode WHERE (id_ep = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Episode")[0];
    }

    public function realParId($id){
        $sql = "SELECT * FROM Realisateur WHERE (id_real = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Realisateur")[0];
    }

    public function acteurParId($id){
        $sql = "SELECT * FROM Acteur WHERE (id_act = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Acteur")[0];
    }

    public function tagParId($id){
        $sql = "SELECT * FROM Tag WHERE (id_tag = :id)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id);
        $statement->execute() or die((var_dump($statement->errorInfo())));
        return $statement->fetchAll(\PDO::FETCH_CLASS, "\objetSerie\Tag")[0];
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