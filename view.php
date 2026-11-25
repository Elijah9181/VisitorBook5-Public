<?php
session_start();
$conn = new mysqli("localhost", "root", "", "registration");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// DELETE LOGIC
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM visitors WHERE id='$id'");
    header("Location: view.php");
    exit();
}

$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM visitors WHERE first_name LIKE '%$search%' OR second_name LIKE '%$search%' OR occupation LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM visitors ORDER BY id DESC";
}
$result = $conn->query($sql);

$total = $conn->query("SELECT COUNT(*) as c FROM visitors")->fetch_assoc()['c'];
$checkedin = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE status='Checked In'")->fetch_assoc()['c'];
$checkedout = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE status != 'Checked In'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html>
<head>
<title>VisitorBook - Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:Arial; background:#e0f2f7; margin:0;}
.header{background:#1a2a4a; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;}
.header b{font-size:20px;}
.header a{background:#ff5a5a; color:white; padding:8px 15px; border-radius:6px; text-decoration:none; font-size:14px;}
.container{max-width:1000px; margin:20px auto; padding:0 15px;}
.cards{display:flex; gap:15px; margin-bottom:20px;}
.card{background:white; flex:1; padding:20px; border-radius:12px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.card h2{margin:5px 0; font-size:28px; color:#1a2a4a;}
.card p{margin:0; color:#888; font-size:13px;}
.search-box{display:flex; gap:10px; margin-bottom:15px;}
.search-box input{flex:1; padding:12px; border:1px solid #ddd; border-radius:8px;}
.search-box button{background:#1a2a4a; color:white; border:none; padding:12px 20px; border-radius:8px;}
.register{background:#00bfa6; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; display:inline-block; margin-bottom:15px; font-weight:bold;}
table{width:100%; background:white; border-collapse:collapse; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
th{background:#1a2a4a; color:white; padding:12px; text-align:left; font-size:13px;}
td{padding:12px; border-bottom:1px solid #eee; font-size:14px;}
.edit-btn{background:#ffaa00; color:white; padding:6px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:bold;}
.del-btn{background:#ff5a5a; color:white; padding:6px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:bold;}
</style>
</head>
<body>

<div class="header"><b>VisitorBook</b><a href="logout.php">Logout</a></div>

<div class="container">
  <h2>Welcome, Emmanuel! 👋</h2>
  <p>Visitor Management Dashboard</p>

  <div class="cards">
    <div class="card"><p>TOTAL VISITORS</p><h2><?php echo $total; ?></h2></div>
    <div class="card"><p>CHECKED IN</p><h2 style="color:green;"><?php echo $checkedin; ?></h2></div>
    <div class="card"><p>CHECKED OUT</p><h2 style="color:#ff5a5a;"><?php echo $checkedout; ?></h2></div>
  </div>

  <a class="register" href="home.html">+ Register New Visitor</a>

  <form class="search-box" method="GET">
    <input type="text" name="search" placeholder="Search by name or occupation..." value="<?php echo $search; ?>">
    <button type="submit">Search</button>
  </form>

  <table>
    <tr><th>Full Name</th><th>Nationality</th><th>Gender</th><th>Occupation</th><th>Arrival</th><th>Status</th><th>Action</th></tr>
    <?php if($result->num_rows > 0){ while($row = $result->fetch_assoc()){ ?>
    <tr>
      <td><b><?php echo $row['first_name']." ".$row['second_name']; ?></b></td>
      <td><?php echo $row['nationality']; ?></td>
      <td><?php echo $row['gender']; ?></td>
      <td><?php echo $row['occupation']; ?></td>
      <td><?php echo $row['arrival']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td>
        <a class="edit-btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a class="del-btn" href="view.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this visitor?')">Delete</a>
      </td>
    </tr>
    <?php }} else { echo "<tr><td colspan='7' style='text-align:center;'>No visitors found</td></tr>"; } ?>
  </table>
</div>
</body>
</html>