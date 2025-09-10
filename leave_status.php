<?php
session_start();
include("../dbConnect.php"); // Go up one level to include DB connection

$reg_no = $_SESSION['regno'];

$query = "SELECT * FROM leaverequests WHERE regno = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Leave Status</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; padding: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
    th { background-color: #2b2b2b; color: white; }
  </style>
</head>
<body>
  <h2>Leave Application Status</h2>
  <table>
    <tr>
      
      <th>Reason</th>
      <th>From</th>
      <th>To</th>
      <th>Status</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        
        <td><?php echo $row['reason']; ?></td>
        <td><?php echo $row['fromdate']; ?></td>
        <td><?php echo $row['todate']; ?></td>
        <td><?php echo ucfirst($row['status']); ?></td>
      </tr>
    <?php } ?>

  </table>
</body>
</html>
