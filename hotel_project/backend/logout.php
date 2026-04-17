<?php
session_start();
session_destroy();
header("Location: ../x.html");
exit();
?>