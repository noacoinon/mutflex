<?php

namespace objetSerie;

class Serie
{
    //attributs
    private $titre_serie;
    private $id_serie;
    private $synopsis_serie;

    //getters / setters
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
        return $this->titre_serie;
    }
    public function setTitre($newTitre)
    {
        $this->titre_serie = $newTitre;
    }

    public function getSynopsis()
    {
        return $this->synopsis_serie;
    }
    public function setSynopsis($newSynopsis)
    {
        $this->synopsis_serie = $newSynopsis;
    }

}
?>