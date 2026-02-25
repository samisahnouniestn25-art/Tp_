<?php
$personne = [
    "nom" => "SAMI",      
    "age" => 18,         
    "prix" => 49.99,     
    "statut" => true     
];
var_dump($personne); 
if (is_string($personne["nom"])) {
    echo "<br> Le nom est bien une chaîne de caractères.";
}
?>