<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?> 
      <div align="left"> 
        <h1>Finger</h1>
      </div>
      <form name="fingeruser" method="post" action="finger.php">
        <table align="center" width="40%" border="0" cellspacing="0" cellpadding="2">
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2">Finger User</th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <td class="data-row">User:</td>
            <td class="data-row"> 
              <select name="finger">
<?php
  $users = mysqli_query($db, "SELECT username FROM users ORDER BY username asc ");
  while ($userrow = mysqli_fetch_array($users)) {
    printf ("<option value=\"%s\">%s</option>", $userrow["username"], $userrow["username"]); 
  }
?> 
              </select>
            </td>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
        </table>
        <p align="center"> 
          <input type="submit" name="ok" value="OK">
        </p>
<?php
  if ($finger) 
  {
    $users = db_query($db, "SELECT * FROM users WHERE username=?", "s", $finger);
    $userrow = mysqli_fetch_array($users);
?> 
        <table width="40%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2">Information about <?= h($userrow["username"]); ?></th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <td>E-mail:</td>
            <td><?= h($userrow["email"]); ?></td>
          </tr>
          <tr class="data-row"> 
            <td>ICQ:</td>
            <td><?= h($userrow["icq"]); ?></td>
          </tr>
          <tr class="data-row"> 
            <td>Last Login:</td>
            <td><?php 
  $timest = $userrow["logindate"];
  echo date("M. dS, Y H:i", $timest); 
?></td>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <th colspan="2">Member of</th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
<?php
   // First load the flags to a specific array
   $flagname["0"] = "Admin";  // Built-in flag
   $allflags = mysqli_query($db, "SELECT * FROM maillists");
   while ($flagrow = mysqli_fetch_array($allflags)) {
     $flagchar = $flagrow["uflag"];
     $flagname["$flagchar"] = $flagrow["groupname"];
   }

   $flags = $userrow["flags"];  
   $formattedflags = "";
   for ($i = 0; $i < strlen ($flags); $i++) {
     echo "<tr class=\"data-row\">";
     echo "<td colspan=\"2\">" . $flagname["$flags[$i]"] . "</td></tr>";
   }
?>

          <?php
  $awaymsg = $userrow["awaymsg"];
  if ($awaymsg!="") {
?> 
          <tr class="data-row"> 
            <td colspan="2"> 
              <div align="center"><font color="#FF0000"><b>User is away!</b></font></div>
            </td>
          </tr>
          <tr class="data-row"> 
            <td>Away msg:</td>
            <td><?= h($userrow["awaymsg"]); ?></td>
          </tr>
          <?php
  }
?> 
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
        </table>
<?php
  }
?> 
        <p>&nbsp; </p>
      </form>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>