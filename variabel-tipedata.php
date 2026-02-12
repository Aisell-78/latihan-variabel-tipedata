<?php

$tipeData = [
    "eka",
    20,
    85.5,
    [
        "makananFavorit" => [ "nasi goreng", "mie ayam"],
        "WarnaFavorit" => [ "merah", "hijau", "biru"],
        "filmFavorit" => [
            "action" => [
                "FIlm action 1",
                "FIlm action 2",
                "FIlm action 3"
            ],
            "comedy" => [
                "FIlm comedy 1",
                "FIlm comedy 2",
                "FIlm comedy 3"
            ],
            "documentary" => [
                "Documentary A",
                "Documentary B"
            ]
        ],
    ]
    
];
echo "<pre>";
$tipeData[4][2] = "Jingga";
$tipeData[2] =  (float)90;
echo "Makanan Paling disuka $tipeData[0] adalah:<br>";
echo $tipeData[3]["makananFavorit"][0] . "<br>";

echo "Film Favorit $tipeData[0] adalah:<br>";
echo "<ul><li>";
//var_dump ($tipeData[3]["filmFavorit"]["action"]);
$filmaction = implode(', ', $tipeData[3]["filmFavorit"]["action"]);
echo $filmaction;
$tipeData[3]["filmFavorit"]["comedy"][2]= "Agak Laen";
echo "<li>".$tipeData[3]["filmFavorit"]["comedy"][2] . "</ul><br>";

echo "<br><hr><br>";
var_dump($tipeData);
echo "<pre>";
