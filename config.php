<?php
mysqli_report(MYSQLI_REPORT_OFF);

$lhostname = getenv('WEBNOTES_DB_HOST') ?: 'mariadb';
$lusername = getenv('WEBNOTES_DB_USER') ?: 'pc_webnotes';
$lpassword = getenv('WEBNOTES_DB_PASSWORD') ?: 'changethis';
$dbname    = getenv('WEBNOTES_DB_NAME') ?: 'pc_webnotes';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function request_value($key, $default = '') {
    if (array_key_exists($key, $_POST)) return $_POST[$key];
    if (array_key_exists($key, $_GET)) return $_GET[$key];
    if (array_key_exists($key, $_COOKIE)) return $_COOKIE[$key];
    return $default;
}

foreach (array_merge($_COOKIE, $_GET, $_POST) as $key => $value) {
    if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
        $$key = $value;
    }
}

$PHP_SELF = $_SERVER['PHP_SELF'] ?? '';

function db_connect() {
    global $lhostname, $lusername, $lpassword, $dbname;
    $db = mysqli_connect($lhostname, $lusername, $lpassword, $dbname);
    if (!$db) {
        die('Database connection failed.');
    }
    mysqli_set_charset($db, 'utf8mb4');
    return $db;
}

function db_query($db, $sql, $types = '', ...$params) {
    if ($types === '') {
        $result = mysqli_query($db, $sql);
        if ($result === false) {
            error_log('WebNotes database query failed: ' . mysqli_error($db) . ' SQL: ' . $sql);
            die('Database query failed.');
        }
        return $result;
    }

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        error_log('WebNotes database prepare failed: ' . mysqli_error($db) . ' SQL: ' . $sql);
        die('Database query failed.');
    }
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    if (!mysqli_stmt_execute($stmt)) {
        error_log('WebNotes database execute failed: ' . mysqli_stmt_error($stmt) . ' SQL: ' . $sql);
        die('Database query failed.');
    }
    $result = mysqli_stmt_get_result($stmt);
    return $result === false ? true : $result;
}

function db_one($db, $sql, $types = '', ...$params) {
    $result = db_query($db, $sql, $types, ...$params);
    return $result === true ? null : mysqli_fetch_array($result);
}

if (!function_exists('mysqli_numrows')) {
    function mysqli_numrows($result) {
        return mysqli_num_rows($result);
    }
}

function password_is_valid($stored, $candidate) {
    $info = password_get_info((string)$stored);
    if (!empty($info['algo'])) {
        return password_verify((string)$candidate, (string)$stored);
    }
    return hash_equals((string)$stored, (string)$candidate);
}

function can_store_password_hash($db) {
    $result = mysqli_query($db, "SHOW COLUMNS FROM users LIKE 'password'");
    if (!$result) {
        return false;
    }
    $column = mysqli_fetch_array($result);
    if (!$column || empty($column['Type'])) {
        return false;
    }
    $type = strtolower($column['Type']);
    if (strpos($type, 'text') !== false) {
        return true;
    }
    if (preg_match('/(?:var)?char\((\d+)\)/', $type, $matches)) {
        return (int)$matches[1] >= 60;
    }
    return false;
}

function password_value_for_storage($db, $password) {
    if (can_store_password_hash($db)) {
        return password_hash((string)$password, PASSWORD_DEFAULT);
    }
    return (string)$password;
}

function db_column_exists($db, $table, $column) {
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
        return false;
    }
    $result = mysqli_query($db, "SHOW COLUMNS FROM `$table` LIKE '" . mysqli_real_escape_string($db, $column) . "'");
    return $result && mysqli_num_rows($result) > 0;
}

