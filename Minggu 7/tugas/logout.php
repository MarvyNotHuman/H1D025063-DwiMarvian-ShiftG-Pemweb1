<?php
session_start();
session_unset();
session_destroy();

if (isset($_GET['pesan']) && $_GET['pesan'] == "timeout") {
    header("Location: login.php?pesan=timeout");
} else {
    header("Location: login.php");
}
exit;
