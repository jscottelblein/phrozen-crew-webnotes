<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?> 
      <div align="left">
        <h1>Profile </h1>
      </div>
      <p> Enter your personal information here. This will be synchronized with 
        the bots and the messageboard later. Please enter an email address if 
        someone wants to contact you. </p>
      <p>If you change your password, you will be redirected to the login screen 
        as a security caution to clear all cookies.</p>
      <p>It's good to enter an away message if you're away a longer period of 
        time so that we know when you'll get back and how we can contact you. 
      </p>
      <form method="post" action="profile.php">
         <?php
  if ($update)
  {
    db_query($db, "update users set name=?, email=?, icq=?, awaymsg=? where username = ?", "sssss", $name, $email, $icq, $awaymsg, $user);
    echo "Personal data updated!<br>";  
    if ($oldpass)
    {
      if ($newpass1!=$newpass2) echo "<b>The new passwords don't match!</b> Try again.<br>";
      if (!password_is_valid($currentUser["password"], $oldpass)) echo "<b>Incorrect password.</b> Try again.<br>";
      if (($newpass1==$newpass2) && password_is_valid($currentUser["password"], $oldpass)) {
        $newPasswordValue = password_value_for_storage($db, $newpass1);
        db_query($db, "update users set password=? where username=?", "ss", $newPasswordValue, $user);
        $_SESSION["pass"] = $newPasswordValue;
        Header ("Location: index.php?mode=logout");
        exit;
      }
    }
  }
  $thisuser = db_query($db, "select username,name,email,icq,awaymsg from users where username = ?", "s", $user);
  $userrow = mysqli_fetch_array($thisuser);
?>
        <table width="60%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2">Profile for <?= h($user); ?></th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <td valign="middle">Handle:</td>
            <td><?= h($user); ?></td>
          </tr>
          <tr class="data-row">
            <td valign="middle">Name ('From' field):<br>
            </td>
            <td><input type="text" name="name" maxlength="60" value="<?= h($userrow["name"]); ?>"></td>
          </tr>
          <tr class="data-row"> 
            <td valign="middle">E-mail:</td>
            <td> 
              <input type="text" name="email" maxlength="60" value="<?= h($userrow["email"]); ?>">
            </td>
          </tr>
          <tr class="data-row">
            <td valign="middle">ICQ#:</td>
            <td>
              <input type="text" name="icq" maxlength="30" value="<?= h($userrow["icq"]); ?>">
            </td>
          </tr>
          <tr class="data-row"> 
            <td valign="middle">Away Msg:</td>
            <td>
              <input type="text" name="awaymsg" maxlength="255" value="<?= h($userrow["awaymsg"]); ?>">
            </td>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <th colspan="2">Change Password</th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="data-row"> 
            <td height="23">Old Password:</td>
            <td height="23"> 
              <input type="password" name="oldpass" maxlength="24">
            </td>
          </tr>
          <tr class="data-row"> 
            <td> 
              <p>New Password:</p>
            </td>
            <td> 
              <input type="password" name="newpass1" maxlength="24">
            </td>
          </tr>
          <tr class="data-row"> 
            <td>Verify New Password:</td>
            <td> 
              <input type="password" name="newpass2" maxlength="24">
            </td>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
        </table>
        <p align="center"> 
          <input type="submit" name="update" value="OK">
        </p>
      </form>
      <p>&nbsp;</p>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>