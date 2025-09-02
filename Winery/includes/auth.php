<?php
// check login status
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
function logged_in() {
  return !empty($_SESSION['user']);
}
?>
