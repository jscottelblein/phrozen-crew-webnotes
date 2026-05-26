<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?> 
      <h1>New Vote</h1>
<?php
  if ($submit)
  {
    if ($groups == "none") {
      echo "<b>Please select who you want to send the message too. Press back to continue</b><br>";
    } else if ($question=="") {
      echo "<b>Please type a question. Press back to continue</b><br>";
    } else if ($options=="") {
      echo "<b>Please type some options. Press back to continue</b><br>";
    } else 
    {
      // ok. First create an entry in the 'votes' table. Then 
      // send messages to everyone in the list about it.
      $tok = trim(strtok ($options,"\n"));
      while ($tok) {
        $optionsarray .= $tok . "|";
        $resultsarray .= "0|";
        $tok = trim(strtok ("\n"));
      }
      $optionsarray = substr($optionsarray, 0, strlen($optionsarray)-1);
      $resultsarray = substr($resultsarray, 0, strlen($resultsarray)-1);

      $flags = "";
      if ($onlyowner)
        $flags = $flags . "n";

      include ("includes/common.php");
      $msgid = GetMessageId();

      $reply = db_query($db, "INSERT INTO votes (id, owner,question,options,results,flags) VALUES (?, ?, ?, ?, ?, ?)", "ssssss", $msgid, $user, $question, $optionsarray, $resultsarray, $flags);
      if ($reply <= 0)
        die ("Wasn't able to create the vote! Fatal error.<br>");
      
      // Now send the voting info to the ppl.
      // Send to a group of people
      $flags = "v" . $groups;
      $date2 = date("M. dS, Y H:i");
      $msgtext = $msgid;
      $groupMatch = "%" . $groups . "%";
      $allusers = db_query($db, "SELECT username FROM users WHERE flags LIKE ?", "s", $groupMatch);
      while ($usrrow = mysqli_fetch_array($allusers)) {
        $msgid = GetMessageId();
        $members = $usrrow["username"];
        $reply = db_query($db, "INSERT INTO messages (MSGTO,MSGFROM,DATE,MESSAGE,FLAGS,MSGID) VALUES (?, ?, ?, ?, ?, ?)", "ssssss", $members, $user, $date2, $msgtext, $flags, $msgid);
        if ($reply <= 0){
          echo "Wasn't able to send the vote to $members.<br>";
        }
      } // while
      echo "<b>The vote has been created and sent.</b><br>";
    }
  } else {
?>
      <form method="post" action="<?= h($PHP_SELF); ?>">
        <p>Create your vote here. </p>
        <table width="95%" border="0" cellspacing="0" cellpadding="2" align="center">
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <th>From:</th>
            <th><?= h($user); ?></th>
          </tr>
          <tr> 
            <th>Date:</th>
            <th><?= date("M. dS, Y H:i");  ?></th>
          </tr>
          <tr> 
            <th>To:</th>
            <th> 
              <select name="groups">
                <option value="none">(none selected)</option>
                <?php
  $maillists = mysqli_query($db, "SELECT * FROM maillists ORDER BY groupname asc");
  while ($listrow = mysqli_fetch_array($maillists)) {
    printf ("<option value=\"%s\">%s</option>", $listrow["uflag"],
    $listrow["groupname"]);
  }
?> 
              </select>
            </th>
          </tr>
          <tr> 
            <th>Style:</th>
            <th> 
              <p>
                <input type="checkbox" name="onlyowner" value="checkbox">
                The results are only displayed to the owner<br>
              </p>
            </th>
          </tr>
          <tr> 
            <td class="rule-cell" colspan="2"></td>
          </tr>
          <tr> 
            <td class="data-row">Question:</td>
            <td class="data-row"> 
              <input type="text" name="question" maxlength="254" size="50">
            </td>
          </tr>
          <tr> 
            <td class="data-row">Options:<br>
              (one per line)</td>
            <td class="data-row"> 
              <textarea name="options" cols="50" rows="7"></textarea>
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
<?php 
  }
?>
      <p>&nbsp;</p>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>