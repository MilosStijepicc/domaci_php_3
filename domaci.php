<?php

    $naslov_sajta = "Postani programer";
    $navigacija = [
        
        "Glavna" => "home.php",
        "O nama" => "about_us.php",
        "Kontakt" => "contact.php"

    ];
    $trenutna_godina = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?php echo $naslov_sajta ?> </title>
</head>
<body>

    <h1><?php echo $naslov_sajta; ?> </h1>
    <nav>
    <a href="<?php echo $navigacija['Glavna']; ?>"><?php echo 'Glavna'; ?></a>
    <a href="<?php echo $navigacija['O nama']; ?>"><?php echo 'O nama'; ?></a>
    <a href="<?php echo $navigacija['Kontakt']; ?>"><?php echo 'Kontakt'; ?></a>
</nav>

    <footer>
        <p>Copyright ©Mojsajt <?php echo $trenutna_godina; ?> </p>
    </footer>

</body>
</html>