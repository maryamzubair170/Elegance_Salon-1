<?php

include("config/db.php");
session_unset();
session_destroy();

echo "<script>
location.assign('login.php');
</script>";
exit;
?>
