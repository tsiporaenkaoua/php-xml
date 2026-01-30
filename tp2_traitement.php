<?php

//1.Recuperation du formulaire
$nom = $_POST['nom'];
//echo "Nom : ".$nom;
var_dump($_POST);


//2. Verif données valides
if($nom == "") {
    echo "Le champ nom doit être rempli.";
    exit;
}

//Charger le XML  faire test si ca fonctionne
$xml= simplexml_load_file("patients.xml");
if ($xml === false){
    die("Erreur : Impossible de lire le fichier patients.xml");
}

// Ajouter un nouveau patient
$newPatient = $xml->addChild("patient");


//Ajout des champs du patient
$newPatient->addChild("nom",htmlspecialchars_decode($nom));
echo "Nouveau patient ajouté : " . $newPatient->nom;

//Sauvegarder
$xml->asXML("patients.xml");

//Redirection vers la liste
header("Location:tp2_liste.php");
exit;
