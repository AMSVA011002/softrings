<?php
declare(strict_types=1);
/** Team. Data: $members */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Member</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/team')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="t-name">Name *</label><input id="t-name" class="form-control" name="name" required></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="t-role">Role *</label><input id="t-role" class="form-control" name="role" required></div>
          <div class="col-6"><label class="form-label" for="t-dept">Department</label><input id="t-dept" class="form-control" name="department"></div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="t-email">Email</label><input id="t-email" type="email" class="form-control" name="email"></div>
        <div class="mb-3"><label class="form-label" for="t-photo">Photo</label><input id="t-photo" type="file" class="form-control" name="photo" accept="image/*"></div>
        <div class="mb-3"><label class="form-label" for="t-bio">Bio</label><textarea id="t-bio" class="form-control" name="bio" rows="3"></textarea></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="t-grp">Group</label>
            <select id="t-grp" class="form-select" name="grp"><option value="management">Management</option><option value="board">Board</option></select>
          </div>
          <div class="col-6"><label class="form-label" for="t-sort">Sort Order</label><input id="t-sort" type="number" class="form-control" name="sort_order" value="0"></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Member</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Members</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th></th><th>Name</th><th>Role</th><th>Group</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$members): ?><tr><td colspan="5" class="text-muted">No members yet.</td></tr><?php endif; ?>
        <?php foreach ($members as $m): ?>
        <tr>
          <td><?php if (!empty($m['photo'])): ?><img class="table-thumb" src="<?= e(img_src($m['photo'])) ?>" alt="" style="border-radius:50%"><?php endif; ?></td>
          <td><?= e($m['name']) ?></td>
          <td><?= e($m['role']) ?></td>
          <td><span class="badge bg-<?= $m['grp'] === 'board' ? 'primary' : 'secondary' ?>"><?= e($m['grp']) ?></span></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editMember(<?= (int) $m['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'team_members'; $id = (int) $m['id']; $isActive = true; $redirect = '/team'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var memberData = <?= json_encode($members, JSON_UNESCAPED_SLASHES) ?>;
function editMember(id) {
  var m = memberData.find(function (x) { return x.id == id; });
  if (!m) return;
  document.querySelector('[name="id"]').value = m.id;
  document.getElementById('t-name').value = m.name || '';
  document.getElementById('t-role').value = m.role || '';
  document.getElementById('t-dept').value = m.department || '';
  document.getElementById('t-email').value = m.email || '';
  document.getElementById('t-bio').value = m.bio || '';
  document.getElementById('t-grp').value = m.grp || 'management';
  document.getElementById('t-sort').value = m.sort_order || 0;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
