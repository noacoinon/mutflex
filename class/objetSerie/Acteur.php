<?php

namespace objetSerie;

class Acteur
{
    //attributs
    private $id_act;
    private $nom_act;
    private $photo_act;

    //getters / setters
    public function getId()
    {
        return $this->id_act;
    }
    public function setID($id)
    {
        $this->id_act = $id;
    }

    public function getNom()
    {
        return $this->nom_act;
    }
    public function setNom($newNom)
    {
        $this->nom_act = $newNom;
    }

    public function getPhoto()
    {
        return $this->photo_act;
    }
    public function setPhoto($newPhoto)
    {
        $this->photo_act = $newPhoto;
    }
}
?>