<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Event Dashboard</title>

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

.nav-links a{
    text-decoration:none;
    margin-left:20px;
    color:#333;
    font-weight:600;
}

.nav-links a:hover{
    color:#667eea;
}

.container{
    width:90%;
    margin:40px auto;
}

.welcome-card{
    background:white;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.welcome-card h1{
    margin-bottom:10px;
    color:#333;
}

.welcome-card p{
    color:#666;
    font-size:18px;
}

.cards{
    display:flex;
    justify-content:center;
    gap:25px;
    margin-top:35px;
    flex-wrap:wrap;
}

.card{
    width:280px;
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.card h3{
    margin-bottom:15px;
    color:#333;
}

.card p{
    margin-bottom:20px;
    color:#666;
}

.btn{
    display:inline-block;
    padding:12px 20px;
    background:#667eea;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

.btn:hover{
    background:#5a67d8;
}

.footer{
    text-align:center;
    margin-top:40px;
    color:white;
    font-size:15px;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
🎓 Student Event Portal
</div>

<div class="nav-links">
<a href="dashboard.php">Home</a>
<a href="events.php">Events</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

<div class="welcome-card">

<h1>
Welcome, <?php echo $_SESSION['name']; ?> 👋
</h1>

<p>
Manage your events, profile, and event registrations from one place.
</p>

</div>

<!-- First Row -->

<div class="cards">

<div class="card">
<h3>📅 Events</h3>

<p>
Browse all available events and workshops.
</p>

<a href="events.php" class="btn">
View Events
</a>

</div>

<div class="card">
<h3>👤 Profile</h3>

<p>
Update your account details anytime.
</p>

<a href="profile.php" class="btn">
Manage Profile
</a>

</div>

<div class="card">
<h3>🚪 Logout</h3>

<p>
Securely sign out of your account.
</p>

<a href="logout.php" class="btn">
Logout
</a>

</div>

</div>

<!-- Second Row -->

<div class="cards">

<div class="card">
<h3>➕ Add Event</h3>

<p>
Create and manage student events.
</p>

<a href="add_event.php" class="btn">
Add Event
</a>

</div>

</div>

<div class="footer">
Student Event Management Portal © 2026
</div>

</div>

</body>
</html>