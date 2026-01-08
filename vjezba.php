<?php

    $automobili = [
        "marka" => "Audi",
        "model" => "A8L",
        "godiste" => 2019
    ];  
    
    echo "Prodajem automobil " . $automobili["marka"] . " " . $automobili["model"] . " proizveden " . $automobili["godiste"];
    echo "Prodajem automobil {$automobili['marka']} {$automobili['model']} proizveden {$automobili['godiste']}";


?>