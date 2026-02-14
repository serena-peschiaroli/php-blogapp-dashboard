<?php

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$currentUserId = require_auth()['id'];
$postId = require_valid_post_id($_POST['id'] ?? null);

$post = $db->query('SELECT * from posts WHERE id = :id', [
    'id' => $postId
])->findOrFail();

authorize($post['author_id'] === $currentUserId);

$db->query('DELETE from posts WHERE id = :id', [
    'id' => $postId
]);

header('location: /posts');
exit();
