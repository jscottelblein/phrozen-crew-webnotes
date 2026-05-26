<?php
function GetMessageId() {
    return bin2hex(random_bytes(16));
}
