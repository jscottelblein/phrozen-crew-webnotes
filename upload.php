<?php
include("config.php");

$db = db_connect();
$currentUser = require_login($db);

$uploadRoot = __DIR__ . DIRECTORY_SEPARATOR . "upload";
$userDir = $uploadRoot . DIRECTORY_SEPARATOR . $user;

if (!is_dir($userDir)) {
    mkdir($userDir, 0750, true);
}

$message = "";
$blockedExtensions = array("php", "phtml", "phar", "cgi", "pl", "asp", "aspx", "jsp", "sh");

if (request_value("delete")) {
    $delete = basename((string)request_value("delete"));
    $path = $userDir . DIRECTORY_SEPARATOR . $delete;
    if (is_file($path) && realpath(dirname($path)) === realpath($userDir)) {
        unlink($path);
        $message = "File deleted.";
    }
}

if (!empty($_FILES["userfile"]) && request_value("upload")) {
    $file = $_FILES["userfile"];
    if ($file["error"] === UPLOAD_ERR_OK && $file["size"] <= 512000) {
        $filename = preg_replace('/[^A-Za-z0-9._ -]/', '_', basename($file["name"]));
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($filename !== "" && !in_array($extension, $blockedExtensions, true)) {
            $target = $userDir . DIRECTORY_SEPARATOR . $filename;
            if (move_uploaded_file($file["tmp_name"], $target)) {
                chmod($target, 0640);
                $message = "File uploaded.";
            } else {
                $message = "Upload failed.";
            }
        } else {
            $message = "That file type is not allowed.";
        }
    } else {
        $message = "The file is too large or could not be uploaded.";
    }
}
?>
<html>
<head>
<title>WebNotes - Uploads</title>
<?php include("includes/head_common.php"); ?>
</head>

<body class="panel-page">
<p><b>Files in your directory:</b></p>
<?php if ($message !== "") { echo "<p>" . h($message) . "</p>"; } ?>
<table width="95%" border="0" cellspacing="0" cellpadding="2">
  <tr>
    <td class="rule-cell" colspan="3"></td>
  </tr>
  <tr>
    <th>Filename</th>
    <th>Size</th>
    <th width="7">
      <div align="right">X</div>
    </th>
  </tr>
  <tr>
    <td class="rule-cell" colspan="3"></td>
  </tr>
<?php
  $handle = opendir($userDir);
  while (($file = readdir($handle)) !== false)
  {
    if ($file[0]==".") continue;
    $path = $userDir . DIRECTORY_SEPARATOR . $file;
    if (!is_file($path)) continue;
    $size = filesize($path);
    $href = "upload/" . rawurlencode($user) . "/" . rawurlencode($file);
    echo "<tr><td><a href='" . h($href) . "'>" . h($file) . "</a></td>";
    echo "<td>" . h($size) . "</td>";
    echo "<td><a href=\"upload.php?delete=" . rawurlencode($file) . "\" class=\"redbold\">X</a></td>";
    echo "</tr>\n";
  }
  closedir($handle);
?>
  <tr class="rule-row">
    <td colspan="3"></td>
  </tr>
</table>
<p>&nbsp;</p>
<FORM ENCTYPE="multipart/form-data" ACTION="upload.php" METHOD=POST>
  <div align="left">
    <p>
      <INPUT TYPE="hidden" name="MAX_FILE_SIZE" value="512000">
      <b>Upload a new file: </b></p>
    <p align="center">
      <INPUT NAME="userfile" TYPE="file">
      <input type="submit" value="Send File" name="upload">
      <br>
    </p>
    <p align="left">Max Filesize: 500 kb </p>
  </div>
</FORM>
</body>
</html>
