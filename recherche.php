$nomRecherche = "pc-sio-12";
$equipementTrouve = null;
foreach ($equipements as $equipement) {
    if ($equipement["nom"] === $nomRecherche) {
        $equipementTrouve = $equipement;
    }
}
if ($equipementTrouve !== null) {
    echo "Équipement trouvé : " . $equipementTrouve["type"];
} else {
    echo "Équipement introuvable";
}