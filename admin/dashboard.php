<?php
/**
 * Admin Dashboard - PrimeTech Solutions
 * Protected: requires active admin session.
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo       = getPDO();
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$basePath  = getBasePath();

// Stats for overview cards
$totalMessages  = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$unreadMessages = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
$totalStaff     = (int) $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
$totalProjects  = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$totalServices  = (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn();

$activeTab = $_GET['tab'] ?? 'messages';
$allowedTabs = ['messages','content','staff','services','projects','contact','hero'];
if (!in_array($activeTab, $allowedTabs)) $activeTab = 'messages';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard â€” PrimeTech Solutions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= $basePath ?>/assets/css/custom.css">
<style>
  .tab-content { display: none; }
  .tab-content.active { display: block; }
  .admin-nav__link[data-tab="<?= e($activeTab) ?>"] { background: rgba(34,211,238,0.18); color: #fff; }
</style>
</head>
<body>

<div class="admin-layout">

  <!-- â”€â”€ Sidebar â”€â”€ -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar__header">
      <a href="<?= $basePath ?>/" class="admin-sidebar__logo" title="View public site">
        <img src="<?= $basePath ?>/assets/images/image_1.png" alt="PrimeTech Solutions"
             class="sidebar-logo-img"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="admin-sidebar__logo-mark" style="display:none;">PTS</div>
        <div class="admin-sidebar__logo-text">
          <strong>PrimeTech Solutions</strong>
          <span>Admin Panel</span>
        </div>
      </a>
    </div>

    <nav class="admin-nav">
      <div class="admin-nav__section-label">Management</div>

      <a href="?tab=messages" class="admin-nav__link" data-tab="messages">
        <i class="fas fa-inbox"></i> Messages
        <?php if ($unreadMessages > 0): ?>
          <span class="admin-nav__badge"><?= $unreadMessages ?></span>
        <?php endif; ?>
      </a>
      <a href="?tab=content" class="admin-nav__link" data-tab="content">
        <i class="fas fa-file-alt"></i> Site Content
      </a>
      <a href="?tab=staff" class="admin-nav__link" data-tab="staff">
        <i class="fas fa-users"></i> Staff
      </a>
      <a href="?tab=services" class="admin-nav__link" data-tab="services">
        <i class="fas fa-cogs"></i> Services
      </a>
      <a href="?tab=projects" class="admin-nav__link" data-tab="projects">
        <i class="fas fa-project-diagram"></i> Projects
      </a>
      <a href="?tab=contact" class="admin-nav__link" data-tab="contact">
        <i class="fas fa-address-card"></i> Contact &amp; Map
      </a>

      <a href="?tab=hero" class="admin-nav__link" data-tab="hero">
        <i class="fas fa-images"></i> Hero Slides
      </a>

      <div class="admin-nav__section-label" style="margin-top:var(--space-5);">Site</div>
      <a href="<?= $basePath ?>/" target="_blank" class="admin-nav__link">
        <i class="fas fa-external-link-alt"></i> View Public Site
      </a>
    </nav>

    <div class="admin-sidebar__footer">
      <a href="<?= $basePath ?>/admin/logout.php" class="admin-nav__link" style="color:rgba(255, 154, 2, 0.8);">
        <i class="fas fa-sign-out-alt"></i> Sign Out
      </a>
    </div>
  </aside>

  <!-- â”€â”€ Main â”€â”€ -->
  <div class="admin-main">

    <!-- Topbar -->
    <header class="admin-topbar">
      <div class="admin-topbar__title">
        <?php $tabLabels = ['messages'=>'Messages Inbox','content'=>'Site Content','staff'=>'Staff Manager','services'=>'Services Manager','projects'=>'Projects Manager','contact'=>'Contact &amp; Map Settings','hero'=>'Hero Slides Manager']; ?>
        <?= $tabLabels[$activeTab] ?? 'Dashboard' ?>
      </div>
      <div class="admin-topbar__user">
        <span><?= e($adminName) ?></span>
        <div class="admin-topbar__avatar"><?= mb_strtoupper(mb_substr($adminName, 0, 1)) ?></div>
      </div>
    </header>

    <div class="admin-content">

      <!-- â”€â”€ Overview Stats â”€â”€ -->
      <div class="admin-stat-grid">
        <div class="admin-stat-card">
          <div class="admin-stat-card__icon" style="background:rgba(34,211,238,0.12);color:var(--clr-cyan,#22d3ee);">
            <i class="fas fa-envelope"></i>
          </div>
          <div>
            <div class="admin-stat-card__num"><?= $totalMessages ?></div>
            <div class="admin-stat-card__label">Total Messages</div>
          </div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-card__icon" style="background:rgba(248,113,113,0.10);color:#f87171;">
            <i class="fas fa-bell"></i>
          </div>
          <div>
            <div class="admin-stat-card__num"><?= $unreadMessages ?></div>
            <div class="admin-stat-card__label">Unread</div>
          </div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-card__icon" style="background:rgba(96,165,250,0.10);color:#60a5fa;">
            <i class="fas fa-users"></i>
          </div>
          <div>
            <div class="admin-stat-card__num"><?= $totalStaff ?></div>
            <div class="admin-stat-card__label">Staff Members</div>
          </div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-card__icon" style="background:rgba(74,222,128,0.10);color:#4ade80;">
            <i class="fas fa-project-diagram"></i>
          </div>
          <div>
            <div class="admin-stat-card__num"><?= $totalProjects ?></div>
            <div class="admin-stat-card__label">Projects</div>
          </div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-card__icon" style="background:rgba(34,211,238,0.10);color:var(--clr-cyan-dark,#0891b2);">
            <i class="fas fa-cogs"></i>
          </div>
          <div>
            <div class="admin-stat-card__num"><?= $totalServices ?></div>
            <div class="admin-stat-card__label">Services</div>
          </div>
        </div>
      </div>

      <!-- Flash message from redirects -->
      <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert--success" style="margin-bottom:var(--space-7);">
          <i class="fas fa-check-circle"></i> <?= e(urldecode($_GET['success'])) ?>
        </div>
      <?php elseif (!empty($_GET['error'])): ?>
        <div class="alert alert--error" style="margin-bottom:var(--space-7);">
          <i class="fas fa-exclamation-circle"></i> <?= e(urldecode($_GET['error'])) ?>
        </div>
      <?php endif; ?>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: MESSAGES
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php if ($activeTab === 'messages'):
        $messages = $pdo->query('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC')->fetchAll();
      ?>
      <div class="admin-table-wrap">
        <div class="admin-table-header">
          <h3><i class="fas fa-inbox" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Client Messages</h3>
          <span style="font-size:var(--fs-sm);color:rgba(186,212,230,0.55);"><?= $totalMessages ?> total &middot; <?= $unreadMessages ?> unread</span>
        </div>
        <?php if ($messages): ?>
        <div style="overflow-x:auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Contact</th>
                <th>Location</th>
                <th>Message</th>
                <th>Received</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $msg): ?>
              <tr>
                <td>
                  <strong style="color:#f0f9ff;"><?= e($msg['full_name']) ?></strong>
                </td>
                <td>
                  <div style="font-size:var(--fs-xs);">
                    <div><?= e($msg['email']) ?></div>
                    <?php if ($msg['phone']): ?><div style="color:rgba(186,212,230,0.60);"><?= e($msg['phone']) ?></div><?php endif; ?>
                  </div>
                </td>
                <td style="font-size:var(--fs-xs);color:rgba(186,212,230,0.55);">
                  <?= e(implode(', ', array_filter([$msg['sector'], $msg['district'], $msg['province']]))) ?>
                </td>
                <td style="max-width:260px;">
                  <span title="<?= e($msg['message']) ?>"><?= e(truncate($msg['message'], 90)) ?></span>
                </td>
                <td style="font-size:var(--fs-xs);white-space:nowrap;color:rgba(186,212,230,0.55);">
                  <?= formatDate($msg['created_at']) ?>
                </td>
                <td>
                  <span class="badge badge--<?= $msg['is_read'] ? 'read' : 'unread' ?>">
                    <?= $msg['is_read'] ? 'Read' : 'Unread' ?>
                  </span>
                </td>
                <td>
                  <div style="display:flex;gap:var(--space-2);flex-wrap:wrap;">
                    <button class="btn btn--sm btn--outline"
                            onclick="openMessageModal(<?= htmlspecialchars(json_encode($msg), ENT_QUOTES) ?>)">
                      <i class="fas fa-eye"></i> View
                    </button>
                    <?php if (!$msg['is_read']): ?>
                    <a href="<?= $basePath ?>/admin/actions/message_action.php?action=read&id=<?= $msg['id'] ?>&<?= http_build_query(['_csrf' => csrfToken(), 'redirect' => 'messages']) ?>"
                       class="btn btn--sm btn--ghost" title="Mark as read">
                      <i class="fas fa-check"></i>
                    </a>
                    <?php endif; ?>
                    <a href="<?= $basePath ?>/admin/actions/message_action.php?action=delete&id=<?= $msg['id'] ?>&<?= http_build_query(['_csrf' => csrfToken()]) ?>"
                       class="btn btn--sm btn--danger"
                       data-confirm="Delete this message permanently?">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
          <div class="empty-state"><i class="fas fa-inbox"></i><p>No messages yet.</p></div>
        <?php endif; ?>
      </div>

      <!-- Message detail modal -->
      <div id="msg-modal" class="modal-overlay" role="dialog" aria-modal="true">
        <div class="modal" style="width:min(560px,100%);">
          <div class="modal__header">
            <span class="modal__title" id="msg-modal-name">Message</span>
            <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
          </div>
          <div class="modal__body" id="msg-modal-body" style="display:flex;flex-direction:column;gap:var(--space-5);"></div>
        </div>
      </div>
      <script>
      function openMessageModal(msg) {
        document.getElementById('msg-modal-name').textContent = msg.full_name;
        const body = document.getElementById('msg-modal-body');
        body.innerHTML = `
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;font-size:var(--fs-sm);">
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">Email</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.email}</div></div>
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">Phone</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.phone||'â€”'}</div></div>
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">Province</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.province||'â€”'}</div></div>
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">District</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.district||'â€”'}</div></div>
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">Sector</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.sector||'â€”'}</div></div>
            <div><strong style="color:var(--clr-cyan);font-size:var(--fs-xs);letter-spacing:.05em;text-transform:uppercase;">Received</strong><div style="color:rgba(240,249,255,0.80);margin-top:4px;">${msg.created_at}</div></div>
          </div>
          <div>
            <strong style="font-size:var(--fs-xs);color:var(--clr-cyan);letter-spacing:.05em;text-transform:uppercase;">Message</strong>
            <div style="margin-top:var(--space-3);padding:var(--space-5);background:rgba(34,211,238,0.06);border:1px solid rgba(34,211,238,0.18);border-radius:8px;font-size:var(--fs-sm);line-height:var(--lh-loose);color:rgba(240,249,255,0.88);white-space:pre-wrap;">${msg.message}</div>
          </div>`;
        document.getElementById('msg-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      </script>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: SITE CONTENT
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php elseif ($activeTab === 'content'):
        $contentRows = $pdo->query("SELECT * FROM site_content ORDER BY id")->fetchAll();
        $sections    = ['hero' => 'Hero / Home', 'about_who' => 'About â€” Who We Are', 'about_what' => 'About â€” What We Do'];
      ?>
      <div style="display:flex;flex-direction:column;gap:var(--space-8);">
        <?php foreach ($sections as $sec => $label):
          $row = null;
          foreach ($contentRows as $r) { if ($r['section'] === $sec) { $row = $r; break; } }
        ?>
        <div class="admin-table-wrap">
          <div class="admin-table-header">
            <h3><i class="fas fa-edit" style="color:var(--clr-cyan);margin-right:0.5rem;"></i><?= e($label) ?></h3>
          </div>
          <div style="padding:var(--card-pad);">
            <form method="POST" action="<?= $basePath ?>/admin/actions/content_save.php">
              <?= csrfField() ?>
              <input type="hidden" name="section" value="<?= e($sec) ?>">
              <div style="display:flex;flex-direction:column;gap:var(--space-5);">
                <div class="form-group">
                  <label class="form-label">Title</label>
                  <input type="text" name="title" class="form-control" value="<?= e($row['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Subtitle</label>
                  <input type="text" name="subtitle" class="form-control" value="<?= e($row['subtitle'] ?? '') ?>">
                </div>
                <div class="form-group">
                  <label class="form-label">Body Text</label>
                  <textarea name="body" class="form-control" rows="5"><?= e($row['body'] ?? '') ?></textarea>
                </div>
                <div>
                  <button type="submit" class="btn btn--primary">
                    <i class="fas fa-save"></i> Save Changes
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: STAFF
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php elseif ($activeTab === 'staff'):
        $staffList = $pdo->query('SELECT * FROM staff ORDER BY sort_order, id')->fetchAll();
      ?>
      <div class="admin-table-wrap" style="margin-bottom:var(--space-8);">
        <div class="admin-table-header">
          <h3><i class="fas fa-user-plus" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Add New Staff Member</h3>
        </div>
        <div style="padding:var(--card-pad);">
          <form method="POST" action="<?= $basePath ?>/admin/actions/staff_action.php" enctype="multipart/form-data">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="e.g. John Doe" required>
              </div>
              <div class="form-group">
                <label class="form-label">Role / Position</label>
                <input type="text" name="role" class="form-control" placeholder="e.g. Lead Developer" required>
              </div>
              <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="0" min="0">
              </div>
              <div class="form-group">
                <label class="form-label">Profile Photo</label>
                <input type="file" name="image" class="form-control" accept="image/*" data-preview="new-staff-preview">
                <img id="new-staff-preview" class="staff-img-preview" style="display:none;margin-top:0.5rem;" alt="Preview">
              </div>
            </div>
            <button type="submit" class="btn btn--primary" style="margin-top:var(--space-5);">
              <i class="fas fa-plus"></i> Add Staff Member
            </button>
          </form>
        </div>
      </div>

      <?php if ($staffList): ?>
      <div class="admin-table-wrap">
        <div class="admin-table-header">
          <h3>Current Staff (<?= count($staffList) ?>)</h3>
        </div>
        <div style="overflow-x:auto;">
          <table class="admin-table">
            <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($staffList as $s): ?>
              <tr>
                <td>
                  <?php if ($s['image'] && file_exists(__DIR__ . '/../uploads/staff/' . $s['image'])): ?>
                    <img src="<?= $basePath ?>/uploads/staff/<?= e($s['image']) ?>" class="staff-img-preview" alt="<?= e($s['full_name']) ?>">
                  <?php else: ?>
                    <div style="width:40px;height:40px;border-radius:50%;background:var(--clr-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:0.875rem;">
                      <?= mb_strtoupper(mb_substr($s['full_name'],0,1)) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td><strong><?= e($s['full_name']) ?></strong></td>
                <td><span style="color:rgba(186,212,230,0.60);"><?= e($s['role']) ?></span></td>
                <td><?= (int)$s['sort_order'] ?></td>
                <td>
                  <div style="display:flex;gap:var(--space-2);">
                    <button class="btn btn--sm btn--outline"
                            onclick="openEditStaff(<?= htmlspecialchars(json_encode($s), ENT_QUOTES) ?>)">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="<?= $basePath ?>/admin/actions/staff_action.php?action=delete&id=<?= $s['id'] ?>&_csrf=<?= e(csrfToken()) ?>"
                       class="btn btn--sm btn--danger" data-confirm="Delete <?= e($s['full_name']) ?>?">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Edit Staff Modal -->
      <div id="edit-staff-modal" class="modal-overlay" role="dialog" aria-modal="true">
        <div class="modal" style="width:min(520px,100%);">
          <div class="modal__header">
            <span class="modal__title">Edit Staff Member</span>
            <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
          </div>
          <div class="modal__body">
            <form method="POST" action="<?= $basePath ?>/admin/actions/staff_action.php" enctype="multipart/form-data"
                  style="display:flex;flex-direction:column;gap:var(--space-5);">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" id="edit-staff-id">
              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" id="edit-staff-name" class="form-control" required>
              </div>
              <div class="form-group">
                <label class="form-label">Role / Position</label>
                <input type="text" name="role" id="edit-staff-role" class="form-control" required>
              </div>
              <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="edit-staff-order" class="form-control" min="0">
              </div>
              <div class="form-group">
                <label class="form-label">Replace Photo (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*" data-preview="edit-staff-preview">
                <img id="edit-staff-preview" class="staff-img-preview" style="display:none;margin-top:0.5rem;" alt="Preview">
              </div>
              <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
          </div>
        </div>
      </div>
      <script>
      function openEditStaff(s) {
        document.getElementById('edit-staff-id').value    = s.id;
        document.getElementById('edit-staff-name').value  = s.full_name;
        document.getElementById('edit-staff-role').value  = s.role;
        document.getElementById('edit-staff-order').value = s.sort_order;
        document.getElementById('edit-staff-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      </script>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: SERVICES
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php elseif ($activeTab === 'services'):
        $serviceList = $pdo->query('SELECT * FROM services ORDER BY sort_order, id')->fetchAll();
      ?>
      <div class="admin-table-wrap" style="margin-bottom:var(--space-8);">
        <div class="admin-table-header">
          <h3><i class="fas fa-plus-circle" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Add New Service</h3>
        </div>
        <div style="padding:var(--card-pad);">
          <form method="POST" action="<?= $basePath ?>/admin/actions/service_action.php">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Service Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Mobile App Development" required>
              </div>
              <div class="form-group">
                <label class="form-label">Icon (Font Awesome class)</label>
                <input type="text" name="icon" class="form-control" placeholder="fa-mobile-alt" value="fa-code">
                <small style="color:rgba(186,212,230,0.55);font-size:var(--fs-xs);margin-top:4px;">
                  Use any class from <a href="https://fontawesome.com/icons" target="_blank" style="color:var(--clr-cyan);">fontawesome.com/icons</a>
                </small>
              </div>
              <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="0" min="0">
              </div>
            </div>
            <div class="form-group" style="margin-top:var(--space-4);">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Brief description of this serviceâ€¦"></textarea>
            </div>
            <button type="submit" class="btn btn--primary" style="margin-top:var(--space-5);">
              <i class="fas fa-plus"></i> Add Service
            </button>
          </form>
        </div>
      </div>

      <?php if ($serviceList): ?>
      <div class="admin-table-wrap">
        <div class="admin-table-header"><h3>All Services (<?= count($serviceList) ?>)</h3></div>
        <div style="overflow-x:auto;">
          <table class="admin-table">
            <thead><tr><th>Icon</th><th>Title</th><th>Description</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($serviceList as $svc): ?>
              <tr>
                <td>
                  <div style="width:38px;height:38px;border-radius:9px;background:linear-gradient(135deg,var(--clr-cyan-dark),var(--clr-cyan));display:flex;align-items:center;justify-content:center;color:#fff;">
                    <i class="fas <?= e($svc['icon']) ?>"></i>
                  </div>
                </td>
                <td><strong><?= e($svc['title']) ?></strong></td>
                <td style="max-width:260px;color:rgba(186,212,230,0.60);"><?= e(truncate($svc['description'],80)) ?></td>
                <td><?= (int)$svc['sort_order'] ?></td>
                <td>
                  <div style="display:flex;gap:var(--space-2);">
                    <button class="btn btn--sm btn--outline"
                            onclick="openEditService(<?= htmlspecialchars(json_encode($svc), ENT_QUOTES) ?>)">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="<?= $basePath ?>/admin/actions/service_action.php?action=delete&id=<?= $svc['id'] ?>&_csrf=<?= e(csrfToken()) ?>"
                       class="btn btn--sm btn--danger" data-confirm="Delete &quot;<?= e($svc['title']) ?>&quot;?">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Edit Service Modal -->
      <div id="edit-svc-modal" class="modal-overlay" role="dialog" aria-modal="true">
        <div class="modal" style="width:min(520px,100%);">
          <div class="modal__header">
            <span class="modal__title">Edit Service</span>
            <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
          </div>
          <div class="modal__body">
            <form method="POST" action="<?= $basePath ?>/admin/actions/service_action.php"
                  style="display:flex;flex-direction:column;gap:var(--space-5);">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" id="edit-svc-id">
              <div class="form-group">
                <label class="form-label">Service Title</label>
                <input type="text" name="title" id="edit-svc-title" class="form-control" required>
              </div>
              <div class="form-group">
                <label class="form-label">Icon (Font Awesome class)</label>
                <input type="text" name="icon" id="edit-svc-icon" class="form-control">
              </div>
              <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="edit-svc-order" class="form-control" min="0">
              </div>
              <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="edit-svc-desc" class="form-control" rows="4"></textarea>
              </div>
              <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
          </div>
        </div>
      </div>
      <script>
      function openEditService(s) {
        document.getElementById('edit-svc-id').value    = s.id;
        document.getElementById('edit-svc-title').value = s.title;
        document.getElementById('edit-svc-icon').value  = s.icon;
        document.getElementById('edit-svc-order').value = s.sort_order;
        document.getElementById('edit-svc-desc').value  = s.description;
        document.getElementById('edit-svc-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      </script>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: PROJECTS
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php elseif ($activeTab === 'projects'):
        $projectList = $pdo->query('SELECT * FROM projects ORDER BY sort_order, id')->fetchAll();
      ?>
      <div class="admin-table-wrap" style="margin-bottom:var(--space-8);">
        <div class="admin-table-header">
          <h3><i class="fas fa-plus-circle" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Add New Project</h3>
        </div>
        <div style="padding:var(--card-pad);">
          <form method="POST" action="<?= $basePath ?>/admin/actions/project_action.php" enctype="multipart/form-data">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Project Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. E-Commerce Platform" required>
              </div>
              <div class="form-group">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g. Web Application">
              </div>
              <div class="form-group">
                <label class="form-label">Project URL (optional)</label>
                <input type="url" name="url" class="form-control" placeholder="https://...">
              </div>
              <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="0" min="0">
              </div>
            </div>
            <div class="form-group" style="margin-top:var(--space-4);">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Describe the projectâ€¦"></textarea>
            </div>
            <div class="form-group" style="margin-top:var(--space-4);">
              <label class="form-label">Project Image</label>
              <input type="file" name="image" class="form-control" accept="image/*" data-preview="new-proj-preview">
              <img id="new-proj-preview" class="img-preview" style="display:none;margin-top:0.75rem;" alt="Preview">
            </div>
            <button type="submit" class="btn btn--primary" style="margin-top:var(--space-5);">
              <i class="fas fa-plus"></i> Add Project
            </button>
          </form>
        </div>
      </div>

      <?php if ($projectList): ?>
      <div class="admin-table-wrap">
        <div class="admin-table-header"><h3>All Projects (<?= count($projectList) ?>)</h3></div>
        <div style="overflow-x:auto;">
          <table class="admin-table">
            <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Description</th><th>URL</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($projectList as $proj): ?>
              <tr>
                <td>
                  <?php if ($proj['image'] && file_exists(__DIR__ . '/../uploads/projects/' . $proj['image'])): ?>
                    <img src="<?= $basePath ?>/uploads/projects/<?= e($proj['image']) ?>"
                         style="width:60px;height:44px;object-fit:cover;border-radius:6px;" alt="">
                  <?php else: ?>
                    <div style="width:60px;height:44px;border-radius:6px;background:rgba(34,211,238,0.06);border:1px solid rgba(34,211,238,0.14);display:flex;align-items:center;justify-content:center;color:rgba(34,211,238,0.45);">
                      <i class="fas fa-image"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td><strong><?= e($proj['title']) ?></strong></td>
                <td><?= e($proj['category'] ?: 'â€”') ?></td>
                <td style="max-width:220px;color:rgba(186,212,230,0.60);"><?= e(truncate($proj['description'],80)) ?></td>
                <td>
                  <?php if ($proj['url']): ?>
                    <a href="<?= e($proj['url']) ?>" target="_blank" style="color:var(--clr-cyan);font-size:var(--fs-xs);">
                      <i class="fas fa-external-link-alt"></i> Visit
                    </a>
                  <?php else: echo 'â€”'; endif; ?>
                </td>
                <td>
                  <div style="display:flex;gap:var(--space-2);">
                    <button class="btn btn--sm btn--outline"
                            onclick="openEditProject(<?= htmlspecialchars(json_encode($proj), ENT_QUOTES) ?>)">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="<?= $basePath ?>/admin/actions/project_action.php?action=delete&id=<?= $proj['id'] ?>&_csrf=<?= e(csrfToken()) ?>"
                       class="btn btn--sm btn--danger" data-confirm="Delete &quot;<?= e($proj['title']) ?>&quot;?">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Edit Project Modal -->
      <div id="edit-proj-modal" class="modal-overlay" role="dialog" aria-modal="true">
        <div class="modal" style="width:min(560px,100%);">
          <div class="modal__header">
            <span class="modal__title">Edit Project</span>
            <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
          </div>
          <div class="modal__body">
            <form method="POST" action="<?= $basePath ?>/admin/actions/project_action.php" enctype="multipart/form-data"
                  style="display:flex;flex-direction:column;gap:var(--space-5);">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" id="edit-proj-id">
              <div class="form-group">
                <label class="form-label">Title</label>
                <input type="text" name="title" id="edit-proj-title" class="form-control" required>
              </div>
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Category</label>
                  <input type="text" name="category" id="edit-proj-cat" class="form-control">
                </div>
                <div class="form-group">
                  <label class="form-label">Sort Order</label>
                  <input type="number" name="sort_order" id="edit-proj-order" class="form-control" min="0">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Project URL</label>
                <input type="url" name="url" id="edit-proj-url" class="form-control">
              </div>
              <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="edit-proj-desc" class="form-control" rows="4"></textarea>
              </div>
              <div class="form-group">
                <label class="form-label">Replace Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*" data-preview="edit-proj-preview">
                <img id="edit-proj-preview" class="img-preview" style="display:none;margin-top:0.5rem;" alt="">
              </div>
              <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
          </div>
        </div>
      </div>
      <script>
      function openEditProject(p) {
        document.getElementById('edit-proj-id').value    = p.id;
        document.getElementById('edit-proj-title').value = p.title;
        document.getElementById('edit-proj-cat').value   = p.category || '';
        document.getElementById('edit-proj-order').value = p.sort_order;
        document.getElementById('edit-proj-url').value   = p.url || '';
        document.getElementById('edit-proj-desc').value  = p.description || '';
        document.getElementById('edit-proj-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      </script>


      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           TAB: CONTACT & MAP
      â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <?php elseif ($activeTab === 'contact'):
        $ci = $pdo->query('SELECT * FROM contact_info LIMIT 1')->fetch() ?: [];
      ?>
      <div class="admin-table-wrap">
        <div class="admin-table-header">
          <h3><i class="fas fa-address-card" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Contact &amp; Map Settings</h3>
        </div>
        <div style="padding:var(--card-pad);">
          <form method="POST" action="<?= $basePath ?>/admin/actions/contact_save.php"
                style="display:flex;flex-direction:column;gap:var(--space-5);">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($ci['id'] ?? '') ?>">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control"
                       placeholder="+250 788 000 000" value="<?= e($ci['phone'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="info@primetechsolutions.rw" value="<?= e($ci['email'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">WhatsApp Number</label>
                <input type="text" name="whatsapp" class="form-control"
                       placeholder="+250 788 000 000" value="<?= e($ci['whatsapp'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">X (Twitter) Username</label>
                <input type="text" name="x_username" class="form-control"
                       placeholder="@PrimeTechRW" value="<?= e($ci['x_username'] ?? '') ?>">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control"
                     placeholder="Kigali, Rwanda" value="<?= e($ci['address'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Google Maps Embed URL or &lt;iframe&gt;</label>
              <textarea name="map_embed" class="form-control" rows="4"
                        placeholder="Paste the Google Maps share URL or the full <iframe> embed code hereâ€¦"><?= e($ci['map_embed'] ?? '') ?></textarea>
              <small style="color:rgba(186,212,230,0.55);font-size:var(--fs-xs);margin-top:4px;">
                In Google Maps â†’ Share â†’ Embed a map â†’ copy the URL or iframe src.
              </small>
            </div>
            <div>
              <button type="submit" class="btn btn--primary">
                <i class="fas fa-save"></i> Save Contact Info
              </button>
            </div>
          </form>
        </div>
      </div>

      <?php endif; /* end tab switch */ ?>
  </div><!-- /.admin-main -->
</div><!-- /.admin-layout -->

<script src="<?= $basePath ?>/assets/js/main.js"></script>
</body>
</html>

