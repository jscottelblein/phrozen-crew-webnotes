<?php
include("includes/bootstrap.php");
require_admin();
include("includes/app_shell_top.php");
?> 
      <div align="center">
        <h1 align="left">Groups</h1>
        <p><?php
  if ($submit)
  {
    // Update database
    $users = mysqli_query($db, "SELECT username,flags FROM users ORDER BY username ASC");
    while ($userrow = mysqli_fetch_array($users)) {
      $username = $userrow["username"];
      $postusername = strtr($username, " ", "_");
      $flags = $userrow["flags"];
      $newflags = $flags;
      if (!empty($_POST[$postusername]))
      {
        // Checked
        if (!strstr($flags,$addto))
        { 
          // Didn't have the flag before, so add it
          $newflags .=$addto;
        }
      } else
      {
        // Not checked
        if (strstr($flags,$addto))
        { 
          // Had the flag before, so remove it
          $newflags = str_replace($addto,"",$newflags);
        }
      }
      if ($newflags!=$flags)
      {
        // Modified flags - Update
        db_query($db, "UPDATE users set flags=? WHERE username=?", "ss", $newflags, $username);
      }
    } // while
  } // submit
  if ($delete)
  {
    echo "<center>Really sure you want to delete the mailing list with flag $delete?<p>";
    echo "<a href=\"maillists.php?deletesure=$delete\" class=\"redbold\">Yes</a> - ";
    echo "<a href=\"maillists.php\">No</a>";
  }
  if ($deletesure)
  {
    db_query($db, "DELETE FROM maillists WHERE uflag=?", "s", $deletesure);
    echo "The list with flag $deletesure has now been deleted.<br>";
  }

  if (!$addtolist) {
?> </p>
        <table width="50%" border="0" cellspacing="0" cellpadding="2">
          <tr> 
      <td class="rule-cell" colspan="5"></td>
    </tr>
    <tr> 
      <th>Name:</th>
      <th width="40">Flag:</th>
      <th colspan="2">Options</th>
      <th width="7">X</th>
    </tr>
    <tr> 
      <td class="rule-cell" colspan="5"></td>
    </tr>
          <tr class="data-row"> 
            <td>Admin</td>
            <td width="40">
              <p>N/A</p>
              </td>
            <td><a href="maillists.php?addtolist=admin">Add users to list</a></td>
<td><a href="listusers.php?group=admin">List Users</a></td>            
<td width="7">&nbsp;</td>
    </tr>
<?php
   $maillists = mysqli_query($db, "SELECT * FROM maillists ORDER BY uflag ASC");
   while ($listrow = mysqli_fetch_array($maillists)) {
   echo "<tr class=\"data-row\">\n";
   printf ("<td><a href=\"editlist.php?edit=%s\">%s</a></td>\n", $listrow["groupname"],$listrow["groupname"]);
   printf ("<td width=\"40\">%s</td>\n", $listrow["uflag"]);
   printf ("<td><a href=\"maillists.php?addtolist=%s\">Add users to
list</a></td>\n", $listrow["uflag"]);
   printf ("<td><a href=\"listusers.php?group=%s\">List
Users</a></td>",$listrow["uflag"]);   
printf ("<td width=\"7\"><a href=\"maillists.php?delete=%s\" class=\"redbold\">X</a></td>\n", $listrow["uflag"]);
   echo "</tr>";
   }
   echo "<tr><td colspan=\"5\" bgcolor=\"#000000\"></td></tr>";
?>


 
  </table>
        <br>
        <a href="editlist.php?createnew">Create New Group</a><?php } else {
?> 
        <p align="left"><b>Add to group:</b></p>
        <form method="post" action="">
          <table width="50%" border="0" cellspacing="1" cellpadding="2">
            <tr> 
              <td class="rule-cell" colspan="2"></td>
            </tr>
            <tr> 
              <th>Handle </th>
              <th width="10">&nbsp;</th>
            </tr>
            <tr> 
              <td class="rule-cell" colspan="2"></td>
            </tr>
            <?php
  $users = mysqli_query($db, "SELECT username,flags FROM users ORDER BY username ASC");
  if ($addtolist=="admin") $addtolist="0";
  while ($userrow = mysqli_fetch_array($users)) {
    echo "<tr class=\"data-row\">\n";
    printf ("  <td>%s</td>", $userrow["username"]);
    if (strstr($userrow["flags"],$addtolist))
      $checked = " checked";
    else 
      $checked = "";
    printf ("  <td><input type=\"checkbox\" name=\"%s\"%s></td>", $userrow["username"], $checked);
    echo "</tr>\n";
  }
?> 
          </table>
          <p>
            <input type="hidden" name="addto" value="<?= "$addtolist"; ?>">
            <input type="submit" name="submit" value="OK">
          </p>
          <p> <a href="maillists.php">Back to Main</a><br>
          </p>
        </form>
        <p align="left">&nbsp;</p>
        <p><?php } ?></p>
</div>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>