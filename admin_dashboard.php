<?php
session_start();
include("db.php");

// Admin Login Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Total Students
$totalStudents = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM students")
)['total'];

// Total Complaints
$totalComplaints = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints")
)['total'];

// Pending Complaints
$pending = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='Pending'")
)['total'];

// In Progress
$progress = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='In Progress'")
)['total'];

// Resolved
$resolved = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='Resolved'")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f5f7fb;
}

.sidebar{

position:fixed;

left:0;

top:0;

width:250px;

height:100%;

background:#2c3e50;

padding-top:20px;

}

.sidebar h2{

text-align:center;

color:white;

margin-bottom:30px;

}

.sidebar a{

display:block;

color:white;

text-decoration:none;

padding:15px 25px;

transition:.3s;

}

.sidebar a:hover{

background:#3498db;

}

.main{

margin-left:250px;

padding:30px;

}

.header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:30px;

}

.header h1{

color:#2c3e50;

}

.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(220px,1fr));

gap:20px;

margin-bottom:40px;

}

.card{

background:white;

padding:25px;

border-radius:12px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

text-align:center;

}

.card h2{

font-size:40px;

margin:15px 0;

color:#3498db;

}

.card p{

font-size:18px;

}

table{

width:100%;

border-collapse:collapse;

background:white;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}

table th{

background:#3498db;

color:white;

padding:15px;

}

table td{

padding:12px;

border-bottom:1px solid #ddd;

text-align:center;

}

</style>

</head>

<body>

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="admin_dashboard.php">Dashboard</a>

<a href="student.php">Students</a>

<a href="manage_complaint.php">Manage Complaints</a>

<a href="reports.php">Reports</a>

<a href="admin_setting.php">Settings</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<div class="header">

<h1>Student Complaint Management System</h1>

<h3>Welcome Admin</h3>

</div>

<div class="cards">

<div class="card">

<p>Total Students</p>

<h2><?php echo $totalStudents; ?></h2>

</div>

<div class="card">

<p>Total Complaints</p>

<h2><?php echo $totalComplaints; ?></h2>

</div>

<div class="card">

<p>Pending</p>

<h2><?php echo $pending; ?></h2>

</div>

<div class="card">

<p>In Progress</p>

<h2><?php echo $progress; ?></h2>

</div>

<div class="card">

<p>Resolved</p>

<h2><?php echo $resolved; ?></h2>

</div>

</div>

<h2>Recent Complaints</h2>

<br>

<table>

<tr>

<th>ID</th>

<th>Student</th>

<th>Department</th>

<th>Subject</th>

<th>Status</th>

</tr>

<?php

$query=mysqli_query($conn,"
SELECT *
FROM complaints
ORDER BY id DESC
LIMIT 10");

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>
</html>