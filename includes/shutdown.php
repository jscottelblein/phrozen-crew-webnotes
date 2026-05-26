<?php
if (isset($db) && $db instanceof mysqli) {
    mysqli_close($db);
}
