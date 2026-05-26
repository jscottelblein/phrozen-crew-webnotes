<html><!-- #BeginTemplate "/templates/huvudmall.dwt" -->
<head>
<?php include("includes/head_common.php"); ?>
<title>WebNotes - <?= h($user); ?></title>
</head>

<body class="app-page" onLoad="">
<table class="layout-shell" border="0" cellspacing="0" cellpadding="2">
  <tr>
    <td class="layout-sidebar">
      <table  width="100%" border="0" cellspacing="0" cellpadding="2">
        <tr>
          <td class="rule-cell"></td>
        </tr>
        <tr>
          <th>
            <div align="center"><b>M &nbsp;E&nbsp; N&nbsp; U</b></div>
          </th>
        </tr>
        <tr>
          <td class="rule-cell"></td>
        </tr>
        <tr>
          <td class="nav-row"><img  border=0 src="assets/img/compose.gif" width="16" height="16">
            <a href="compose.php" class="black">Compose</a></td>
        </tr>
        <?php
  if (strstr($PHP_SELF, "compose.php")) {
    echo "<tr><td class=\"nav-row\">&nbsp;&nbsp;<a href=\"compose.php\">New Note</a></td></tr>";
    echo "<tr><td class=\"nav-row\">&nbsp;&nbsp;<a href=\"newvote.php\">New Vote</a></td></tr>";
  }
?>
        <tr>
          <td class="nav-row"><img src="assets/img/inbox.gif" width="16" height="16" border="0">
            <a href="index.php" class="black">Inbox</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/sent.gif" width="16" height="16" border="0">
            <a href="index.php?mode=sent" class="black">Sent Messages</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/trash.gif" width="16" height="16" border="0">
            <a href="index.php?mode=trash" class="black">Trash</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/finger.gif" width="16" height="16" border="0">
            <a href="finger.php" class="black">Finger</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/profile.gif" width="16" height="16" border="0">
            <a href="profile.php" class="black">Profile</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/lists.gif" width="16" height="16" border="0">
            <a href="lists.php" class="black">Lists</a></td>
        </tr>
        <tr class="nav-row">
          <td><img src="assets/img/logout.gif" width="16" height="16" border="0">
            <a href="index.php?mode=logout" class="black">Logout <?= h($user); ?></a></td>
        </tr>
        <tr>
          <td class="rule-cell"></td>
        </tr>
        <?php
  if (strstr($userflags, "0")) {
?>
        <tr>
          <th class="nav-row">
            <div align="center">M A N A G E</div>
          </th>
        </tr>
        <tr>
          <td class="rule-cell"></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/users.gif" width="16" height="16" border="0">
            <a href="users.php" class="black">Manage Users</a></td>
        </tr>
        <tr>
          <td class="nav-row"><img src="assets/img/empty.gif" width="16" height="16" border="0">
            <a href="maillists.php" class="black">Groups</a></td>
        </tr>
        <tr>
          <td class="rule-cell"></td>
        </tr>
        <?php
  }
?>
        <tr>
          <th>
            <div align="center">O T H E R</div>
          </th>
        </tr>
        <tr class="rule-row">
          <td></td>
        </tr>
        <tr class="nav-row">
          <td><a href="https://no.longer.exists" class="black">Messageboard</a></td>
        </tr>
        <tr class="nav-row">
          <td class="black (ej tillg&auml;nglig)"><a href="https://no.longer.exists" class="black">PC-List</a></td>
        </tr>
      </table>
      <p>&nbsp;</p>
    </td>
    <td class="layout-main"><!-- #BeginEditable "doc" -->
