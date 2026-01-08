<?php

    $osobe = [

        [
            "ime" => "Tomislav",
            "prezime" => "Nikolic",
            "godiste" => 1993
        ],

        [
            "ime" => "Jelena",
            "prezime" => "Nikolic",
            "godiste" => 1984
        ]

    ];

    echo $osobe[0]["ime"];

    $trenutna_godina = date("Y");
    echo $trenutna_godina;

    $tomislavGodine = $trenutna_godina - $osobe[0]["godiste"];
    echo $tomislavGodine;

    echo "Tomislav ima {$tomislavGodine} godine.";

?>