<?php

include 'db/connection.php';

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    mysqli_query($conn,
    "DELETE FROM events WHERE id='$id'");

    header("Location: events.php");
    exit();
}

?>