
<?php
function checkAppKey(){
    if (!isset($_SERVER['HTTP_X_APP_KEY'])) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(["error" => "Missing X-APP-KEY header"]);
        exit;
    }
}
?>
