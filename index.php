<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
  if ($delete)
  {
      // Improved security (2001-02-22). Now only the owner can delete a vote.
      db_query($db, "DELETE FROM messages WHERE msgid=? AND msgto=?", "ss", $delete, $user);
  }
  if ($deletebtn)
  {
    for ($i = 0; $i < count($deletelist); $i++)
    {
      db_query($db, "DELETE FROM messages WHERE msgid=? AND msgto=?", "ss", $deletelist[$i], $user);
    }
  }
  if ($vote)
  {
    $votes = db_query($db, "select options,results from votes where id = ?", "s", $voteid);
    $voterow = mysqli_fetch_array($votes);
    $results = htmlspecialchars($voterow["results"], ENT_QUOTES, 'UTF-8');
    $tok = trim(strtok ($results,"|"));
    $i = 0;
    $newresults = "";    
    while ($tok || ($tok=='0'))
    {
      if ($i == $voteselected) $tok++;
      $newresults . htmlspecialchars($tok . "|", ENT_QUOTES, 'UTF-8');
      $i++;
      $tok = trim(strtok ("|"));
    }
    $newresults = substr($newresults, 0, strlen($newresults)-1);
    db_query($db, "update votes set results=? where id = ?", "ss", $newresults, $voteid);
    $messages = db_query($db, "select flags from messages where (message = ?) and (msgto=?)", "ss", $voteid, $user);
    $msgrow = mysqli_fetch_array($messages);
    $newflags = htmlspecialchars($msgrow["flags"], ENT_QUOTES, 'UTF-8');    
    $newflags = htmlspecialchars($newflags . "-", ENT_QUOTES, 'UTF-8');
    db_query($db, "update messages set flags=? where (message=?) and (msgto=?)", "sss", $newflags, $voteid, $user);
  }
?>
      <h1>
<?php 
  if ($mode=='trash') {
    echo 'Trash - Under Construction';
  } else if ($mode=='sent') {
    echo 'Sent Messages - Under Construction';
  } else {
    echo 'Inbox';
  }