function update_login_metadata($db, $username) {
    $sets = array();
    $types = '';
    $params = array();

    if (db_column_exists($db, 'users', 'ip')) {
        $sets[] = 'ip=?';
        $types .= 's';
        $params[] = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    if (db_column_exists($db, 'users', 'loginnr')) {
        $sets[] = 'loginnr=COALESCE(loginnr, 0)+1';
    }
    if (db_column_exists($db, 'users', 'logindate')) {
        $sets[] = 'logindate=?';
        $types .= 'i';
        $params[] = time();
    }
    if (!$sets) {
        return;
    }

    $types .= 's';
    $params[] = $username;
    db_try_query($db, 'UPDATE users SET ' . implode(', ', $sets) . ' WHERE username=?', $types, ...$params);
}

function db_try_query($db, $sql, $types = '', ...$params) {
    if ($types === '') {
        $result = mysqli_query($db, $sql);
        if ($result === false) {
            error_log('WebNotes optional database query failed: ' . mysqli_error($db) . ' SQL: ' . $sql);
        }
        return $result;
    }

    $stmt = mysqli_prepare($db, $sql);
    if (!$stmt) {
        error_log('WebNotes optional database prepare failed: ' . mysqli_error($db) . ' SQL: ' . $sql);
        return false;
    }
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    if (!mysqli_stmt_execute($stmt)) {
        error_log('WebNotes optional database execute failed: ' . mysqli_stmt_error($stmt) . ' SQL: ' . $sql);
        return false;
    }
    $result = mysqli_stmt_get_result($stmt);
    return $result === false ? true : $result;
}

function remember_login($db, $username, $password, $storedPassword, $flags) {
    $_SESSION['user'] = $username;
    $_SESSION['pass'] = $storedPassword;
    $_SESSION['userflags'] = $flags;
    setcookie('user', '', time() - 3600, '', '', !empty($_SERVER['HTTPS']), true);
    setcookie('pass', '', time() - 3600, '', '', !empty($_SERVER['HTTPS']), true);
    setcookie('userflags', '', time() - 3600, '', '', !empty($_SERVER['HTTPS']), true);

    $info = password_get_info((string)$storedPassword);
    if (empty($info['algo']) && can_store_password_hash($db)) {
        $newHash = password_value_for_storage($db, $password);
        db_try_query($db, 'UPDATE users SET password=? WHERE username=?', 'ss', $newHash, $username);
        $_SESSION['pass'] = $newHash;
    }
}

function current_user_row($db) {
    if (empty($_SESSION['user']) || empty($_SESSION['pass'])) {
        return null;
    }
    $row = db_one($db, 'SELECT * FROM users WHERE username=?', 's', $_SESSION['user']);
    if (!$row || !hash_equals((string)$row['password'], (string)$_SESSION['pass'])) {
        return null;
    }
    return $row;
}

function require_login($db) {
    global $user, $pass, $userflags;
    if (request_value('mode') === 'logout') {
        $_SESSION = array();
        session_destroy();
        header('Location: login.php');
        exit;
    }
    $row = current_user_row($db);
    if (!$row) {
        header('Location: login.php');
        exit;
    }
    $user = $row['username'];
    $pass = $row['password'];
    $userflags = $row['flags'];
    return $row;
}

function require_admin() {
    global $userflags;
    if (strpos((string)$userflags, '0') === false) {
        http_response_code(403);
        exit('Forbidden');
    }
}

function render_message($message) {
    $text = h($message);
    $text = nl2br($text, false);
    $text = str_replace(array('[b]', '[/b]', '[i]', '[/i]'), array('<b>', '</b>', '<i>', '</i>'), $text);
    $text = preg_replace_callback('/\[url\](.*?)\[\/url\]/i', function ($matches) {
        $url = trim(html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8'));
        if (!preg_match('/^https?:\/\//i', $url)) {
            return h($matches[1]);
        }
        return '<a target="_blank" rel="noopener noreferrer" href="' . h($url) . '">' . h($url) . '</a>';
    }, $text);
    $text = preg_replace('/\[img\].*?\[\/img\]/i', '[image removed]', $text);
    $text = preg_replace_callback('/\[email\](.*?)\[\/email\]/i', function ($matches) {
        $email = trim(html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return h($matches[1]);
        }
        return '<a href="mailto:' . h($email) . '">' . h($email) . '</a>';
    }, $text);
    return $text;
}
