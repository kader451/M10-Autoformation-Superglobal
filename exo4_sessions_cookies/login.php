<form method="post">
    Username: <input type="text" name="username">
    <button type="submit">Envoyer</button>
</form>

<?php
 session_start(); //On charge la session 

$_SESSION['username'] = $_POST['username']; 

echo "Bonjour " . htmlspecialchars($_SESSION['username']);

?>