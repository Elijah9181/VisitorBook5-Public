<?php
session_start();
$conn = new mysqli("localhost", "root", "","registration");
if ($conn->connect_error) die("Connection failed");

// Search
$search = $_GET['search'] ?? "";
// Check-Out
if (isset($_GET['checkout'])) {
    $id = $_GET['checkout'];
    $conn->query("UPDATE visitors SET status='Checked Out' WHERE id='$id'");
    header("Location: admin.php");
    exit();
}

$sql = "SELECT * FROM visitors WHERE first_name LIKE '%$search%' OR second_name LIKE '%$search%' ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title>
<link rel="stylesheet" href="view.css">
</head>
<body>
<div class="details-card" style="width: 90%; max-width: 900px;">
    <h2>Administrator - All Visitors</h2>
    <form method="GET">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
    <br>
    <table border="1" style="width:100%; background:white; color:black; border-collapse:collapse;">
        <tr><th>Name</th><th>Nationality</th><th>Arrival</th><th>Status</th><th>Action</th></tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['first_name']." ".$row['second_name']; ?></td>
            <td><?php echo $row['nationality']; ?></td>
            <td><?php echo $row['arrival']; ?></td>
            <td><?php echo $row['status'] ?? 'Checked In'; ?></td>
            <td><a href="admin.php?checkout=<?php echo $row['id']; ?>">Check Out</a></td>
        </tr>
        <?php } ?>
    </table>
    <br><a href="home.html">Register As New Member</a>
</div>
</body>
</html>