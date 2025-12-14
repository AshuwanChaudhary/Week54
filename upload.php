<?php
// Custom function for upload
function uploadPortfolioFile($file) {
    $allowedTypes = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB in bytes
    
    try {
        if ($file['error'] != 0) {
            throw new Exception("Upload error: " . $file['error']);
        }
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)); // Get extension with string function
        if (!in_array($ext, $allowedTypes)) {
            throw new Exception("Invalid file type! Only PDF, JPG, PNG allowed.");
        }
        
        if ($file['size'] > $maxSize) {
            throw new Exception("File too big! Max 2MB.");
        }
        
        $newName = 'portfolio_' . time() . '.' . $ext; // Rename using string concat + timestamp
        $target = 'uploads/' . $newName;
        
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new Exception("Failed to move file! Check uploads folder permissions.");
        }
        
        return $newName;
    } catch (Exception $e) {
        echo "Upload error: " . $e->getMessage();
        return false;
    }
}

include 'header.php'; // Load header

// Handle upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['portfolio'])) {
    $uploadedFile = uploadPortfolioFile($_FILES['portfolio']);
    if ($uploadedFile) {
        echo "<p>File uploaded successfully: $uploadedFile</p>";
    }
}
?>

<h2>Upload Portfolio File</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Choose file: <input type="file" name="portfolio" required></label><br><br>
    <button type="submit">Upload</button>
</form>
<p>Note: Only PDF, JPG, PNG up to 2MB.</p>

<?php
include 'footer.php'; // Load footer
?>