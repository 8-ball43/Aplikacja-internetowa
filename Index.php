<?php
$conn = mysqli_connect("localhost","root","","school");
if ($_SERVER["REQUEST_METHOD"] === "POST"){
  $name = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $date = $_POST['date_of_brith'];
  $stmt_0 = mysqli_prepare($conn,"INSERT INTO students(name,last_name,date_of_brith)VALUES(?,?,?)");
  mysqli_stmt_bind_param($stmt_0,"sss",$name,$lastname,$date);
  mysqli_stmt_execute($stmt_0);
    
}
?>
<!DOCTYPE html>
<html lang="Pl:pl">
 <head>
  <title>Mateusz Zawisza 3TC</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styl.css">
 </head>
 <body>
  <header>
    <h1>Szkoła</h1>
  </header>
  <main>
    <section class="block_a">
     <table border>
      <tr>
       <th>Imie</th>
       <th>Nazwisko</th>
       <th>Data Urodzenia</th>
      </tr>
      <?php
      $stmt_1 = mysqli_prepare($conn,"SELECT*FROM students GROUP BY last_name");
      mysqli_stmt_execute($stmt_1);
      $result = mysqli_stmt_get_result($stmt_1);
      while($row = mysqli_fetch_assoc($result)){
        echo("<tr><td>".$row['name']."</td><td>".$row['last_name']."</td><td>".$row['date_of_brith']."</td><td><button><a href='delete.php?id=".$row['id']."'>Usuń</a></button></td></tr>");
      }
      mysqli_close($conn);
      ?>
     </table>
    </section>
    <section class="block_b">
    <form action="index.php" method="post">
      <label>Podaj imie:</label><input type="text" name="firstname" required><br/>
      <label>Podaj nazwisko:</label><input type="text" name="lastname" required><br/>
      <label>Podaj date urodzenia:</label><input type="date" name="date_of_brith" required><br/>
      <button type="reset">Wyczyść</button><button type="submit">Dodaj</button>
    </form>
</section>  
  </main>
  <script src="script.js"></script>
</body>
</html>