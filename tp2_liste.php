<?php
$xml = simplexml_load_file("patients.xml");

if ($xml === false){
    die("Erreur : Erreur de lecture du fichier XML");
}
echo"<h1>Patients enregistrés</h1>";
echo'<a href="tp2_formulaire.php">Ajouter un autre patient</a><hr>';

foreach ($xml->patient as $p) {

    $type = (string)$p["type"];
    echo "<strong>Type :</strong> $type<br>";

    if (isset($p->nom)) {
        echo "<strong>Nom :</strong> " . (string)$p->nom . "<br>";
    }

    if (isset($p->prenom)) {
        echo "<strong>Prénom :</strong> " . (string)$p->prenom . "<br>";
    }

    if (isset($p->raisonSociale)) {
        echo "<strong>Raison sociale :</strong> " . (string)$p->raisonSociale . "<br>";
    }

    if (isset($p->siret)) {
        echo "<strong>SIRET :</strong> " . (string)$p->siret . "<br>";
    }

    echo "<strong>Email :</strong> " . (string)$p->email . "<br>";
    echo "<strong>Téléphone :</strong> " . (string)$p->telephone . "<br>";

    echo "<hr>";
}
?>


