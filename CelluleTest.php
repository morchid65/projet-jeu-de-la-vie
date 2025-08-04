<?php
require_once 'Cellule.php';

function afficheEtat(Cellule $c) {
    echo "Actuel : " . ($c->estVivant() ? "vivant" : "mort") . "<br>";
    echo "Affichage : $c<br><br>";
}

// Test 1 – naitre(), mourir() et basculer()
echo "Début Test 1<br>";
$c = new Cellule();
$c->naitre();
$c->basculer();
afficheEtat($c); // attendu : vivant / ✗

$c->mourir();
$c->basculer();
afficheEtat($c); // attendu : mort / -
echo "Fin Test 1<br>";

// Test 2 – setVoisins() et getVoisins()
echo "Début Test 2<br>";
$v1 = new Cellule();
$v2 = new Cellule();
$cellule = new Cellule();

$cellule->setVoisins([$v1, $v2]);
echo "Nombre de voisins : " . count($cellule->getVoisins()) . "<br>"; // attendu : 2
echo "Fin Test 2<br>";

// Test 3 – Affichage des cellules
echo "Début Test 3<br>";
$c1 = new Cellule();
$c2 = new Cellule();

$c1->naitre();
$c1->basculer();

$c2->mourir();
$c2->basculer();

echo "Cellule 1 : $c1<br>"; // attendu : ✗
echo "Cellule 2 : $c2<br>"; // attendu : -
echo "Fin Test 3<br>";

// Test 4 – Calcul de l'état futur
echo "Début Test 4<br>";
$centre = new Cellule();
$v1 = new Cellule();
$v2 = new Cellule();

$centre->naitre(); 
$centre->basculer(); // centre vivant
$v1->naitre(); 
$v1->basculer(); // 1 seul voisin vivant
$v2->mourir(); 
$v2->basculer();

$centre->setVoisins([$v1, $v2]);
$centre->calculeEtatFutur();
$centre->basculer();
afficheEtat($centre); // attendu : mort / -

$c = new Cellule();
$v1 = new Cellule();
$v1->naitre(); 
$v1->basculer();
$v2 = new Cellule(); 
$v2->naitre(); 
$v2->basculer();
$v3 = new Cellule(); 
$v3->naitre(); 
$v3->basculer();

$c->setVoisins([$v1, $v2, $v3]);
$c->calculeEtatFutur();
$c->basculer();
afficheEtat($c); // attendu : vivant / ✗
echo "Fin Test 4<br>";
?>
