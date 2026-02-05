<?php

//1.Recuperation du formulaire
$type = $_POST['type']??""; //??:: le champ n’existe pas ou n’a pas été envoyé => valeur par défaut ""
$nom = $_POST['nom']??"";
$prenom = $_POST['prenom']??"";
$raisonSociale = $_POST['raisonSociale']??"";
$siret = $_POST['siret']??"";
$email = $_POST['email']??"";
$telephone = $_POST['telephone']??"";


//2. Verif données valides

if($type!=="Particulier" && $type!=="Entreprise"){
    die("Erreur : type de patient invalide");
}

if (trim($email) ==="" ||trim($telephone) ==="") {
die("Erreur : email et téléphone sont obligatoires");
}


// 3 Vérifications selon le type
if ($type ==="Particulier") {
if (trim($nom) ==="" ||trim($prenom) ==="") {
die("Erreur : nom + prénom obligatoires pour un Particulier");
    }
}
if ($type ==="Entreprise") {
if (trim($raisonSociale) ==="" ||trim($siret) ==="") {
die("Erreur : raison sociale + siret obligatoires pour une Entreprise");
    }
}

//Charger le XML  faire test si ca fonctionne
$xml= simplexml_load_file("patients.xml");
if ($xml === false){
    die("Erreur : Impossible de lire le fichier patients.xml");
}

// Ajouter un nouveau patient
$newPatient = $xml->addChild("patient");
$newPatient->addAttribute("type",$type);


//Ajout des champs du patient
if($type ==="Particulier"){
    $newPatient->addChild("nom",htmlspecialchars($nom));
    $newPatient->addChild("prenom",htmlspecialchars($prenom));      
}else{
    $newPatient->addChild("raisonSociale",htmlspecialchars($raisonSociale));
    $newPatient->addChild("siret",htmlspecialchars($siret));      
}

$newPatient->addChild("email",htmlspecialchars($email));
$newPatient->addChild("telephone",htmlspecialchars($telephone));      


//Sauvegarder
$xml->asXML("patients.xml");

//Redirection vers la liste
header("Location:tp2_liste.php");
exit;
