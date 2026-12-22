<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$categories = Category::allForUser($userId);
$tags = Tag::allForUser($userId);
$folders = Folder::allForUser($userId);
$pageTitle = 'Catalog';

require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div>
    <h1>Catalog</h1>
    <p class="lede">Categories, folders, and tags are stored in related tables and reused by the task form.</p>
  </div>
</section>

<section class="catalog-grid">
  <article class="panel">
    <h2>Categories</h2>
    <form class="inline-form" method="post" action="catalog-save.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add-category">
      <label>
        New category
        <input type="text" name="name" maxlength="80" required>
      </label>
      <button class="button" type="submit">Add</button>
    </form>
    <ul class="plain-list">
      <?php foreach ($categories as $category): ?>
        <li>
          <span><?= e($category->name) ?> · <?= Category::taskCount($category->id, $userId) ?> tasks</span>
          <form method="post" action="catalog-save.php" onsubmit="return confirm('Delete this category?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete-category">
            <input type="hidden" name="id" value="<?= $category->id ?>">
            <button class="link-button" type="submit">Delete</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </article>

  <article class="panel">
    <h2>Folders</h2>
    <form class="inline-form" method="post" action="catalog-save.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add-folder">
      <label>
        New folder
        <input type="text" name="name" maxlength="100" required>
      </label>
      <button class="button" type="submit">Add</button>
    </form>
    <ul class="plain-list">
      <?php foreach ($folders as $folder): ?>
        <li>
          <span><?= e($folder->name) ?> · <?= Folder::taskCount($folder->id) ?> tasks</span>
          <form method="post" action="catalog-save.php" onsubmit="return confirm('Delete this folder?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete-folder">
            <input type="hidden" name="id" value="<?= $folder->id ?>">
            <button class="link-button" type="submit">Delete</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </article>

  <article class="panel">
    <h2>Tags</h2>
    <form class="inline-form" method="post" action="catalog-save.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add-tag">
      <label>
        New tag
        <input type="text" name="name" maxlength="50" required>
      </label>
      <button class="button" type="submit">Add</button>
    </form>
    <ul class="plain-list">
      <?php foreach ($tags as $tag): ?>
        <li>
          <span><?= e($tag->name) ?> · <?= Tag::taskCount($tag->id, $userId) ?> tasks</span>
          <form method="post" action="catalog-save.php" onsubmit="return confirm('Delete this tag?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete-tag">
            <input type="hidden" name="id" value="<?= $tag->id ?>">
            <button class="link-button" type="submit">Delete</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
