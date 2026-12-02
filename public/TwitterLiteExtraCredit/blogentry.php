<?php
require_once __DIR__.'/db_connection.php'; start_session(); page('Create New Post');
echo '<p>Use fictional information and a made-up post password (8–72 bytes). Do not reuse a real password.</p><form method="post" action="save-blog-message.php">'; token(); form_fields(); echo '<label for="password">Post password</label><input required type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password"><button>Publish post</button></form>'; end_page();
