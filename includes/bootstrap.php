<?php
Header("Expires: Wed, 11 Nov 1998 11:11:11 GMT");
Header("Cache-Control: no-cache");
Header("Cache-Control: must-revalidate");

include(dirname(__DIR__) . "/config.php");

$db = db_connect();
$currentUser = require_login($db);

foreach (array(
    'addtolist' => '',
    'createnew' => '',
    'delete' => '',
    'deletebtn' => '',
    'deletesure' => '',
    'edituser' => '',
    'finger' => '',
    'mode' => '',
    'receipt' => '',
    'submit' => '',
    'update' => '',
    'vote' => '',
    'whoto' => '',
) as $name => $default) {
    if (!isset($$name)) {
        $$name = request_value($name, $default);
    }
}

if (!isset($deletelist) || !is_array($deletelist)) {
    $deletelist = array();
}
