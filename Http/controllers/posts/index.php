<?php

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$currentUserId = require_auth()['id'];

// Fetch only the posts where the author_id matches the current user's ID
$posts = $db->query("SELECT * FROM posts WHERE author_id = :author_id", [
    'author_id' => $currentUserId
])->get();

// Pass the posts to the view
view("posts/index.view.php", [
    'heading' => 'Posts',
    'posts' => $posts
]);
