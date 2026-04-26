<?php
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO software_dev_applications 
        (firstName, lastName, email, phone, programmingLanguages, frameworks, yearsExperience, positionApplied) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['firstName'], $_POST['lastName'], $_POST['email'], $_POST['phone'],
        $_POST['programmingLanguages'], $_POST['frameworks'], $_POST['yearsExperience'], $_POST['positionApplied']
    ]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Applicant</title></head>
<body>
    <h1>Add New Applicant</h1>
    <form method="post">
        First Name: <input type="text" name="firstName"><br>
        Last Name: <input type="text" name="lastName"><br>
        Email: <input type="email" name="email"><br>
        Phone: <input type="text" name="phone"><br>
        Languages: <input type="text" name="programmingLanguages"><br>
        Frameworks: <input type="text" name="frameworks"><br>
        Years Experience: <input type="number" name="yearsExperience"><br>
        Position Applied: <input type="text" name="positionApplied"><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
