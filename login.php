<?php  
  Header( "Expires: Wed, 11 Nov 1998 11:11:11 GMT"); 
  Header( "Cache-Control: no-cache"); 
  Header( "Cache-Control: must-revalidate"); 
  include("config.php");

  $submit = request_value('submit');
  $user = request_value('user');
  $pass = request_value('pass');
  $ssl = request_value('ssl');
  $wrongpass = 0;

  if (($submit) && ($user!="") && ($pass!="")) {
    // The user wants to log in. Check if the user/pass is correct
    $db = db_connect();
    $userrow = db_one($db, "select * from users where username = ?", "s", $user);
    $num = ($userrow && password_is_valid($userrow["password"], $pass)) ? 1 : 0;
    if ($num==0) {
      $wrongpass=1;
    } else {
      // Logged in successfully.
      remember_login($db, $userrow["username"], $pass, $userrow["password"], $userrow["flags"]);
      $userflags = $userrow["flags"];
      update_login_metadata($db, $userrow["username"]);
      // Want to go there securely?
      if ($ssl)
        $ssl_='s';
      else
        $ssl_='';
      $phpSelf = $_SERVER["PHP_SELF"] ?? "/login.php";
      $host = $_SERVER["HTTP_HOST"] ?? "localhost";
      $path = substr($phpSelf,0,strrpos ($phpSelf, "/")+1);
      Header ("Location: http" . $ssl_ . "://" . $host . $path . "index.php");
      exit;
    } 
  }
  // Normal file starts here.
  // Make sure to clear all cookies!
?>
<html>
<head>
<?php include("includes/head_common.php"); ?>
<style><!--
body {font-family: Verdana,Arial,sans-serif;}
//--></style>
<script>
<!--
function setfocus() {
document.f.user.focus();
}
// --></script>
<title>WebNotes - Login</title>
</head>

<body class="login-page" onLoad=setfocus()>
<br>
<br>
<center>
  <form name="f" method="post" action="<?php print h($PHP_SELF); ?>">
    <table border="0" cellspacing="0" cellpadding="1" class="login-frame" align="center">
  <tr>
    <td>
      <table border="0" cellspacing="0" cellpadding="0" align="center">
        <tr>
          <td class="login-brand">
            <table border="0" cellpadding="0" cellspacing="10">
              <tr> 
                    <td width="24"> <img src="assets/img/s_logo.gif" width="30" height="30" border="0"> 
                    </td>
                <td><span class="login-brand-small">Antileon Software</span><br>
                    <span class="login-brand-title">WebNotes</span>
                    <span class="login-brand-version"> v0.1</span>
                </td>
              </tr>
            </table>
          </td>
        </tr>
<?php
  if ($wrongpass) {
?>
<tr class="rule-row"><td></td><td></td></tr>
<tr>
              <td nowrap align="center" class="login-error">Invalid username or password</td>
</tr>
<tr class="login-frame"><td></td><td></td></tr>
<?php
  echo "<!-- " . h($user) . " -->";
  }
?>
 
          <td class="login-panel"> 
            <table border="0" cellpadding="0" cellspacing="8">
              <tr> 
                <td> 
                  <table border="0" cellspacing="8">
                    <tr> 
                      <td align="right"><span class="login-label">Username:</span></td>
                      <td><input type="text" name="user" size="20"></td>
                    </tr>
                    <tr> 
                      <td align="right"><span class="login-label">Password:</span></td>
                      <td> 
                            <input type="password" name="pass" size="20" onFocus="this.select()" value="">
                      </td>
                    </tr>
                   <tr>
                     <td></td><td align="left">
                       <input type="checkbox" name="ssl" checked>
                       <span class="login-option">Secure Login</span>
                     </td>
                    </tr>
                    <tr> 
                      <td colspan="2" align="center">
                        <input type="submit" value="Login" width="72" name="submit">
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
 </form>
</center>

</body>
</html>
