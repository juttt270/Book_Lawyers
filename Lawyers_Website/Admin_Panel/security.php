<?php
if (!isset($_SESSION['A_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>