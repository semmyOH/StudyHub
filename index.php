<?php

if (isset($_POST["Login"])) {
    
    $gebruikersnaam = $_POST["gebruikersnaam"];
    $wachtwoord = $_POST["wachtwoord"];

    echo "Gebruikersnaam: " . $gebruikersnaam . "<br>";
    echo "Wachtwoord: " . $wachtwoord;
}

?>

<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "post">
    <div>
        <label for = "gebruikersnaam">Gebruikersnaam:</label>
        <input type = "text" name = "gebruikersnaam" id = "gebruikersnaam" required>
    </div>
    <div>
        <label for = "wachtwoord">Wachtwoord:</label>
        <input type = "password" name = "wachtwoord" id = "wachtwoord" required>
    </div>
    <section style = "margin-left:2rem;">
        <button type = "submit" name = "Login">Login</button>
    </section>
</form>    