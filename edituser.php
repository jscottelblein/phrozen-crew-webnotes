<?php
include("includes/bootstrap.php");
require_admin();
include("includes/app_shell_top.php");
?>
      <h1>Edit User </h1>
      <p><?php
  if ($submit) {
    if ($createnew)
    {
      $passwordHash = password_value_for_storage($db, $password);
      $rs = db_query($db, "insert into users (username,password,flags) values (?, ?, ?)", "sss", $username, $passwordHash, $newflags);
      echo "The user has been created.";
    } else {
      $newflags="";
      for ($i = 0; $i < count($flags); $i++)
      {        
        if ($flags[$i] == "admin") $flags[$i] = '0';
        $newflags .= $flags[$i];
      }
      if ((string)$password !== "") {
        $passwordHash = password_value_for_storage($db, $password);
        $rs = db_query($db, "update users set username=?, password=?, flags=? where username=?", "ssss", $username, $passwordHash, $newflags, $edituser);
      } else {
        $rs = db_query($db, "update users set username=?, flags=? where username=?", "sss", $username, $newflags, $edituser);
      }
      echo "$edituser has been updated.";
    }
  }
?> </p>
      <form method="post" action="edituser.php?edituser=<?= htmlspecialchars($edituser, ENT_QUOTES, 'UTF-8'); ?>">
        <?php
  if ($mode=="createnew") {
    $userrow["logindate"] = "";  
    $userrow["username"] = "Enter usename here";
    $userrow["password"] = "";
    $userrow["loginnr"] = 0;
    $userrow["flags"] = "1";
  } else {    
    $rs = db_query($db, "select * from users where username = ?", "s", $edituser);
    $userrow = mysqli_fetch_array($rs);
  }
?> 
        <table width="40%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2"> <?php
  if ($mode=="createnew") 
    echo "Add new user - Details";
  else
    echo "Modify settings for $edituser"; 
?></th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <td valign="middle">Username:</td>
            <td> 
              <input type="text" name="username" value="<?= h($userrow["username"]); ?>">
            </td>
          </tr>
          <tr class="data-row"> 
            <td valign="middle">Password:</td>
            <td> 
              <input type="password" name="password" value="">
            </td>
          </tr>
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <th colspan="2">Flags</th>
          </tr>
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
          <tr class="data-row">
            <td> 
              <input type="checkbox" name="flags[]" value="admin" <?php if (strstr($userrow["flags"],"0")) echo "checked"; ?>>
              Admin </td>
            <td valign="middle"><a href="listusers.php?group=admin">List Users</a></td>
          </tr>
          <?php
  $dbflags = mysqli_query($db, "SELECT * FROM maillists");
  while ($flagrow = mysqli_fetch_array($dbflags)) {
?> 
          <tr class="data-row"> 
            <td> 
              <input type="checkbox" name="flags[]" value="<?= h($flagrow["uflag"]); ?>" 
<?php 
  if (strstr($userrow["flags"],$flagrow["uflag"]))
    echo "checked";
?> >
              <?= h($flagrow["groupname"]); ?> </td>
            <td valign="middle"><a href="listusers.php?group=<?= h($flagrow["uflag"]); ?>">List Users</a></td>
          </tr>
          <?php
  }
?> 
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <th colspan="2">Misc Information</th>
          </tr>
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <td>Last IP:</td>
            <td><?= h($userrow["ip"] ?? ""); ?></td>
          </tr>
          <tr class="data-row"> 
            <td>Last Login:</td>
            <td><?php 
  $timest = $userrow["logindate"];
  echo date("M. dS, Y H:i", $timest); 
?></td>
          </tr>
          <tr class="data-row"> 
            <td>Number of logins:</td>
            <td><?= h($userrow["loginnr"]); ?> </td>
          </tr>
          <tr class="rule-row"> 
            <td colspan="2"></td>
          </tr>
        </table>
        <p align="center"> <?php 
  if ($mode=="createnew") {    
    echo "<input type=\"hidden\" name=\"createnew\" value=\"yes\">";
  } 
?> 
          <input type="submit" name="submit" value="OK">
        </p>
      </form>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>
