# Phrozen Crew WebNotes

- Created in 2000/2001 by WeaZel (a.k.a. Antileon)
- Fixed/Modernized in 2026 by ThE STaRDoGG CHaMPioN

> "PC WebNotes" is a VERY basic, rudimentary, highly insecure (i.e. NO encrypting/hashing of the passwords/email/messages in the DB), non-private PHP app for users to pass 'notes' around to each other, or to all users in lists.

**Update**: I (STaRDoGG) have gone through and made a *lot* of changes to help make it more secure (including hashing of pw's in the db now), updated everything necessary to PHP v8.4.16, and so on (see update notes), however ...

*It still should only be used to get ideas from, cherry-pick code, or building-upon as it needs MUCH beefing up before it's in a production state.*

#### SETUP

1. Import the .sql file
2. Edit `config.php` to connect to the DB. It now supports setting your db creds in environment vars, so do that.
3. Open it in ya browser
4. Default login credentials are `admin:admin`

#### UPDATES

- Added shared DB helpers: `db_connect`, `db_query`, `db_try_query`, `db_one`
- Added password helpers for plaintext compatibility and hash upgrades
- Added session-based login support
- Added shared auth helpers: `require_login()` and `require_admin()`
- Added shared output escaping helper: `h()`
- Added shared message renderer for safer UBB-style message display
- Added request helper: `request_value()`
- Added DB column-aware login metadata helper
- Added shared app shell includes
- Added shared page head include
- Added shared bootstrap include
- Added shared shutdown include
- Added `includes/common.php` with message ID generation
- Added CSS classes for layout, rows, login styling, UBB tags, and compose form rows
- Added site favicon using `assets/img/s_logo.gif`
- Added admin-only protection to admin pages
- Added safer upload handling with per-user folders, filename cleanup, file-size limit, and blocked executable extensions
- Added modernization footer credit
- Added `templates` lowercase directory naming
- Added a favicon
- Added user name to the logout menu item
- Created a more modern theme based on the Nord dark palette and minified it for speed.

- Fixed login failure with correct plaintext username/password combinations
- Fixed post-login HTTP 500 errors
- Fixed Database query failed issues from optional/missing login metadata columns
- Fixed repeated PHP warnings for undefined legacy request variables
- Fixed undefined `$wrongpass`
- Fixed undefined uppercase `FLAGS` array key
- Fixed missing `users.ip` display warning in edit user
- Fixed insecure plaintext password comparison path while preserving existing plaintext DB compatibility
- Fixed SQL injection risks in login/auth, profile, admin, voting, compose, and message flows
- Fixed XSS risks by escaping user-controlled output
- Fixed unsafe message rendering for links/email/HTML-like content
- Fixed certificate login to use shared auth/session behavior
- Fixed upload path traversal and executable upload risks
- Fixed old `mysqli_numrows` compatibility issue
- Fixed hardcoded favicon/header repetition across pages
- Fixed repeated layout/sidebar/footer markup by moving it into includes
- Fixed repeated cache/config/login bootstrap code by moving it into includes
- Fixed repeated DB close code by moving it into includes
- Fixed `common.inc` location/name by moving it to `includes/common.php`
- Fixed `Templates` casing by renaming it to `templates`
- Fixed hardcoded color/style attributes by moving many into CSS classes
- Fixed login page styling so it remains visually consistent but CSS-editable
- Fixed compose row color behavior after moving from `bgcolor` to CSS
- Fixed PHP syntax issues encountered during modernization pass
- Plus a bunch of other shit I can't recall off the top of my (now old) head

Also note, I did **not** thoroughly test the entire app out to make sure it's 100% working, but I went through most of it.

#### SCREENS  
*Non-white screens are the 'fixed' STaRDoGG version;* *some arent't updated to the most recent styling.*

|                                                                                  |
|:--------------------------------------------------------------------------------:|
| <div align="center"><img src="assets/screens/login.jpg" alt="login"><br><br>Login</div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/inbox.jpg" alt="inbox"><br><br>Inbox</div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/inbox2.jpg" alt="inbox2"><br><br>Inbox</div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/profile.jpg" alt="profile"><br><br>Profile</div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/finger.jpg" alt="finger"><br><br>Finger Someone</div> |
|                                                                                  |
| <div align="center"><a href="assets/screens/phrozen-crew-webnotes.mp4">Screencast</a></div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/pc_webnotes_screenshot_inbox-original.jpg" alt="Old Inbox"><br><br>Original Inbox</div> |
|                                                                                  |
| <div align="center"><img src="assets/screens/pc_webnotes_screenshot_message-original.jpg" alt="Original Messagebox"><br><br>Original Messagebox</div> |
