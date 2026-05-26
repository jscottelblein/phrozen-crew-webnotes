<?
  Header( "Expires: Wed, 11 Nov 1998 11:11:11 GMT"); 
  Header( "Cache-Control: no-cache"); 
  Header( "Cache-Control: must-revalidate"); 

include("config.php");
$db = mysqli_connect($lhostname, $lusername, $lpassword, $dbname);

if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}
// A little hack for changing the password
if (($update) && ($newpass1 == $newpass2) && ($oldpass == $pass)) 
{
  mysql_query("update users set password='$newpass1' where username = '$user'");
  Header ("Location: index.php?mode=logout");
  exit;
}

// Every time a user accesses a page, check the password and username. 
if ($mode=='logout') {
  setcookie ("user");
  setcookie ("pass");
  $user = "";
  $pass = "";
  Header ("Location: login.php");
  exit;
}

$rs = mysql_query("select * from users where username = '$user' and password = '$pass'") or  die("unable to select users");
$num = mysql_numrows($rs);
if ($num==0){
  // TO DO: sort of changed! But not completely.
  Header ("Location: login.php");
  exit;
} 
?> 
<html><!-- #BeginTemplate "/Templates/huvudmall.dwt" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="ss.css" type="text/css">
<title>WebNotes - <? echo "$user"; ?></title>
</head>

<body bgcolor="#FFFFFF" topmargin="0" leftmargin="0" rightmargin="0" marginheight="0" marginwidth="0" onLoad="">
<table width="100%" border="0" cellspacing="0" cellpadding="2">
  <tr> 
    <td valign="top" bgcolor="#EEEEEE" width="13%"> 
      <table  width="100%" border="0" cellspacing="0" cellpadding="2">
        <tr> 
          <td bgcolor="#000000"></td>
        </tr>
        <tr> 
          <th> 
            <div align="center"><b>M &nbsp;E&nbsp; N&nbsp; U</b></div>
          </th>
        </tr>
        <tr> 
          <td bgcolor="#000000"></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img  border=0 src="img/compose.gif" width="16" height="16"> 
            <a href="compose.php" class="black">Compose</a></td>
        </tr>
        <?
  // Compose -> New Note, New Vote
  if (strstr($PHP_SELF,"compose.php"))
  {
    echo "<tr><td bgcolor=\"#EEEEEE\">&nbsp;&nbsp;<a href=\"compose.php\">New Note</a></td></tr>";
    echo "<tr><td bgcolor=\"#EEEEEE\">&nbsp;&nbsp;<a href=\"newvote.php\">New Vote</a></td></tr>";
  }
?> 
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/inbox.gif" width="16" height="16" border="0"> 
            <a href="index.php" class="black">Inbox</a></td>
        </tr>
        <tr>
          <td bgcolor="#EEEEEE"><img src="img/sent.gif" width="16" height="16" border="0"> 
            <a href="index.php?mode=sent" class="black">Sent Messages</a></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/trash.gif" width="16" height="16" border="0"> 
            <a href="index.php?mode=trash" class="black">Trash</a></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/finger.gif" width="16" height="16" border="0"> 
            <a href="finger.php" class="black">Finger</a></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/profile.gif" width="16" height="16" border="0"> 
            <a href="profile.php" class="black">Profile</a></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/lists.gif" width="16" height="16" border="0"> 
            <a href="lists.php" class="black">Lists</a></td>
        </tr>
        <tr bgcolor="#EEEEEE"> 
          <td><img src="img/logout.gif" width="16" height="16" border="0"> 
            <a href="index.php?mode=logout" class="black">Logout</a></td>
        </tr>
        <tr> 
          <td bgcolor="#000000"></td>
        </tr>
        <?
  if (strstr ($userflags, "0"))
  {
?> 
        <tr> 
          <th bgcolor="#EEEEEE"> 
            <div align="center">M A N A G E</div>
          </th>
        </tr>
        <tr> 
          <td bgcolor="#000000"></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/users.gif" width="16" height="16" border="0"> 
            <a href="users.php" class="black">Manage Users</a></td>
        </tr>
        <tr> 
          <td bgcolor="#EEEEEE"><img src="img/empty.gif" width="16" height="16" border="0"> 
            <a href="maillists.php" class="black">Groups</a></td>
        </tr>
        <tr> 
          <td bgcolor="#000000"></td>
        </tr>
        <?
  }
?> 
        <tr> 
          <th> 
            <div align="center">O T H E R</div>
          </th>
        </tr>
        <tr bgcolor="#000000"> 
          <td></td>
        </tr>
        <tr bgcolor="#EEEEEE"> 
          <td><a href="https://no.longer.exists" class="black">Messageboard</a></td>
        </tr>
        <tr bgcolor="#EEEEEE"> 
          <td class="black (ej tillg&auml;nglig)"><a href="https://no.longer.exists" class="black">PC-List</a></td>
        </tr>
      </table>
      <p>&nbsp;</p>
    </td>
    <td valign="top" width="87%" ><!-- #BeginEditable "doc" --> 
      <h1>Create/Edit Mailing List</h1>
<? 
  if ($update)
  {
    if ($editlist=="new")
    {
      // Create new list
      $maillists = mysql_query("INSERT INTO maillists (groupname, uflag) VALUES ('$groupname', '$uflag')",$db);
      echo "<b>$groupname has been created</b><br>";
    } else
    {
      // Update list
      $maillists = mysql_query("UPDATE maillists SET groupname='$groupname', uflag='$uflag' WHERE groupname='$editlist'",$db);
      echo "<b>$editlist has been updated</b><br>";
    }
    echo "<a href=\"maillists.php\">Back</a>";
  }  else {
  
  if ($createnew)
  {
    $mailrow["groupname"] = "";
    $mailrow["uflag"] = "";
  } else
  {
    $maillists = mysql_query("SELECT * FROM maillists WHERE groupname='$edit'",$db);
    $mailrow = mysql_fetch_array($maillists);
  }
?>
      <form method="post" action="">
        <table width="50%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr bgcolor="#000000"> 
            <td colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2"> <? 
  if ($createnew) 
    echo "Create New Mailing List";
  else
    echo "Properties For $edit";
?> </th>
          </tr>
          <tr bgcolor="#000000"> 
            <td colspan="2"></td>
          </tr>
          <tr bgcolor="#EEEEEE"> 
            <td>Name:</td>
            <td>
              <input type="text" name="groupname" value="<? echo $mailrow["groupname"]; ?>">
            </td>
          </tr>
          <tr bgcolor="#EEEEEE"> 
            <td>Flag:</td>
            <td>
              <input type="text" name="uflag" value="<? echo $mailrow["uflag"]; ?>">
            </td>
          </tr>
          <tr bgcolor="#EEEEEE"> 
            <td colspan="2" bgcolor="#000000"></td>
          </tr>
        </table>
        <p align="center"> 
          <input type="hidden" name="editlist" value="<? if ($edit) echo $edit; else echo "new"; ?>">
          <input type="submit" name="update" value="OK">
        </p>
      </form>
<?
  } 
?>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <!-- #EndEditable --> 
    </td>
  </tr>
  <tr> 
    <td bgcolor="#EEEEEE" width="13%"> 
      <p align="center"><font color="#999999">Copyright (c) 2000/2001 by Weazel 
        (Antileon)</font></p>
      <p align="center"><font color="#999999">Original idea by Aqua</font></p>
    </td>
    <td width="87%" >&nbsp;</td>
  </tr>
</table>
</body>
<!-- #EndTemplate --></html>
<?
 mysql_close ($db);
?>
