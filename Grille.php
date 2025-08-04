
<?php
class Grille {
    public $largeur;
    public $hauteur;
    public $matrix = null;
    public $voisins = null; 
    public $actuel = false; 


    public function __construct() {
        $this->largeur = false;
        $this->hauteur = false;
        $this->matrix = null;
    }

    public function mourir(): void {
    }

    public function naitre(): void {
    }

    public function estDansGrille(int $i, int $j): bool {
        return $i >= 0 && $i < $this->hauteur && $j >= 0 && $j < $this->largeur;
    }

    public function setXY(int $i, int $j, Cellule $cellule): void {
        if ($this->estDansGrille($i, $j)) {
            $this->matrix[$i][$j] = $cellule;
        }
    }

    public function getXY(int $i, int $j): ?Cellule {
        if ($this->estDansGrille($i, $j)) {
            return $this->matrix[$i][$j];
        }
        return null;
    }

    public function getLargeur(): int {
        return $this->largeur;
    }

    public function getHauteur(): int {
        return $this->hauteur;
    public function affecteVoisins(): void {
        for ($i = 0; $i < $this->hauteur; $i++) {
            for ($j = 0; $j < $this->largeur; $j++) {
                $cellule = $this->getXY($i, $j);
                if ($cellule !== null) {
                    $cellule->voisins = $this->getVoisins($i, $j);
                }
            }
        }
    }

    public function __toString(): string {
        $output = "";
        for ($i = 0; $i < $this->hauteur; $i++) {
            for ($j = 0; $j < $this->largeur; $j++) {
                $cellule = $this->getXY($i, $j);
                $output .= $cellule !== null && $cellule->estVivant() ? "O" : ".";
            }
            $output .= PHP_EOL;
        }
        return $output;
    }

    public function remplirAleatoire(int $taux): void {
        if ($taux < 0 || $taux > 100) {
            throw new InvalidArgumentException("Le taux doit être entre 0 et 100.");
        }

        for ($i = 0; $i < $this->hauteur; $i++) {
            for ($j = 0; $j < $this->largeur; $j++) {
                $cellule = new Cellule();
                if (rand(0, 100) < $taux) {
                    $cellule->naitre();
                }
                $this->setXY($i, $j, $cellule);
            }
        }
    }
    }
    public function getVoisins(int $x, int $y): array {
        $voisins = [];
        for ($i = $x - 1; $i <= $x + 1; $i++) {
            for ($j = $y - 1; $j <= $y + 1; $j++) {
                if ($this->estVoisin($i, $j, $x, $y)) {
                    $voisins[] = $this->getXY($i, $j);
                }
            }
        }
        return $voisins;
    }

    public function estVoisin(int $i, int $j, int $x, int $y): bool {
        if (!$this->estDansGrille($i, $j) || !$this->estDansGrille($x, $y)) {
            return false;
        }
        return abs($i - $x) <= 1 && abs($j - $y) <= 1 && !($i === $x && $j === $y);
    }
    public function updateCellState(): void {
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

       