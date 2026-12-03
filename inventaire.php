<?php
$equipements = [
    [
        "nom" => "srv-web-01",
        "type" => "serveur",
        "memoireGo" => 16,
        "actif" => true
    ],
    [
        "nom" => "pc-sio-12",
        "type" => "poste",
        "memoireGo" => 8,
        "actif" => true
    ],
    [
        "nom" => "sw-etage-02",
        "type" => "commutateur",
        "memoireGo" => 2,
        "actif" => false
    ]
];
echo $equipements[1]["nom"];