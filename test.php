<?php
 if ($ok) phpinfo();
?>

<html>
<body>
<form method="post" action="test.php">
<table border="0" cellspacing="0" cellpadding="0">
<tr><td align="right">Search &nbsp;</td>
    <td><input type="text" name="query" value="" size=30></td>
    <td></td></tr>
<tr><td align="right">Cracker &nbsp;</td>
    <td><input type="text" name="cracker" value="" size=30></td>
    <td><input type="submit" name="ok" value="Search"></td></tr>
<tr><td colspan="3"> &nbsp;
<input type="checkbox" name="type[]" value="1" CHECKED>Cracks
<input type="checkbox" name="type[]" value="2" CHECKED>Serials
<input type="checkbox" name="type[]" value="3" CHECKED>Keygens
<input type="checkbox" name="type[]" value="0" CHECKED>Other
</td></tr>
</table>
</form>
</body>
</html>
