<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
$user = trim($_POST['username'] ?? ''); $pass = $_POST['password'] ?? '';
$st = $conn->prepare('SELECT id_admin, username, password FROM admin WHERE username=? LIMIT 1');
$st->bind_param('s',$user); $st->execute(); $a=$st->get_result()->fetch_assoc();
if ($a && password_verify($pass,$a['password'])) { session_regenerate_id(true); $_SESSION['admin_id']=(int)$a['id_admin']; $_SESSION['admin_username']=$a['username']; header('Location: dashboard.php'); exit; }
$_SESSION['login_error']='Username atau password salah.'; header('Location: login.php'); exit;
