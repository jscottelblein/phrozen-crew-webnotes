<?php
include("includes/bootstrap.php");
include("includes/app_shell_top.php");
?>
      <h1>E-mail and ICQ lists </h1>
      <table width="95%" border="0" cellspacing="1" cellpadding="2" align="center">
  <tr class="rule-row"> 
    <td colspan="3"></td>
  </tr>
  <tr> 
    <th>Handle:</th>
    <th>E-mail:</th>
    <th>ICQ:</th>
  </tr>
  <tr class="rule-row"> 
    <td colspan="3"></td>
  </tr>
<?php
  $users = mysqli_query($db, "SELECT username,email,icq FROM users ORDER BY username ASC");
  while ($userrow = mysqli_fetch_array($users)) {
    echo "<tr class=\"data-row\">";
    printf ("<td>%s</td>",$userrow["username"]);
    printf ("<td><a href=\"mailto:%s\">%s</a></td>",$userrow["email"],$userrow["email"]);
    printf ("<td>%s</td>",$userrow["icq"]);
    echo "</tr>";
  }
?>
  <tr class="rule-row"> 
    <td colspan="3"></td>
  </tr>
</table>
<p>&nbsp;</p>
<?php include("includes/app_shell_bottom.php"); ?>
<?php include("includes/shutdown.php"); ?>