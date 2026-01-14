<?php

namespace objetSerie;

class Tag
{
    //attributs
    private $id_tag;
    private $nom_tag;

    //getters / setters
    public function getId()
    {
        return $this->id_tag;
    }
    public function setId($id)
    {
        $this->id_tag = $id;
    }

    public function getNom()
    {
        return $this->nom_tag;
    }
    public function setNom($newNom)
    {
        $this->nom_tag = $newNom;
    }

    //methode create sql
    public function createSql(){
        return 'INSERT INTO Tag (name) VALUES (:name)';
    }

}