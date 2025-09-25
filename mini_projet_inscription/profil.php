<p>Purée ca ne veut pas s'afficher </p>
<?php
session_start();

$username = $_SESSION['username'];
$email = $_SESSION['email'];
$last = $_COOKIE['last_visit'];

echo "Nom : " . htmlspecialchars($username) . "<br>";
echo "Email : " . htmlspecialchars($email) . "<br>";
echo "Dernière visite : " . htmlspecialchars($last);
?>

<form method="post">
<button type="submit" name="logout" value="1">Déconnexion</button>
</form>