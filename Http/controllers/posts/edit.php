<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$currentUserId = require_auth()['id'];
$postId = require_valid_post_id($_GET['id'] ?? null);

$post = $db->query('select * from posts where id = :id', [
    'id' => $postId
])->findOrFail();

authorize($post['author_id'] === $currentUserId);

view("posts/edit.view.php", [
    'heading' => 'Edit Post',
    'errors' => [],
    'post' => $post
]);
