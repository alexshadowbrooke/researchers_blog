<?php

error_reporting(E_ALL);
ini_set('display_errors', 1); 

?> 
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Save Document</h1>
    <?php
        $conn = mysqli_connect("localhost", "root", "", "blog");

        $title= $_POST["title"];
        $description= $_POST["description"];
        // PDF upload
        $pdfName = $_FILES["pdf"]["name"];
        $pdfTmpName = $_FILES["pdf"]["tmp_name"];

        $uploadDir = "uploads/";
        $pdfPath = $uploadDir . basename($pdfName);

        if (move_uploaded_file($pdfTmpName, $pdfPath)) {

            $query = "INSERT INTO adddocument(title, description, pdf) VALUES ('$title', '$description', '$pdfPath')";

            mysqli_query($conn, $query);
            echo "Elements added successfully to database!!";

        } else {
            echo "PDF upload failed.";
        }

       
    ?>
    <button><a href= "index.php"> Go back Home </a></button>
</body>
</html>