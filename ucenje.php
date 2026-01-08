<?php

    $osobe = [

        "Toma" => [
            "prezime" => "Nikolic",
            "godine" => 29,
            "programer" => true,
            "pravo_ime" => "Tomislav"
        ],

        "Petar" => [
            "prezime" => "Jovanovic",
            "godine" => 34,
            "programer" => false,
            "pravo_ime" => "Petar",
            "jmbg" => 1212007392421
        ],

    ];

    echo $osobe["Toma"]["prezime"];

    echo $osobe["Petar"]["jmbg"];

    $osobe ["Jelena"] = [
        "prezime" => "Tomasevic",
        "godine" => 23,
        "programer" => false,
        "pravo_ime" => "Jelena"
    ];

    echo " Ja se zovem {$osobe['Jelena']['pravo_ime']} a prezivam se {$osobe['Jelena']['prezime']}";

    $prezimena = array_column($osobe, 'prezime');
    foreach($prezimena as $p){
        echo $p;
    }
?>