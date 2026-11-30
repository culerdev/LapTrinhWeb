<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vd về mảng </title>
</head>
<body>
    <?php
    $barca = array("Messi" => "Goat", "Neymar" => "magic", "Suarez" => "killer");
    foreach ($barca as $key => $role) {
        echo " $key is  $role;'>$key - $role</span><br>";
    }
    ?>

</body>
</html>