
<form method="post" action="profil.php">
  username:  <input type="text" name="username">
  email: <input type="email" name="email">
  password: <input type="password" name="password">
  <button type="submit">Envoyer</button>
</form>


<?php
session_start();

if(empty ($_POST['username'])){
    echo"username is missing or not valid!";
}

if(empty ($_POST['email'])){
    echo"Email is missing or not valid!";
}

if(empty ($_POST['password'])){
    echo"Password is missing or not valid!";
}elseif(strlen ($_POST['password']) < 8){
    echo"8 caracters minimum!";
}



$_SESSION['username'] = $_POST['username'];
$_SESSION['email'] = $_POST['email'];

setcookie("last_visit", date("d/m/Y H:i"), time() + 3600);

echo "Voici le nom: " . htmlspecialchars ($_SESSION['username']) . "<br>";
echo "Voici le mail: " . htmlspecialchars(( $_SESSION['email'])) . "<br>";
echo "Derniere visite: " . htmlspecialchars($_COOKIE['last_visit']?? "première visit");
?>