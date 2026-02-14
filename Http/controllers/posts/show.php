<?php

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$currentUserId = require_auth()['id'];
$postId = require_valid_post_id($_GET['id'] ?? null);

$post = $db->query(
    '
    SELECT posts.*, authors.first_name, authors.last_name 
    FROM posts 
    JOIN authors ON posts.author_id = authors.id 
    WHERE posts.id = :id',
    ['id' => $postId]
)->findOrFail();

authorize($post['author_id'] === $currentUserId);

view("posts/show.view.php", [
    'heading' => 'Post',
    'post' => $post
]);

