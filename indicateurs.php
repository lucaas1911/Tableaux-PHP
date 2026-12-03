<?php
$equipements = [
    ["nom" => "srv-web-01", "type" => "serveur", "memoireGo" => 16, "actif" => true],
    ["nom" => "pc-sio-12", "type" => "poste", "memoireGo" => 8, "actif" => true],
    ["nom" => "sw-etage-02", "type" => "commutateur", "memoireGo" => 2, "actif" => false],
    ["nom" => "srv-bdd-01", "type" => "serveur", "memoireGo" => 32, "actif" => true]
];
$nombreEquipements = 0; $nombreActifs = 0; $memoireTotale = 0; $memoireMaximale = 0; $nomMemoireMaximale = "";
foreach ($equipements as $e) {
    $nombreEquipements++;
    if ($e["actif"]) { $nombreActifs++; }
    $memoireTotale += $e["memoireGo"];
    if ($e["memoireGo"] > $memoireMaximale) {
        $memoireMaximale = $e["memoireGo"];
        $nomMemoireMaximale = $e["nom"];
    }
}
echo "Total équipements : $nombreEquipements<br>";
echo "Actifs : $nombreActifs<br>";
echo "Mémoire totale : $memoireTotale Go<br>";
echo "Mémoire max : $memoireMaximale Go ($nomMemoireMaximale)<br>";

