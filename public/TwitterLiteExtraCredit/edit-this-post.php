<?php
require_once __DIR__.'/db_connection.php'; start_session();
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if (!$id) fail('Invalid post ID.');
$post=get_post(db(),$id);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_post(); $pw=$_POST['password']??null;
 if (!is_string($pw)||!password_verify($pw,$post['post_password'])) { unset($_SESSION['edit'][$id]); fail('Incorrect post password.',403); }
 session_regenerate_id(true); $edit=bin2hex(random_bytes(32)); $_SESSION['edit'][$id]=['token'=>$edit,'expires'=>time()+900];
 page('Edit post'); echo '<form method="post" action="editblogpost.php">'; token(); echo '<input type="hidden" name="id" value="'.$id.'"><input type="hidden" name="edit_token" value="'.e($edit).'">'; form_fields($post); echo '<button>Save changes</button></form>'; end_page(); exit;
}
page('Unlock post'); echo '<p>Enter the password chosen when this post was created.</p><form method="post">'; token(); echo '<label for="password">Post password</label><input required type="password" id="password" name="password" autocomplete="current-password"><button>Unlock</button></form>'; end_page();
