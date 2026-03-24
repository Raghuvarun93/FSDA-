<?php
include 'db.php';

$title = $_POST['title'];
$desc = $_POST['description'];
$time = $_POST['event_time'];

$sql = "INSERT INTO events (title, description, event_time)
VALUES ('$title', '$desc', '$time')";

if($conn->query($sql)){
    echo "success";
}else{
    echo "error";
}
?>