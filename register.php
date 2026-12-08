<?php
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['success'=>false,'message'=>'POST method required.'],405);
$d=json_input(); $name=trim($d['name'] ?? ''); $email=strtolower(trim($d['email'] ?? '')); $password=$d['password'] ?? '';
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) respond(['success'=>false,'message'=>'Enter a name, valid email and password with at least 8 characters.'],422);
try {
 $pdo->beginTransaction();
 $q=$pdo->prepare('INSERT INTO users(full_name,email,password_hash) VALUES(?,?,?)');
 $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); $uid=(int)$pdo->lastInsertId();
 $pdo->prepare('INSERT INTO user_profiles(user_id) VALUES(?)')->execute([$uid]);
 $pdo->commit(); respond(['success'=>true,'message'=>'Account created successfully. Please log in.']);
} catch(PDOException $e) { if($pdo->inTransaction())$pdo->rollBack(); if($e->getCode()==='23000')respond(['success'=>false,'message'=>'This email is already registered.'],409); respond(['success'=>false,'message'=>'Could not create account.'],500); }
