<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="a.css">
    <title>Document</title>
</head>
<body>
<div class="banner">
    Alona Kotelnykova
</div>
<div class="article">Miau</div>
    <main> <form>
<p> podaj login</p>
<input type='text' name='login'>
<p>podaj hasło</p>
<input type='text' name='haslo'>
<input type='submit' value='wyslij'>
</form>
        <?php
if(isset($_GET['login']) && ($_GET['haslo'])){
$con = mysqli_connect('localhost','root','','poczta');
$q1 = "SELECT imie, haslobezsha from wiadomosci WHERE imie='".$_GET['login']."' && haslobezsha='".$_GET['haslo']."'";
$wynik1=$con->query($q1);
$row1=$wynik1->fetch_array();
if (!isset($row1)){
    echo("zly login");
}
else {
    echo("jestes zalogowany");
} }
 ?>
<br>
Zadanie 2 Dodawanie uzytkownika
<form>
<p> podaj haslo z haszowaniem</p>
<input type='text' name='haslo1'>
<p>podaj hasło</p>
<input type='text' name='haslo2'>
<input type='submit' value='wyslij'>
</form>
<?php
if(isset($_GET['haslo1']) && ($_GET['haslo2'])){
    echo('Dane są dodane');
$con = mysqli_connect('localhost','root','','poczta');
$q1 = "INSERT INTO `wiadomosci` (`id`, `imie`, `haslo`, `haslobezsha`) VALUES ('', '', SHA1('".$_GET['haslo1']."'), '".$_GET['haslo2']."')";
$con ->query($q1);}
?>
    </main>    
</body>
</html>