<?php
include 'header.php';
include 'functions.php';


$message = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
try {
$name = formatName($_POST['name']);
$email = $_POST['email'];
$skills = $_POST['skills'];


if (empty($name) || empty($email) || empty($skills)) {
throw new Exception("All fields are required");
}


if (!validateEmail($email)) {
throw new Exception("Invalid email format");
}
$skillsArray = cleanSkills($skills);
saveStudent($name, $email, $skillsArray);


$message = "Student added successfully";
} catch (Exception $e) {
$message = "Error: " . $e->getMessage();
}
}
?>
<h3>Add Student Information</h3>
<form method="post">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Skills (comma separated): <input type="text" name="skills"><br><br>
<input type="submit" value="Save Student">
</form>


<p><?php echo $message; ?></p>


<?php include 'footer.php'; ?>