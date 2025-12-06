
<?php
require 'middleware.php';
checkAppKey();

echo json_encode(["message" => "Access granted"]);
?>
