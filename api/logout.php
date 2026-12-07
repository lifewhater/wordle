<?php
// logout.php
// POST api/logout.php
// Logs the player out by deleting the session.

require "db.php";

require_login();
$_SESSION = [];
session_destroy();

send(["message" => "Logged out"]);
