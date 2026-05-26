<?php
include("includes/bootstrap.php");
require_admin();
include("includes/app_shell_top.php");
?>
      <h1>Users</h1>
      <p> <?php
  if ($delete)
  {
    echo "<center>Really sure you want to delete $delete?<p>";
    echo "<a href=\"users.php?deletesure=$delete\" class=\"redbold\">Yes</a>";
  }
  if ($deletesure)
  {
    db_query($db, "DELETE FROM users WHERE username=?", "s", $deletesure);
    echo "<b>$deletesure has now been deleted.</b><br>";
  }
?> </p>
      <table width="95%" border="0" cellspacing="1" cellpadding="2" align="center">
  <tr class="rule-row"> 
    <td colspan="5"></td>
  </tr>
  <tr> 
    <th>Handle</th>
    <th>Member of</th>
    <th>Last login</th>
    <th>Options</th>
    <th width="7">X</th>
  </tr>
  <tr class="rule-row"> 
    <td colspan="5"></td>
  </tr>
  <?php
   // First load the flags to a specific array
   $flagname["0"] = "Admin";  // Built-in flag
   $allflags = mysqli_query($db, "SELECT * FROM maillists");
   while ($flagrow = mysqli_fetch_array($allflags)) {
     $flagchar = $flagrow["uflag"];
     $flagname["$flagchar"] = $flagrow["groupname"];
   }
   $users = mysqli_query($db, "SELECT * FROM users ORDER BY username ASC");
   while ($userrow = mysqli_fetch_array($users)) {
   echo "<tr class=\"data-row\">";
     $thisuser = $userrow["username"];
     printf ("<td>%s</td>", $thisuser); 
     $flags = $userrow["flags"];  
     $formattedflags = "";
     for ($i = 0; $i < strlen ($flags); $i++) {
       $formattedflags .= $flagname["$flags[$i]"] . ", ";
     }
     printf ("<td>%s</td>", $formattedflags);
     $timest = $userrow["logindate"]; 
     if ($timest) 
       $sttime = date("M. dS, Y H:i", $timest);
     else
       $sttime = "";
     printf ("<td>%s</td>", $sttime);   
     printf ("<td><a href=\"edituser.php?edituser=%s\">Edit</a>, <a href=\"finger.php?finger=%s\">Finger</a></td>", $thisuser, $thisuser); 
     printf ("<td><a href=\"users.php?delete=%s\" class=\"redbold\">X</a></td>", $thisuser);
   echo "</tr>";
   }
?> 
  <tr class="rule-row"> 
    <td colspan="5"></td>
  </tr>
</table>
<p align="center"><a href="edituser.php?mode=createnew">Add New User</a> - <a href="maillists.php">Manage 
  Mailing Lists </a></p>
&nbsp;
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>