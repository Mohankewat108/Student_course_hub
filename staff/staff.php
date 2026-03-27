<?php
// staff.php - Add new staff member form
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Staff Member</title>
    <link rel="stylesheet" href="staff.css">
   
</head>
<body>
    <div class="container">
        <h1 style="color:black">➕ Add New Staff Member</h1>
        
        <a href="staff_show.php" class="back-link" style="color:black">← Back to Staff List</a>
    
        <form action="insert_staff.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="Name" style="color:black">Staff Name:</label>
                <input type="text" id="Name" name="Name" required placeholder="Enter staff name">
            </div>
            
            <div class="form-group">
                <label for="description" style="color:black">Description:</label>
                <textarea id="description" name="description" required placeholder="Enter staff description"></textarea>
            </div>
            
            <div class="form-group">
                <label for="image" style="color:black">Staff Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <div class="small-text">Accepted formats: JPG, PNG, GIF, WEBP</div>
            </div>
            
            <button type="submit" style="color:black">Add Staff Member</button>
        </form>
    </div>
</body>
</html>