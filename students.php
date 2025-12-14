<?php
include 'header.php'; // Load header
?>

<h2>View Students</h2>

<?php
try {
    if (!file_exists('students.txt')) {
        echo "<p>No students yet!</p>";
    } else {
        $file = fopen('students.txt', 'r');
        if (!$file) {
            throw new Exception("Can't open students.txt!");
        }
        
        echo "<ul>";
        while (!feof($file)) {
            $line = trim(fgets($file));
            if (empty($line)) continue;
            
            list($name, $email, $skillsString) = explode('|', $line); // Split by | into array
            $skillsArray = explode(',', $skillsString); // Skills to array
            
            echo "<li>";
            echo "<strong>Name:</strong> $name<br>";
            echo "<strong>Email:</strong> $email<br>";
            echo "<strong>Skills:</strong> " . implode(', ', $skillsArray) . "<br>"; // Show array as string
            echo "</li><br>";
        }
        echo "</ul>";
        
        fclose($file);
    }
} catch (Exception $e) {
    echo "Error reading students: " . $e->getMessage();
}
?>

<?php
include 'footer.php'; // Load footer
?>