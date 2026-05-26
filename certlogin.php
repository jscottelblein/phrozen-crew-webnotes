<?php
include("config.php");

if (($_SERVER["SSL_CLIENT_VERIFY"] ?? "") !== "SUCCESS") {
    http_response_code(403);
    exit;
}

$user = $_SERVER["SSL_CLIENT_S_DN_CN"] ?? "";
if ($user === "Weazel") {
    $user = "Antileon";
}

$db = db_connect();
$userrow = db_one($db, "select * from users where username = ?", "s", $user);
if (!$userrow) {
    http_response_code(403);
    exit;
}

$_SESSION["user"] = $userrow["username"];
$_SESSION["pass"] = $userrow["password"];
$_SESSION["userflags"] = $userrow["flags"];

update_login_metadata($db, $userrow["username"]);

Header("Location: index.php");
exit;
?>
