<?php
require_once "../config/database.php";

$stmt = $pdo->query("SELECT * FROM software_dev_applications");
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Software Developer Applications</title>
</head>
<body>
    <h1>Applicants List</h1>
    <a href="create.php">Add New Applicant</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
            <th>Languages</th><th>Frameworks</th><th>Experience</th>
            <th>Position</th><th>Date Added</th><th>Actions</th>
        </tr>
        <?php foreach ($applicants as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['firstName'] . " " . $row['lastName'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['programmingLanguages'] ?></td>
            <td><?= $row['frameworks'] ?></td>
            <td><?= $row['yearsExperience'] ?></td>
            <td><?= $row['positionApplied'] ?></td>
            <td><?= $row['dateAdded'] ?></td>
            <td>
                <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
