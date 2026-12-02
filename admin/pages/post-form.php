<?php
declare(strict_types=1);
/** Post create/edit form. Data: $post (null for new) */
$isEdit = !empty($post);
?>
<form method="post" action="<?= e(url('/admin/posts' . ($isEdit ? '/' . (int) $post['id'] . '/edit' : '/create'))) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-card mb-4"><div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="title">Title *</label>
          <input id="title" class="form-control" name="title" value="<?= e($post['title'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="excerpt">Excerpt</label>
          <textarea id="excerpt" class="form-control" name="excerpt" rows="2"><?= e($post['excerpt'] ?? '') ?></textarea>
        </div>
        <div class="mb-0">
          <label class="form-label" for="body">Content</label>
          <textarea id="body" class="form-control" name="body" rows="12" data-editor data-placeholder="Write your story…"><?= e($post['body'] ?? '') ?></textarea>
        </div>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="admin-card mb-4"><div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="status">Status</label>
          <select id="status" class="form-select" name="status">
            <option value="draft"<?= ($post['status'] ?? 'draft') === 'draft' ? ' selected' : '' ?>>Draft</option>
            <option value="published"<?= ($post['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label" for="category">Category</label>
          <input id="category" class="form-control" name="category" value="<?= e($post['category'] ?? 'News') ?>">
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"<?= !empty($post['is_featured']) ? ' checked' : '' ?>>
          <label class="form-check-label" for="is_featured">Featured post</label>
        </div>
        <div class="mb-3">
          <label class="form-label" for="image">Featured Image</label>
          <input id="image" type="file" class="form-control" name="image" accept="image/*">
          <?php if (!empty($post['image'])): ?><img src="<?= e(img_src($post['image'])) ?>" alt="" class="img-fluid rounded mt-2"><?php endif; ?>
        </div>
        <button class="btn btn-primary w-100" type="submit"><?= icon('save', '', 16) ?> <?= $isEdit ? 'Save Changes' : 'Publish Post' ?></button>
        <a class="btn btn-outline-secondary w-100 mt-2" href="<?= e(url('/admin/posts')) ?>">Cancel</a>
      </div></div>
    </div>
  </div>
</form>
