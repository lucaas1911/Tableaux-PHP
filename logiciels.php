<?php
$logiciels = [
    ["nom" => "VS Code", "version" => 1, "licence" => "libre", "installe" => true, "support" => "Communauté"],
    ["nom" => "Windows 11", "version" => 11, "licence" => "propriétaire", "installe" => true],
    ["nom" => "Docker Desktop", "version" => 4, "licence" => "propriétaire", "installe" => true, "support" => "Payant"],
    ["nom" => "Firefox", "version" => 125, "licence" => "libre", "installe" => false]
];
echo "<table border='1'><tr><th>Nom</th><th>Version</th><th>Licence</th><th>Installé</th><th>Support</th></tr>";
$nbInstalles = 0; $libres = []; $versionMax = -1; $nomVersionMax = "";
foreach ($logiciels as $l) {
    if ($l["installe"]) { $nbInstalles++; }
    if ($l["licence"] === "libre") { $libres[] = $l["nom"]; }
    if ($l["version"] > $versionMax) { $versionMax = $l["version"]; $nomVersionMax = $l["nom"]; }
    $supp = array_key_exists("support", $l) ? $l["support"] : "Aucun";
    $ins = $l["installe"] ? "OUI" : "NON";
    echo "<tr><td>{$l["nom"]}</td><td>{$l["version"]}</td><td>{$l["licence"]}</td><td>$ins</td><td>$supp</td></tr>";
}
echo "</table><br>";
echo "Logiciels installés : $nbInstalles<br>";
echo "Logiciels libres : " . implode(", ", $libres) . "<br>";
echo "Version max : $nomVersionMax (v$versionMax)<br>";

