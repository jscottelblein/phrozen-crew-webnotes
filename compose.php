<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?>
      <h1>Compose</h1>
      <?php
  if ($submit)
  {
    $dontsend = 0;
    if (($members != "none") && ($maillists != "none")) {
      echo "<b>Please select only one of the 'members' and 'lists' option.</b><br>";
      $dontsend=1;
    } else if (($members == "none") && ($maillists == "none")) {
      echo "<b>Please select who you want to send the message to.</b><br>";
      $dontsend=1;
    }

    if (!$dontsend)
    {
      include ("includes/common.php");
      $msgid = GetMessageId();
      if ($members != "none")
      {
        // Send to a member
        $flags = "";
        if ($receipt)
            $flags = $flags."r";    // receipt flag
            $date2 = date("M. dS, Y H:i");
            $date3 = time();
            $reply = db_query($db, "INSERT INTO messages (MSGTO,MSGFROM,ldate,DATE,MESSAGE,FLAGS,MSGID) VALUES (?, ?, ?, ?, ?, ?, ?)", "ssissss", $members, $user, $date3, $date2, $msgtext, $flags, $msgid);
        if ($reply <= 0){
          echo "<b>Wasn't able to post the message. Try again.</b><br>";
        } else {
          echo "<b>The message has been sent to $members</b>. If you want to send a new one, fill out the form below.<p>";
        } // if ($reply
      } else {  // if ($members != "none")
        // Send to a group of people
        $matchflags = "%" . $maillists . "%";
        $flags = $maillists;
        if ($receipt)
          $flags = $flags."r";           // receipt flag
        $date2 = date("M. dS, Y H:i");
        $date3 = time();
        $allusers = db_query($db, "SELECT username FROM users WHERE flags LIKE ?", "s", $matchflags);

        while ($usrrow = mysqli_fetch_array($allusers)) {
          $msgid = GetMessageId();
          $members = $usrrow["username"];
          $reply = db_query($db, "INSERT INTO messages (MSGTO,MSGFROM,ldate,DATE,MESSAGE,FLAGS,MSGID) VALUES (?, ?, ?, ?, ?, ?, ?)", "ssissss", $members, $user, $date3, $date2, $msgtext, $flags, $msgid);
          if ($reply <= 0){
            echo "Wasn't able to post the message to $members.<br>";
          }
        } // while
        echo "<b>Phew... The messages have been sent (hopefully)</b><br>";
      } // if ($members != "none")
    }  // if (!$dontsend)
  }
?>
      <form method="post" action="compose.php">
        <p>Type your message here. some <a target="_blank" href="ubbtags.php">UBB tags</a>, but no HTML tags are
allowed.</p>
        <table width="95%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr>
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr class="form-row">
            <td><b>From:</b></td>
            <td><?= h($user); ?></td>
          </tr>
          <tr class="form-row">
            <td><b>Date:</b></td>
            <td><?= date("M. dS, Y H:i");  ?></td>
          </tr>
          <tr class="form-row">
            <td><b>To (user):</b></td>
            <td>
              <select name="members">
                <option value="none">(none selected)</option>
                <?php
  $users = mysqli_query($db, "SELECT username,name FROM users ORDER BY name ASC");
  while ($userrow = mysqli_fetch_array($users)) {
    $thisuser = $userrow["username"];
    if ($whoto == $thisuser) {
      printf ("<option value=\"%s\" selected>%s</option>", $thisuser, $userrow["name"]);
    } else {
      printf ("<option value=\"%s\">%s</option>", $thisuser, $userrow["name"]);
    }
  }
?>
              </select>
            </td>
          </tr>
          <tr class="form-row">
            <td>
              <p><b>To (group):</b></p>
            </td>
            <td>
              <select name="maillists">
                <option value="none">(none selected)</option>
                <?php
  $maillists = mysqli_query($db, "SELECT * FROM maillists ORDER BY groupname asc");
  while ($listrow = mysqli_fetch_array($maillists)) {
    printf ("<option value=\"%s\">%s</option>", $listrow["uflag"],
    $listrow["groupname"]);
  }
?>
              </select>
            </td>
          </tr>
          <tr class="form-row">
            <td><b>Options:</b></td>
            <td>
              <input type="checkbox" name="receipt" value="checkbox">
              Request receipt when read</td>
          </tr>
          <tr>
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr>
            <td class="data-row"><b>Message Text:</b></td>
            <td class="data-row">
              <textarea name="msgtext" cols="50" rows="10"></textarea>
            </td>
          </tr>
          <tr>
            <td class="rule-cell" colspan="2"></td>
          </tr>
        </table>
        <p align="center">
          <input type="submit" name="submit" value="OK">
        </p>
      </form>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>