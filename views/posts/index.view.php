<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>


<main>

    <div class="container my-5">
        <?php if($_SESSION['user']) :?> 
            <h1 class="mb-4">Your Blog Posts</h1>
        <?php else : ?>
            <h1 class="mb-4">Blog Posts</h1>
        <?php endif?>

        <?php if ($_SESSION['user']) : ?>
            <a class="btn btn-primary mb-4" href="/posts/create">New Post</a>
            <br>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Posted on: </th>
                        <th scope="col">Actions </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post) : ?>
                        <tr>
                            <th scope="row"><?= e($post['id']) ?></th>
                            <td><?= e($post['title']) ?></td>
                            <td><?= date('d-m-y', strtotime($post['created_at']))  ?></td>
                            <td>
                                <a class="btn btn-success btn-sm" href="/post?id=<?= e($post['id']) ?>">View</a>
                                <a class="btn btn-warning btn-sm" href="/post/edit?id=<?= e($post['id']) ?>">Edit</a>
                                <form method="POST" action="/post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= e($post['id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        <?php else : ?>
            <div class="row">
            <?php foreach ($posts as $post) : ?>
                <div class="col">
                    <div class="card" style="width: 18rem;">
                        <div class="card-body mb-2">
                            <h5 class="card-title mb-2"><strong><?= e($post['title']) ?></strong></h5>
                            <h6 class="card-subtitle mb-2 text-muted mb-2"> <strong>Written by: </strong><?= e($post['last_name']) ?></h6>
                            <p class="card-text mb-2"><?= e(substr($post['body'], 0, 15)) ?></p>
                            <a href="/post?id=<?= e($post['id']) ?>" class=" card-link">View post</a>
                        </div>
                    </div>
                </div>
                
            <?php endforeach; ?>
            </div>
            
        <?php endif; ?>

    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>
