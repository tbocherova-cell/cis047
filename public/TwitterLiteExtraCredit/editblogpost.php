<?php
require_once __DIR__.'/db_connection.php'; start_session(); check_post();
$id=filter_var(field('id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $auth=$_SESSION['edit'][$id]??null;
if (!$id||!$auth||$auth['expires']<time()||!hash_equals($auth['token'],field('edit_token'))) fail('Unlock the post before editing.',403);
[$n,$em,$s,$m]=data(); $conn=db();
$stmt=$conn->prepare('UPDATE blog_posts SET author_name=?,author_email=?,post_subject=?,post_content=? WHERE post_id=?'); $stmt->bind_param('ssssi',$n,$em,$s,$m,$id); $stmt->execute(); unset($_SESSION['edit'][$id]);
header('Location: view-blog.php',true,303); exit;
