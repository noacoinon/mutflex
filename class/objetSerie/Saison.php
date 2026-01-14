<?php

namespace objetSerie;

class Saison
{
    //attributs
    private $id_saison;
    private $id_serie;
    private $titre_saison;
    private $num_saison;
    private $affiche_saison;

    //getters / setters
    public function getIdSaison()
    {
        return $this->id_saison;
    }
    public function setIdSaison($id)
    {
        $this->id_saison = $id;
    }

    public function getIdSerie()
    {
        return $this->id_serie;
    }
    public function setIdSerie($id)
    {
        $this->id_serie = $id;
    }

    public function getTitre()
    {
        return $this->titre_saison;
    }
    public function setTitre($newTitre)
    {
        $this->titre_saison = $newTitre;
    }

    public function getNumero()
    {
        return $this->num_saison;
    }
    public function setNumero($newNumero)
    {
        $this->num_saison = $newNumero;
    }

    public function getAffiche()
    {
        return $this->affiche_saison;
    }
    public function setAffiche($newAffiche)
    {
        $this->affiche_saison = $newAffiche;
    }
}
?>