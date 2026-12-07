<?php
include "konekcija.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmovi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <nav>
<a href="index.php">Početna</a>
<a href="filmovi.php">Filmovi</a>
<a href="galerija.php">Galerija</a>
<a href="faq.php">FAQ</a>
</nav>
<section>
 <h2>Dodaj film</h2>
<form method="POST">
<input type="text" name="naziv" placeholder="Naziv">
<input type="text" name="zanr" placeholder="Žanr">
<input type="number" name="godina" placeholder="Godina">
<button name="dodaj">Dodaj</button>
</form>
</section>
<?php
if(isset($_POST['dodaj'])){
    $naziv = $_POST['naziv'];
    $zanr = $_POST['zanr'];
    $godina = $_POST['godina'];

    mysqli_query($conn,"INSERT INTO filmovi(naziv,zanr,godina) VALUES('$naziv','$zanr','$godina')");
}
?>
<section>
<h2>Pretraga</h2>
<form method="GET">
<input type="text" name="search">
<button>Traži</button>
</form>
</section>
<?php
if(isset($_GET['search'])){
    $s = $_GET['search'];
    $rez = mysqli_query($conn,"SELECT * FROM filmovi WHERE naziv LIKE '%$s%'");

    while($row = mysqli_fetch_assoc($rez)){
        echo $row['naziv']." - ".$row['zanr']." - ".$row['godina']."<br>";
    }
}
?>
<section>
<?php
echo "<table>";
echo "<tr><th>Naziv</th><th>Žanr</th><th>Godina</th></tr>";

$rez = mysqli_query($conn,"SELECT * FROM filmovi");

while($row = mysqli_fetch_assoc($rez)){
    echo "<tr>";
    echo "<td>".$row['naziv']."</td>";
    echo "<td>".$row['zanr']."</td>";
    echo "<td>".$row['godina']."</td>";
    echo "</tr>";
}

echo "</table>";
?>
</section>
<div class="traka">
    <p>Besplatni filmovi</p>
</div>
</body>
</html>