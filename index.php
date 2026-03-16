<?php

$zipName = "paczka_" . time() . ".zip";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['obrazy'])) {
    $zip = new ZipArchive();
    if ($zip->open($zipName, ZipArchive::CREATE) !== TRUE) {
        die("Nie można utworzyć pliu ZIP.");
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    $addedFiles = 0;

    foreach ($_FILES['obrazy']['tmp_name'] as $index => $tmpName) {
        $originalName = $_FILES['obrazy']['name'][$index];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    
        if (in_array($ext, $allowedExtensions)) {
            $zip->addFile($tmpName, $originalName);
            $addedFiles++;
        } else {
            $message .= "Plik <strong>$originalName</strong> został pominięty – niepoprawny format.<br>";
        }
    }

    $zip->close();

    if ($addedFiles > 0) {
        $message .= "<h2>Pliki spakowane pomyślnie!</h2>";
        $message .= "<a href='$zipName' download>Pobierz ZIP</a>";
    } else {
        $message .= "<h2>Nie dodano żadnych plików do ZIP.</h2>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
  
    if (!empty($message)) {
        echo "<div>$message</div><br>";
    }
    ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label>Wybierz pliki graficzne (JPG, PNG):</label><br>
        <input type="file" name="obrazy[]" multiple accept=".jpg,.jpeg,.png"><br><br>
        <button type="submit">Spakuj do ZIP</button>
    </form>
</body>
</html>
