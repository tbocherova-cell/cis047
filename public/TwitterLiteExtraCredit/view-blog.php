<?php
require_once __DIR__.'/db_connection.php';

$search = $_GET['q'] ?? '';
if (!is_string($search) || strlen($search) > 255 || preg_match('//u', $search) !== 1) {
    fail('Enter a valid search term of up to 255 bytes.');
}
$search = trim($search);

$conn = db();
$select = 'SELECT post_id, author_name, post_subject, post_content, post_date FROM blog_posts';
$order = ' ORDER BY post_date DESC, post_id DESC';
if ($search === '') {
    $result = $conn->query($select.$order);
} else {
    $stmt = $conn->prepare($select.' WHERE LOCATE(?, post_subject) > 0 OR LOCATE(?, post_content) > 0'.$order);
    $stmt->bind_param('ss', $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
}

page('Twitter Lite — Full-Stack Bird');
?>
<form method="get" action="view-blog.php">
    <label for="q">Search by subject or message</label>
    <input type="search" id="q" name="q" maxlength="255" value="<?= e($search) ?>">
    <button type="submit">Search</button>
    <a href="view-blog.php">Clear search</a>
</form>
<?php
if (!$result->num_rows) {
    echo $search === ''
        ? '<p>No posts yet. Create the first chirp!</p>'
        : '<p>No posts match your search. Try a different keyword or clear the search.</p>';
}

while ($post = $result->fetch_assoc()) {
    ?>
    <article>
        <h2><?= e($post['post_subject']) ?></h2>
        <p>By <?= e($post['author_name']) ?> | <?= e($post['post_date']) ?></p>
        <p class="message"><?= e($post['post_content']) ?></p>
        <a href="edit-this-post.php?id=<?= (int) $post['post_id'] ?>">Edit this post</a>
    </article>
    <?php
}
end_page();
