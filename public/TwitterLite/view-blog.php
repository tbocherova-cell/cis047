<?php
require_once __DIR__.'/db_connection.php';
$conn=db(); $result=$conn->query('SELECT post_id,author_name,post_subject,post_content,post_date FROM blog_posts ORDER BY post_date DESC, post_id DESC');
page('Twitter Lite — Full-Stack Bird');
if (!$result->num_rows) echo '<p>No posts yet. Create the first chirp!</p>';
while ($post=$result->fetch_assoc()) {
 echo '<article><h2>'.e($post['post_subject']).'</h2><p>By '.e($post['author_name']).' | '.e($post['post_date']).'</p><p class="message">'.e($post['post_content']).'</p><a href="edit-this-post.php?id='.(int)$post['post_id'].'">Edit this post</a></article>';
} end_page();
