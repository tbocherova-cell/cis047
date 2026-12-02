<?php
require_once __DIR__.'/db_connection.php'; start_session(); check_post();
[$n,$em,$s,$m]=data(); $pw=$_POST['password']??null;
if (!is_string($pw)||strlen($pw)<8||strlen($pw)>72||str_contains($pw,"\0")) fail('Choose a password of 8–72 bytes.');
$hash=password_hash($pw,PASSWORD_DEFAULT); $conn=db();
$stmt=$conn->prepare('INSERT INTO blog_posts (author_name,author_email,post_subject,post_content,post_password) VALUES (?,?,?,?,?)');
$stmt->bind_param('sssss',$n,$em,$s,$m,$hash); $stmt->execute();
header('Location: view-blog.php',true,303); exit;
