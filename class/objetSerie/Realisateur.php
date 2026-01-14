<?php

namespace objetSerie;

class Realisateur
{
    //attributs
    private $id_real;
    private $nom_real;
    private $photo_real;
    
    //getters / setters
    public function getId()
    {
        return $this->id_real;
    }
    public function setID($id)
    {
        $this->id_real = $id;
    }

    public function getNom()
    {
        return $this->nom_real;
    }
    public function setNom($newNom)
    {
        $this->nom_real = $newNom;
    }

    public function getPhoto()
    {
        return $this->photo_real;
    }
    public function setPhoto($newPhoto)
    {
        $this->photo_real = $newPhoto;
    }

}
?>