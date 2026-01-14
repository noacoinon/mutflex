<?php

namespace objetSerie;

class Episode
{
    //attributs
    private $id_ep;
    private $id_saison;
    private $num_ep;
    private $titre_ep;
    private $synopsis_ep;
    private $duree;

    //getters / setters
    public function getTitre()
    {
        return $this->titre_ep;
    }
    public function setTitre($newTitre)
    {
        $this->titre_ep = $newTitre;
    }

    public function getIdEp()
    {
        return $this->id_ep;
    }
    public function setIdEp($id)
    {
        $this->id_ep = $id;
    }

    public function getIdSaison()
    {
        return $this->id_saison;
    }
    public function setIdSaison($id)
    {
        $this->id_saison = $id;
    }

    public function getNumero()
    {
        return $this->num_ep;
    }
    public function setNumero($num)
    {
        $this->num_ep = $num;
    }

    public function getSynopsis()
    {
        return $this->synopsis_ep;
    }
    public function setSynopsis($newSynopsis)
    {
        $this->syonpsis_ep = $newSynopsis;
    }

    public function getDuree()
    {
        return $this->duree;
    }
    public function setDuree($newDuree)
    {
        $this->duree = $newDuree;
    }
}
?>