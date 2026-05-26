<html>
<head>
<title>WebNotes - UBB Tags</title>
<?php include("includes/head_common.php"); ?>
</head>

<body class="app-page">
<h4>UBB Tags supported by Webnotes.</h4>
<table width="95%" border="0" cellspacing="1" cellpadding="2" align="center">
  <tr class="rule-row"> 
    <td colspan="2"></td>
  </tr>
  <tr> 
    <th>TAG</th>
    <th>Description</th>
  </tr>
  <tr class="rule-row"> 
    <td colspan="2"></td>
  </tr>
  <tr class="data-row"> 
    <td><span class="ubb-tag">[url]</span>http://www.google.com<span class="ubb-tag">[/url]</span></td>
    <td> 
      <p>Adds a hyperlink to that address so that it will become:</p>
      <p> <a href="http://www.google.com">http://www.google.com</a></p>
    </td>
  </tr>
  <tr class="data-row"> 
    <td><span class="ubb-tag">[email]</span>user@domain.com<span class="ubb-tag">[/email]</span></td>
    <td> 
      <p>Adds a hyperlink to that email address. The example will be changed to:</p>
      <p><a href="mailto:user@domain.com">user@domain.com</a></p>
    </td>
  </tr>
  <tr class="data-row"> 
    <td><span class="ubb-tag">[img]</span>http://image.url/here.jpg<span class="ubb-tag">[/img]</span></td>
    <td>Just encase the image URL with this tag to add an image. </td>
  </tr>
  <tr class="data-row"> 
    <td> 
      <p><span class="ubb-tag">[list]<br>
        [*]</span> This is the first item<span class="ubb-tag"><br>
        [*]</span> And this is the second<span class="ubb-tag"><br>
        [/list] </span> </p>
    </td>
    <td> 
      <p>This code will become:</p>
      <ul type="square">
        <li> &nbsp;This is the first item</li>
        <li>&nbsp;This is the second</li>
      </ul>
    </td>
  </tr>
  <tr class="data-row"> 
    <td><span class="ubb-tag">[B]</span>bold text<span class="ubb-tag">[/B]</span>, 
      <span class="ubb-tag">[I]</span>italic text<span class="ubb-tag">[/I]</span></td>
    <td> 
      <p>Use these tags to change text into bold or italic. The example will become:</p>
      <p><b>bold text</b>,<i> italic text</i></p>
    </td>
  </tr>
</table>
<p>Support for other tags will be added later.</p>
</body>
</html>
