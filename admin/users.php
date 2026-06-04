<?php
// ============================================================
// PathFinder – Admin: Manage Users
// File: admin/users.php
// ============================================================
require_once '../config/config.php';
requireAdmin();

$error = $success = '';
$action = sanitize($_GET['action'] ?? '');
$gid    = (int)($_GET['id'] ?? 0);

if ($action && $gid) {
    if ($action === 'delete' && $gid !== (int)$_SESSION['user_id']) {
        dbExecute("DELETE FROM users WHERE id=? AND role='user'", 'i', $gid);
        $success = '✅ User deleted.';
    }
    if ($action === 'verify') {
        dbExecute('UPDATE users SET is_verified=1 WHERE id=?', 'i', $gid);
        $success = '✅ User verified and activated.';
    }
    if ($action === 'ban') {
        dbExecute('UPDATE users SET is_verified=0 WHERE id=? AND role="user"', 'i', $gid);
        $success = '⚠️ User deactivated.';
    }
}

$search    = sanitize($_GET['q']      ?? '');
$roleFilter= sanitize($_GET['role']   ?? '');
$statusFilter = sanitize($_GET['status'] ?? '');

$sql    = 'SELECT u.*,
           (SELECT COUNT(*) FROM results     WHERE user_id=u.id) AS tests,
           (SELECT COUNT(*) FROM user_skills WHERE user_id=u.id) AS skills
           FROM users u WHERE 1=1';
$params = [];
$types  = '';

if ($search) {
    $sql   .= ' AND (u.name LIKE ? OR u.email LIKE ?)';
    $params[]= "%$search%"; $params[]= "%$search%"; $types.='ss';
}
if ($roleFilter) {
    $sql   .= ' AND u.role=?';
    $params[]= $roleFilter; $types.='s';
}
if ($statusFilter !== '') {
    $sql   .= ' AND u.is_verified=?';
    $params[]= (int)$statusFilter; $types.='i';
}
$sql .= ' ORDER BY u.created_at DESC';
$users = $types ? dbFetchAll($sql, $types, ...$params) : dbFetchAll($sql);

$pageTitle = 'Manage Users';
$depth     = '../';
include '../includes/header.php';
?>

<?php if ($error):   echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
<?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>

<!-- Stat row -->
<div class="grid-3" style="margin-bottom:20px;">
  <?php
  $tu = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM users WHERE role='user'")['c']??0);
  $tv = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM users WHERE role='user' AND is_verified=1")['c']??0);
  $tp = $tu - $tv;
  ?>
  <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-label">Total Users</div><div class="stat-value"><?= $tu ?></div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--success)">✅</div><div class="stat-label">Verified</div><div class="stat-value" style="color:var(--success)"><?= $tv ?></div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--warn)">⏳</div><div class="stat-label">Pending</div><div class="stat-value" style="color:var(--warn)"><?= $tp ?></div></div>
</div>

<div class="card">
  <div class="section-header">
    <div><div class="section-title">👥 All Users</div><div class="section-sub"><?= count($users) ?> result<?= count($users)!==1?'s':'' ?></div></div>
  </div>

  <!-- Filters -->
  <form method="GET" style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;align-items:flex-end;">
    <div>
      <label class="form-label">Search</label>
      <input class="form-control" type="text" name="q" placeholder="Name or email..." value="<?= htmlspecialchars($search) ?>" style="max-width:220px;">
    </div>
    <div>
      <label class="form-label">Role</label>
      <select class="form-control" name="role" style="width:auto;">
        <option value="">All roles</option>
        <option value="user"  <?= $roleFilter==='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $roleFilter==='admin'?'selected':'' ?>>Admin</option>
      </select>
    </div>
    <div>
      <label class="form-label">Status</label>
      <select class="form-control" name="status" style="width:auto;">
        <option value="">All</option>
        <option value="1" <?= $statusFilter==='1'?'selected':'' ?>>Verified</option>
        <option value="0" <?= $statusFilter==='0'?'selected':'' ?>>Pending</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="users.php" class="btn btn-outline btn-sm">Clear</a>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th><th>User</th><th>Email</th><th>Phone</th>
          <th>Role</th><th>Status</th><th>Tests</th><th>Skills</th><th>Joined</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $u): ?>
        <tr>
          <td style="color:var(--text2);"><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar" style="width:32px;height:32px;font-size:12px;"><?= avatarInitials($u['name']) ?></div>
              <span style="font-weight:600;"><?= htmlspecialchars($u['name']) ?></span>
            </div>
          </td>
          <td style="font-size:13px;color:var(--text2);"><?= htmlspecialchars($u['email']) ?></td>
          <td style="font-size:13px;color:var(--text2);"><?= htmlspecialchars($u['phone']) ?></td>
          <td><span class="badge badge-<?= $u['role']==='admin'?'danger':'primary' ?>"><?= $u['role']==='admin'?'🛡️ Admin':'🎓 User' ?></span></td>
          <td><span class="badge badge-<?= $u['is_verified']?'success':'warn' ?>"><?= $u['is_verified']?'✅ Active':'⏳ Pending' ?></span></td>
          <td style="text-align:center;font-weight:700;"><?= $u['tests'] ?></td>
          <td style="text-align:center;font-weight:700;"><?= $u['skills'] ?></td>
          <td style="font-size:12px;color:var(--text2);"><?= formatDate($u['created_at'],'d M Y') ?></td>
          <td>
            <div style="display:flex;gap:5px;flex-wrap:wrap;">
              <?php if (!$u['is_verified']): ?>
              <a href="users.php?action=verify&id=<?= $u['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Verify this user?')">✅</a>
              <?php elseif ($u['role']==='user'): ?>
              <a href="users.php?action=ban&id=<?= $u['id'] ?>" class="btn btn-warn btn-sm" onclick="return confirm('Deactivate user?')" title="Deactivate">⛔</a>
              <?php endif; ?>
              <?php if ($u['id']!==(int)$_SESSION['user_id'] && $u['role']!=='admin'): ?>
              <a href="users.php?action=delete&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user permanently? This cannot be undone.')">🗑️</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
        <tr><td colspan="10" style="text-align:center;padding:40px;color:var(--text2);">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
