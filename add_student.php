<?php
// Custom functions (you can put these in a separate functions.php if you want)
function formatName($name) {
    return ucwords(trim($name)); // Trim spaces, capitalize first letters
}

function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format!"); // Throw error if bad
    }
    return $email;
}

function cleanSkills($skillsString) {
    $skillsString = trim($skillsString); // Remove extra spaces
    $skillsArray = explode(',', $skillsString); // Split by comma into array
    foreach ($skillsArray as &$skill) {
        $skill = trim($skill); // Trim each skill
    }
    return $skillsArray;
}

function saveStudent($name, $email, $skillsArray) {
    $data = $name . '|' . $email . '|' . implode(',', $skillsArray) . "\n"; // Format: Name|email|skill1,skill2
    try {
        $file = fopen('students.txt', 'a'); // Open file to append
        if (!$file) {
            throw new Exception("Can't open students.txt!");
        }
        fwrite($file, $data);
        fclose($file);
    } catch (Exception $e) {
        echo "Error saving student: " . $e->getMessage();
    }
}

include 'header.php'; // Load header

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = validateEmail($_POST['email']);
        $skillsArray = cleanSkills($_POST['skills']);
        
        if (empty($name) || empty($email) || empty($skillsArray)) {
            throw new Exception("All fields are required!");
        }
        
        saveStudent($name, $email, $skillsArray);
        echo "<p>Student added successfully!</p>";
    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Add Student Info</h2>
<form method="POST">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Skills (comma-separated): <input type="text" name="skills" required></label><br><br>
    <button type="submit">Add Student</button>
</form>

<?php
include 'footer.php'; // Load footer
?>