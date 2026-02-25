<?php
// 1. Déclaration des variables avec leurs types respectifs
$prenom = "Sami";    // Type: string (chaîne de caractères) [cite: 23]
$age = 18;           // Type: int (entier) [cite: 24]
$taille = 1.85;      // Type: float (nombre décimal) [cite: 25]
$valide = true;      // Type: bool (booléen) [cite: 26]

// 2. Affichage des variables sur une seule ligne avec echo [cite: 28]
echo "Nom: $prenom, Age: $age, Taille: $taille, Validé: $valide <br>";

// 3. Utilisation de var_dump() pour analyser les types et valeurs [cite: 29]
var_dump($prenom, $age, $taille, $valide);
?>