<?php
declare(strict_types=1);
/**
 * Shared row actions (toggle active / delete) for admin list tables.
 * Expects: $table, $id, $isActive (bool), $redirect (string)
 */
?>
<div class="d-inline-flex gap-1">
  <form method="post" action="<?= e(url('/admin' . ($redirect ?? '/'))) ?>" class="d-inline">
    <?= csrf_field() ?>
    <input type="hidden" name="do" value="toggle">
    <input type="hidden" name="table" value="<?= e($table) ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <input type="hidden" name="redirect" value="<?= e($redirect ?? '/') ?>">
    <button class="btn btn-sm btn-outline-secondary btn-icon" type="submit" title="<?= $isActive ? 'Deactivate' : 'Activate' ?>"><?= icon($isActive ? 'eye-off' : 'eye', '', 15) ?></button>
  </form>
  <form method="post" action="<?= e(url('/admin' . ($redirect ?? '/'))) ?>" class="d-inline" data-confirm="Delete this record? This cannot be undone.">
    <?= csrf_field() ?>
    <input type="hidden" name="do" value="delete">
    <input type="hidden" name="table" value="<?= e($table) ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <input type="hidden" name="redirect" value="<?= e($redirect ?? '/') ?>">
    <button class="btn btn-sm btn-outline-danger btn-icon" type="submit" title="Delete"><?= icon('trash-2', '', 15) ?></button>
  </form>
</div>
