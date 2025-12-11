<?php
session_start();
session_destroy();
header("Location: Event.php");
exit();

?>