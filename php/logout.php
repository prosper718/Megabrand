<?php
session_start();
session_unset();
session_destroy();
header('Location: ../index.php'); // Redirect to PHP homepage, not static HTML
exit();
