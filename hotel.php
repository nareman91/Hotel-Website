<?php
$link = mysqli_connect("localhost", "root", "", "fourseason");
if ($link ) {
    echo"Connection Successful";
}
else{
    echo"Error ";
}
$name= $_POST["name"];
$Checkin= $_POST["Check-in"];
$Checkout= $_POST["Check-out"];
$number= $_POST["number"];
$numberofpeople= $_POST["numberofpeople"];
$email= $_POST["email"];
$comment= $_POST["comment"];
$sql = "INSERT INTO data VALUES ('$name', '$Checkin','$Checkout' , '$number', '$numberofpeople', '$email', '$comment')";
if (mysqli_query($link, $sql)) {
    echo "<p>data stored</p>";
} else {
    echo "Error " ;
}
mysqli_close($link);




?>