<?php
/**
 * @var array{
 *     title: string,
 *     users: array<string>,
 *     posts: list<array{userId: int, id: int, title: string, body: string}>
 * } $data
 */
?>
<?php require __DIR__.'/partials/header.php'; ?>

<h1><?php echo $data['title']; ?></h1>
<ul>
    <?php foreach ($data['users'] as $user) { ?>
        <li><?php echo $user; ?></li>
    <?php } ?>
</ul>

<a href="/about">About</a>

<div>
    <?php foreach ($data['posts'] as $post) { ?>
        <h4><span><?php echo $post["id"]; ?>. &nbsp; </span><?php echo $post["title"]; ?></h4>
        <p><?php echo $post["body"] ?></p>
    <?php } ?>
</div>

<?php require __DIR__.'/partials/footer.php'; ?>
