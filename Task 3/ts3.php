<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hr";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM employee_details";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HR Employee View</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Employee Details</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Job Title</th>
        <th>Employment Period</th>
        <th>Manager</th>
        <th>Department</th>
        <th>Full Location Details</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["Employee ID"] . "</td>
                    <td>" . $row["Name"] . "</td>
                    <td>" . $row["Job Title"] . "</td>
                    <td>" . $row["Employment Date"] . "</td>
                    <td>" . ($row["Manager Name"] ? $row["Manager Name"] : 'N/A') . "</td>
                    <td>" . $row["Department Name"] . "</td>
                    <td>" . $row["Location"] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No results found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>