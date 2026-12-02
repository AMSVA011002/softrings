<?php
declare(strict_types=1);
/** Branches. Data: $branches */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Branch</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/branches')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="b-name">Branch Name *</label><input id="b-name" class="form-control" name="name" required></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="b-type">Type</label><input id="b-type" class="form-control" name="type" placeholder="Authorized SLT-Mobitel Showroom"></div>
          <div class="col-6"><label class="form-label" for="b-category">Category</label>
            <select id="b-category" class="form-select" name="category"><option value="office">Office</option><option value="showroom">Showroom</option><option value="store">Store</option></select>
          </div>
        </div>
        <div class="row g-2 mt-1">
          <div class="col-4"><label class="form-label" for="b-province">Province</label><input id="b-province" class="form-control" name="province"></div>
          <div class="col-4"><label class="form-label" for="b-district">District</label><input id="b-district" class="form-control" name="district"></div>
          <div class="col-4"><label class="form-label" for="b-city">City</label><input id="b-city" class="form-control" name="city"></div>
        </div>
        <div class="row g-2 mt-1">
          <div class="col-8"><label class="form-label" for="b-address">Address</label><input id="b-address" class="form-control" name="address"></div>
          <div class="col-4"><label class="form-label" for="b-postal">Postal</label><input id="b-postal" class="form-control" name="postal"></div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="b-email">Email</label><input id="b-email" type="email" class="form-control" name="email"></div>
        <div class="mb-3">
          <label class="form-label">Phone Numbers (one per line)</label>
          <div id="phones-wrap"><input class="form-control mb-2" name="phones[]" placeholder="+94 …"></div>
          <button class="btn btn-sm btn-outline-secondary" type="button" onclick="addPhone()"><?= icon('plus', '', 14) ?> Add phone</button>
        </div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="b-lat">Latitude</label><input id="b-lat" type="number" step="any" class="form-control" name="lat" placeholder="6.8448"></div>
          <div class="col-6"><label class="form-label" for="b-lng">Longitude</label><input id="b-lng" type="number" step="any" class="form-control" name="lng" placeholder="79.9285"></div>
        </div>
        <div class="row g-2 mt-1">
          <div class="col-6"><label class="form-label" for="b-mfo">Mon–Fri Open</label><input id="b-mfo" type="time" class="form-control" name="hours_mf_open"></div>
          <div class="col-6"><label class="form-label" for="b-mfc">Mon–Fri Close</label><input id="b-mfc" type="time" class="form-control" name="hours_mf_close"></div>
          <div class="col-6"><label class="form-label" for="b-sao">Sat Open</label><input id="b-sao" type="time" class="form-control" name="hours_sat_open"></div>
          <div class="col-6"><label class="form-label" for="b-sac">Sat Close</label><input id="b-sac" type="time" class="form-control" name="hours_sat_close"></div>
          <div class="col-6"><label class="form-label" for="b-suo">Sun Open</label><input id="b-suo" type="time" class="form-control" name="hours_sun_open"></div>
          <div class="col-6"><label class="form-label" for="b-suc">Sun Close</label><input id="b-suc" type="time" class="form-control" name="hours_sun_close"></div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="b-hours">Hours Label</label><input id="b-hours" class="form-control" name="hours_label" placeholder="Mon–Fri 8:30 AM – 6:00 PM"></div>
        <div class="mb-3">
          <label class="form-label">Services (one per line)</label>
          <div id="services-wrap"><input class="form-control mb-2" name="services[]" placeholder="Service…"></div>
          <button class="btn btn-sm btn-outline-secondary" type="button" onclick="addService()"><?= icon('plus', '', 14) ?> Add service</button>
        </div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="b-sort">Sort Order</label><input id="b-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="b-active" name="is_active" value="1" checked><label class="form-check-label" for="b-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Branch</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Branches</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>City</th><th>Name</th><th>Province</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$branches): ?><tr><td colspan="5" class="text-muted">No branches yet.</td></tr><?php endif; ?>
        <?php foreach ($branches as $b): ?>
        <tr>
          <td><?= e($b['city']) ?></td>
          <td><?= e(excerpt($b['name'], 40)) ?></td>
          <td><?= e($b['province']) ?></td>
          <td><?= !empty($b['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editBranch(<?= (int) $b['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'branches'; $id = (int) $b['id']; $isActive = !empty($b['is_active']); $redirect = '/branches'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var branchData = <?= json_encode($branches, JSON_UNESCAPED_SLASHES) ?>;
function addPhone(val) { var w = document.getElementById('phones-wrap'); var i = document.createElement('input'); i.className = 'form-control mb-2'; i.name = 'phones[]'; i.placeholder = '+94 …'; if (val) i.value = val; w.appendChild(i); }
function addService(val) { var w = document.getElementById('services-wrap'); var i = document.createElement('input'); i.className = 'form-control mb-2'; i.name = 'services[]'; i.placeholder = 'Service…'; if (val) i.value = val; w.appendChild(i); }
function setVal(id, v) { var el = document.getElementById(id); if (el) el.value = v == null ? '' : v; }
function editBranch(id) {
  var b = branchData.find(function (x) { return x.id == id; });
  if (!b) return;
  document.querySelector('[name="id"]').value = b.id;
  setVal('b-name', b.name); setVal('b-type', b.type); setVal('b-category', b.category);
  setVal('b-province', b.province); setVal('b-district', b.district); setVal('b-city', b.city);
  setVal('b-address', b.address); setVal('b-postal', b.postal); setVal('b-email', b.email);
  setVal('b-lat', b.lat); setVal('b-lng', b.lng);
  setVal('b-mfo', b.hours_mf_open); setVal('b-mfc', b.hours_mf_close);
  setVal('b-sao', b.hours_sat_open); setVal('b-sac', b.hours_sat_close);
  setVal('b-suo', b.hours_sun_open); setVal('b-suc', b.hours_sun_close);
  setVal('b-hours', b.hours_label); setVal('b-sort', b.sort_order || 0);
  document.getElementById('b-active').checked = b.is_active == 1;
  var pw = document.getElementById('phones-wrap'); pw.innerHTML = '';
  var phones = []; try { phones = JSON.parse(b.phones || '[]'); } catch (e) {}
  (phones.length ? phones : ['']).forEach(function (p) { addPhone(p); });
  var sw = document.getElementById('services-wrap'); sw.innerHTML = '';
  var services = []; try { services = JSON.parse(b.services || '[]'); } catch (e) {}
  (services.length ? services : ['']).forEach(function (s) { addService(s); });
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
