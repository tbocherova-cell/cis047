<?php
// Accept submissions from the form.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('<p>Open <a href="blog.html">the blog form</a> first.</p>');
}

$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// Validate the four fields on the server.
if (!is_string($name) || !is_string($email) ||
    !is_string($subject) || !is_string($message)) {
    http_response_code(400);
    exit('<p>Invalid form data. <a href="blog.html">Try again</a>.</p>');
}

$name    = trim($name);
$email   = trim($email);
$subject = trim($subject);
$message = trim($message);

if ($name === '' || $subject === '' || $message === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('<p>Please complete every field with a valid email address. '
        . '<a href="blog.html">Try again</a>.</p>');
}

// Format the post with a Pacific time timestamp.
date_default_timezone_set('America/Los_Angeles');
$timestamp = date('Y-m-d h:i:sa');
$storedMessage = "$timestamp -- From: $name <$email>\nSubject: $subject\nMessage:\n$message\n---\n";

$mailStatus = 'Email was skipped: this Codespace has no mail service.';

// Go up from public/Assignment19 to the repository root.
$storageDir = dirname(__DIR__, 2) . '/storage/blog';
$filePath = $storageDir . '/posts.txt';

if (!is_dir($storageDir)) {
    http_response_code(500);
    exit('Error: The blog storage directory does not exist.');
}

if (!is_writable($storageDir)) {
    http_response_code(500);
    exit('Error: The blog storage directory is not writable.');
}

if (file_exists($filePath) && !is_writable($filePath)) {
    http_response_code(500);
    exit('Error: The blog posts file is not writable.');
}

// Append the new post and lock the file during the write.
$saved = file_put_contents($filePath, $storedMessage, FILE_APPEND | LOCK_EX);

if ($saved === false) {
    $saveStatus = 'Your post could not be saved.';
    http_response_code(500);
} else {
    $saveStatus = 'Your post was saved.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Submission Result</title>
</head>
<body>
    <main>
        <?php if ($saved === false): ?>
            <h1>We could not save your post</h1>
        <?php else: ?>
            <h1>Thank you, <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>!</h1>
        <?php endif; ?>

        <p><?php echo htmlspecialchars($saveStatus . ' ' . $mailStatus, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
        <h2>Here's what you submitted</h2>
        <pre style="white-space: pre-wrap; overflow-wrap: anywhere;"><?php echo htmlspecialchars($storedMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
        <p>To view all saved posts, open <code>storage/blog/posts.txt</code> in the VS Code Explorer.</p>
        <p><a href="blog.html">Write another post</a></p>
    </main>
</body>
</html>