?>
</h1>
<?php
  $users = db_query($db, "SELECT awaymsg FROM users WHERE username=?", "s", $user);
  $usrrow = mysqli_fetch_array($users);
  if ($usrrow["awaymsg"]!="") {
    echo "<p id=\"awaymsg\"><b>Reminder:</b> You are set away. (Reason: " . $usrrow["awaymsg"] . ")<br><br><b>You can remove your away message in '<a href=/profile.php>Profile</a>'</b></p>";
  }

  $messages = db_query($db, "select m.flags,m.msgfrom,m.msgid,m.message,m.date,v.question,v.options from votes v, messages m where (m.msgto=?) and (m.flags like \"%v%\") and (m.message = v.id) order by m.date desc", "s", $user);
  if (mysqli_numrows($messages)) {
?>
      <p><b>Votes:</b> 

      </p>

      <table width="95%" border="0" cellspacing="1" cellpadding="2" align="center">
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
        <tr> 
          <th>From</th>
          <th>Date</th>
          <th>Message</th>
          <th width="5">X</th>
        </tr>
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
        <?php
  while ($msgrow = mysqli_fetch_array($messages)) {
    echo "<tr class=\"data-row\">";
    echo "<td>" . $msgrow["msgfrom"] ."</td>";
    echo "<td>" . $msgrow["date"] . "</td>";
    echo "<td><b>" . $msgrow["question"];
    echo "</b><br>";

    if (!strstr($msgrow["flags"],'-')) {
     echo "<form method=\"post\" action=\"\"><p><select name=\"voteselected\">";
      $voteselected = 0;
      $options = htmlspecialchars($msgrow["options"], ENT_QUOTES, 'UTF-8');
      $tok = trim(strtok ($options,"|"));
      while ($tok) {
        echo "<option value=\"$voteselected\">" . $tok . "</option>";
        $tok = trim(strtok ("|"));
        $voteselected++;
      }
      echo "</select><input type=\"hidden\" name=\"voteid\" value=\"" . $msgrow["message"] . "\"><input type=\"submit\" name=\"vote\" value=\"Vote\"></p></form>";

    } else {
      echo "already voted.";
    }
    echo "<td><a href=\"$PHP_SELF?delete=" . $msgrow["msgid"] . "\" class=\"redbold\">X</a></td>";
    echo "</tr>";
  }
?>
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
      </table>
      <b><br>
      Notes:<br>
      </b><?php } ?> 
      <form method="post" action="" name="webnotes">
        <table width="95%" border="0" cellspacing="1" cellpadding="2" align="center">
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
        <tr>
          <th width="5"> 
              <div align="right">
                <input type="checkbox" onClick="CheckAll();" value="Check All" name="allbox">
              </div>
          </th>
          <th>From</th>
          <th>Date</th>
          <th>Message</th>

        </tr>
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
        <?php
  include ("includes/common.php");

  // First load the flags to a specific array
  $allflags = mysqli_query($db, "SELECT * FROM maillists");
  while ($flagrow = mysqli_fetch_array($allflags)) {
    $flagchar = htmlspecialchars($flagrow["uflag"], ENT_QUOTES, 'UTF-8');
    $flagname["$flagchar"] = htmlspecialchars($flagrow["groupname"], ENT_QUOTES, 'UTF-8');
  }
  $messages = db_query($db, "SELECT u.name AS namefrom, m.msgto,m.msgfrom,m.date,m.ldate,m.message,m.flags,m.msgid from messages m, users u WHERE m.msgto = ? AND u.username=m.msgfrom ORDER BY m.ldate DESC", "s", $user);

  while ($msgrow = mysqli_fetch_array($messages)) {

    $msgfrom   = htmlspecialchars($msgrow["msgfrom"], ENT_QUOTES, 'UTF-8');
    $namefrom  = htmlspecialchars($msgrow["namefrom"], ENT_QUOTES, 'UTF-8');
    $thismsgid = htmlspecialchars($msgrow["msgid"], ENT_QUOTES, 'UTF-8');
    $flags     = htmlspecialchars($msgrow["flags"], ENT_QUOTES, 'UTF-8');

    if (!strstr($flags, "v")) {
      echo "<tr class=\"data-row\">";
      echo "<td><input type='checkbox' name='deletelist[]' value='" . $thismsgid . "'></td>";
      printf ("<td><a href=\"compose.php?whoto=%s\">%s</a></td>", $msgfrom, $namefrom);
      printf ("<td>%s</td>", $msgrow["date"]); 

      $togroup = "";

      for ($i = 0; $i < strlen ($flags); $i++) {
        if ($flags[$i] == "0")  continue;
        if ($flags[$i] == "r")  continue;
        $togroup = "<b>" . $flagname["$flags[$i]"] . ":</b>";
      }

      $msgtext = render_message($msgrow["message"]);

      if ($togroup=="")
        printf ("<td>%s</td>", $msgtext);
      else
        printf ("<td>%s %s</td>", $togroup, $msgtext);

      // printf ("<td width=\"5\"><div align=\"right\"><a href=\"index.php?delete=%s\" class=\"redbold\">X</a></div></td>", $thismsgid);
      echo "</tr>";

      // Did the user want us to send a reply? 
      $flags = htmlspecialchars($msgrow["flags"], ENT_QUOTES, 'UTF-8');

      if (strstr($flags, "r")) {
        $msgid = GetMessageId();
        $date2 = date("M. dS, Y H:m");
        $receiptText = "Receipt: The message you sent to $user has now been read.";
        $reply = db_query($db, "INSERT INTO messages (MSGTO,MSGFROM,DATE,MESSAGE,FLAGS,MSGID) VALUES (?, ?, ?, ?, '', ?)", "sssss", $msgfrom, $user, $date2, $receiptText, $msgid);
        $flags = strtr($flags, "r", "0");
        db_query($db, "UPDATE messages SET flags=? WHERE MSGID=?", "ss", $flags, $thismsgid);
      }
    }
  }
  $num = mysqli_numrows($messages);
  if ($num == 0) {
    echo "<tr><td colspan=\"4\" class=\"data-row\">No Messages</td></tr>";
  }
?>
        <tr> 
          <td class="rule-cell" colspan="4"></td>
        </tr>
      </table>
        <p align="center"> 
          <input type="submit" name="deletebtn" value="Delete">
          <script language="JavaScript">
<!--
function CheckAll() {
    for (var i=0;i<document.webnotes.elements.length;i++) {
        var e = document.webnotes.elements[i];
        if ((e.name != 'allbox') && (e.type=='checkbox'))
        e.checked = document.webnotes.allbox.checked;
    }
}
-->
</script>
        </p>
      </form>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>
