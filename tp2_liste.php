<?php
$xml = simplexml_load_file("patients.xml");

if ($xml === false){
    die("Erreur : Erreur de lecture du fichier XML");
}

foreach ($xml->patient as $p){
    echo 'Patient :'.(string)$p->nom.'<br>';
}

