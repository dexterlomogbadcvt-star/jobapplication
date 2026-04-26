<?php
require_once "../config/database.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM software_dev_applications WHERE id=?");
$stmt->execute([$id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE software_dev_applications SET 
        firstName=?, lastName=?, email=?, phone=?, programmingLanguages=?, frameworks=?, yearsExperience=?, positionApplied=? 
        WHERE id=?");
    $stmt->execute([
        $_POST['firstName'], $_POST['lastName'], $_POST['email'], $_POST['phone'],
        $_POST['programmingLanguages'], $_POST['frameworks'], $_POST['yearsExperience'], $_POST['positionApplied'], $id
    ]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Applicant</title></head>
<body>
    <h1>Edit Applicant</h1>
    <form method="post">
        First Name: <input type="text" name="firstName" value="<?= $applicant['firstName'] ?>"><br>
        Last Name: <input type="text" name="lastName" value="<?= $applicant['lastName'] ?>"><br>
        Email: <input type="email" name="email" value="<?= $applicant['email'] ?>"><br>
        Phone: <input type="text" name="phone" value="<?= $applicant['phone'] ?>"><br>
        Languages: <input type="text" name="programmingLanguages" value="<?= $applicant['programmingLanguages'] ?>"><br>
        Frameworks: <input type="text" name="frameworks" value="<?= $applicant['frameworks'] ?>"><br>
        Years Experience: <input type="number" name="yearsExperience" value="<?= $applicant['yearsExperience'] ?>"><br>
        Position Applied: <input type="text" name="positionApplied" value="<?= $applicant['positionApplied'] ?>"><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
