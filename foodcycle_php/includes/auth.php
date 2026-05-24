<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function is_login(){ return isset($_SESSION['user']); }
function user(){ return $_SESSION['user'] ?? null; }
function require_login(){ if(!is_login()){ header('Location: /foodcycle_php/login.php'); exit; } }
function require_role($roles){ require_login(); $roles=(array)$roles; if(!in_array($_SESSION['user']['role'],$roles)){ header('Location: /foodcycle_php/index.php'); exit; } }
function h($str){ return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function role_home($role){ return '/foodcycle_php/' . ($role==='admin'?'admin':($role==='store'?'store':($role==='charity'?'charity':'volunteer'))) . '/dashboard.php'; }
