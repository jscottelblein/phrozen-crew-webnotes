<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?> 
      <h1>Votes</h1>
      <?php
  if (!$viewvote)
  {
?> 
      <table width="90%" border="0" cellspacing="0" cellpadding="2" align="center">
        <tr class="rule-row"> 
          <td colspan="4"></td>
        </tr>
        <tr> 
          <th>Owner</th>
          <th>Question</th>
          <th>Viewable?</th>
          <th width="5">X</th>
        </tr>
        <tr class="rule-row"> 
          <td colspan="4"></td>
        </tr>
        <?php
  $votes = mysqli_query($db, "SELECT owner,question,flags,id FROM votes ORDER BY owner ASC");
  while ($voterow = mysqli_fetch_array($votes)) 
  {
    echo "<tr class=\"data-row\">";
    echo "<td>" . h($voterow["owner"]) . "</td>";
    echo "<td><a href=\"" . h($PHP_SELF) . "?viewvote=" . rawurlencode($voterow["id"]) . "\">" . h($voterow["question"]) . "</a></td>";
    if (strstr($voterow["flags"],"n"))
      echo "<td>Only to owner</td>";
    else
      echo "<td>Yes</td>";
    echo "<td><a href=\"" . h($PHP_SELF) . "?delete=" . rawurlencode($voterow["id"]) . "\" class=\"redbold\">X</a></td>";
    echo "</tr>";
  } 
?> 
        <tr class="rule-row"> 
          <td colspan="4"></td>
        </tr>
      </table>
      <?php
  } else {
    $votes = db_query($db, "select question,flags,options,results from votes where id = ?", "s", $viewvote);
    $voterow = mysqli_fetch_array($votes);
?> 
      <p><b>Results - <?= h($voterow["question"]); ?></b></p>
      <table width="50%" border="0" cellspacing="0" cellpadding="2" align="center">
        <tr> 
          <td class="rule-cell" colspan="2"></td>
        </tr>
        <tr> 
          <th>Option</th>
          <th>Results</th>
        </tr>
        <tr> 
          <td class="rule-cell" colspan="2"></td>
        </tr>
        <?php
  $options = $voterow["options"];
  $results = $voterow["results"];
  $i = 0;
  $tok = trim(strtok ($options,"|"));
  while ($tok || ($tok=='0'))
  {
    $resarray[1][$i] = $tok;
    $i++;
    $tok = trim(strtok ("|"));
  }
  $i = 0;
  $totalvotes = 0;
  $tok = trim(strtok ($results,"|"));
  while ($tok || ($tok=='0'))
  {
    $resarray[0][$i] = (int)$tok;
    $totalvotes += (int)$tok;
    $i++;
    $tok = trim(strtok ("|"));
  }
  // Now output them.
  array_multisort ($resarray[0],SORT_DESC,
                   $resarray[1]);
  $i = 0;
  while ($resarray[1][$i])
  {
    echo "<tr class=\"data-row\">";
    $percentage = $totalvotes > 0 ? round($resarray[0][$i] * 100 / $totalvotes) : 0;
    echo "<td>" . h($resarray[1][$i]) . "</td>";
    echo "<td>" . h($resarray[0][$i]) . " (" . h($percentage) . "%)</td>";
    echo "<tr>";
    $i++;
  } 
?> 
        <tr> 
          <td colspan="2"></td>
        </tr>
      </table>
      <p><?php
 echo "$totalvotes people have voted";
  }
?></p>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>