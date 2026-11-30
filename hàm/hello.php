<?php

$name = $_POST["ten"] ?? "";

function Hienthi($name) {
    echo htmlspecialchars($name);
}

// Hienthi($name);

?>