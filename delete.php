<?php
$id = $_GET['id'];
echo($id);
$conn = mysqli_connect("localhost","root","","school");
$stmt = mysqli_prepare($conn,"DELETE FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt,"s",$id);
if(mysqli_stmt_execute($stmt)){
    header("Location:index.php");
    exit;
}
else{
    echo("błąd");
}
?>