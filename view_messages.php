<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: login.php"); exit(); }
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>

<table border="1">
    <tr><th>Name</th><th>Email</th><th>Message</th><th>Action</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['message']; ?></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
    </tr>
    <?php } ?>
</table>
<a href="logout.php">Logout</a>