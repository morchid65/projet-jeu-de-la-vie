<?php
class Cellule {
    private $actuel;
    private $futur;
    private $voisins = null;

    public function __construct() {
        $this->actuel = false;
        $this->futur = false;
        $this->voisins = null;
    }

    public function estVivant() {
        return $this->actuel;
    }

    public function setVoisins($voisins) {
        $this->voisins = $voisins;
    }

    public function getVoisins() {
        return $this->voisins;
    }

    public function naitre() {
        $this->futur = true;
    }

    public function mourir() {
        $this->futur = false;
    }

    public function basculer() {
        $this->actuel = $this->futur;
    }

    public function __toString() {
        return $this->actuel ? '✗' : '-';
    }

    public function calculeEtatFutur() {
        if ($this->voisins === null) {
            return;
        }

        $vivants = 0;
        foreach ($this->voisins as $voisin) {
            if ($voisin->estVivant()) {
                $vivants++;
            }
        }

        if ($this->actuel) {
            if ($vivants < 2 || $vivants > 3) {
                $this->mourir();
            } else {
                $this->naitre();
            }
        } else {
            if ($vivants === 3) {
                $this->naitre();
            } else {
                $this->mourir();
            }
        }
    }
}