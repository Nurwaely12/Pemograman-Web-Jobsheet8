<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="myfile" required>
        <input type="submit" name="submit" value="Upload">
    </form>
</body>
</html>