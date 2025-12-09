<!DOCTYPE html>
<html>
<head>
    <title>Submitted Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="outer-box">
    <div class="form-container">
        <h1>Submitted Details</h1>

        <?php
        foreach ($_POST as $key => $value) {
            echo "<p><strong>" . ucfirst($key) . ":</strong> $value</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
