<?php
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['success'=>false,'message'=>'POST method required.'],405);
$d=json_input(); $email=strtolower(trim($d['email'] ?? '')); $password=$d['password'] ?? '';
$q=$pdo->prepare('SELECT id,full_name,email,password_hash FROM users WHERE email=?'); $q->execute([$email]); $u=$q->fetch();
if(!$u || !password_verify($password,$u['password_hash'])) respond(['success'=>false,'message'=>'Invalid email or password.'],401);
session_regenerate_id(true); $_SESSION['user_id']=(int)$u['id'];
respond(['success'=>true,'message'=>'Login successful.','user'=>['name'=>$u['full_name'],'email'=>$u['email']]]);
