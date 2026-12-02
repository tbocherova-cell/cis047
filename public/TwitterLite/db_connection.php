<?php
// Course-only database connection. Never reuse these classroom credentials in production.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
function connect_db(bool $setup = false): mysqli {
    $conn = new mysqli('db', 'cis047_user', 'cis047_password', $setup ? null : 'twitter_lite_db');
    $conn->set_charset('utf8mb4');
    return $conn;
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function fail(string $message, int $status = 400): never {
    http_response_code($status); page('Unable to continue'); echo '<p>'.e($message).'</p><p><a href="view-blog.php">Return to posts</a></p>'; end_page(); exit;
}
function page(string $title): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"></head><body><main><nav><a href="view-blog.php">Twitter Lite</a> | <a href="blogentry.php">Create New Post</a></nav><h1>'.e($title).'</h1>';
}
function end_page(): void { echo '</main></body></html>'; }
function field(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function start_session(): void {
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function token(): void { echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Please use the form.',405);
    if (!hash_equals($_SESSION['csrf'],field('csrf'))) fail('Form expired. Please try again.',403);
}
function data(): array {
    $n=field('name'); $em=field('email'); $s=field('subject'); $m=field('message');
    if ($n==='' || !filter_var($em,FILTER_VALIDATE_EMAIL) || $s==='' || $m==='' || strlen($n)>100 || strlen($em)>100 || strlen($s)>255 || strlen($m)>10000) fail('Complete all fields with a valid email and within the length limits.');
    return [$n,$em,$s,$m];
}
function form_fields(array $post=[]): void {
    foreach (['name'=>['author_name','Name',100,'text'],'email'=>['author_email','Email',100,'email'],'subject'=>['post_subject','Subject',255,'text']] as $key=>[$col,$label,$max,$type]) {
        echo '<label for="'.$key.'">'.$label.'</label><input required id="'.$key.'" name="'.$key.'" type="'.$type.'" maxlength="'.$max.'" value="'.e($post[$col]??'').'">';
    }
    echo '<label for="message">Message</label><textarea required id="message" name="message" maxlength="10000" rows="6">'.e($post['post_content']??'').'</textarea>';
}
function get_post(mysqli $conn,int $id): array {
    $stmt=$conn->prepare('SELECT * FROM blog_posts WHERE post_id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    $post=$stmt->get_result()->fetch_assoc(); if (!$post) fail('Post not found.',404); return $post;
}
function db(): mysqli { try { return connect_db(); } catch (mysqli_sql_exception $ex) { error_log($ex->getMessage()); fail('Database unavailable. Check setup and try again.',500); } }
set_exception_handler(function(Throwable $ex): void { error_log($ex->getMessage()); fail('An unexpected error occurred. Please try again.',500); });
