<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
<title>Events</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
}

.navbar{
    background:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.logo{
    font-size:24px;
    font-weight:bold;
    color:#667eea;
}

.navbar a{
    text-decoration:none;
    margin-left:20px;
    color:#333;
    font-weight:bold;
}

.navbar a:hover{
    color:#667eea;
}

.container{
    width:90%;
    margin:40px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

h1{
    margin-bottom:20px;
    color:#333;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#667eea;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f5f5f5;
}

.delete-btn{
    background:red;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}

.delete-btn:hover{
    background:darkred;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
🎓 Student Portal
</div>

<div>
<a href="dashboard.php">Home</a>
<a href="profile.php">Profile</a>
<a href="add_event.php">Add Event</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

<div class="card">

<h1>📅 Available Events</h1>

<table>

<tr>
<th>ID</th>
<th>Event Name</th>
<th>Description</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['event_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['event_date']; ?></td>

<td>

<a
href="delete_event.php?id=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this event?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>