<form method="post">
    Username: <input type="text" name="username">
    <button type="submit">Envoyer</button>
</form>

<?php
session_start();

// On écrase à chaque fois la session avec la valeur du formulaire
$_SESSION['username'] = $_POST['username'];

setcookie("last_visit", date("d/m/Y H:i"), time() + 3600);

// On affiche toujours la session
echo "Bonjour " . htmlspecialchars($_SESSION['username']) . " . Derniere visite: " . ($_COOKIE['last_visit']);


?>