<?php
$user = current_user();
$filter = $_GET['filter'] ?? 'all';
$type = $_GET['type'] ?? 'all';
$selectedId = (int)($_GET['id'] ?? 0);
$allowedFilters = ['all','unread','read'];
if (!in_array($filter, $allowedFilters, true)) $filter = 'all';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $notificationId = (int)($_POST['notification_id'] ?? 0);
    if ($action === 'mark_all_read') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        $stmt->execute([$user['id']]);
    } elseif ($action === 'clear_read') {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ? AND is_read = 1");
        $stmt->execute([$user['id']]);
    } elseif ($action === 'mark_one_read') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$notificationId, $user['id']]);
    } elseif ($action === 'delete_one') {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        $stmt->execute([$notificationId, $user['id']]);
        if ($selectedId === $notificationId) $selectedId = 0;
    }
    redirect(app_url('index.php?' . http_build_query([
        'page' => 'notifications',
        'filter' => $filter,
        'type' => $type,
        'id' => $selectedId,
    ])));
}

$stmt = $pdo->prepare("
    SELECT n.*, p.title project_title, t.title task_title
    FROM notifications n
    LEFT JOIN projects p ON p.id = n.project_id
    LEFT JOIN tasks t ON t.id = n.task_id
    WHERE n.user_id = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$user['id']]);
$allNotifications = $stmt->fetchAll();

$totalCount = count($allNotifications);
$unreadCount = count(array_filter($allNotifications, fn($n) => !(int)$n['is_read']));
$readCount = $totalCount - $unreadCount;
$typeLabels = ['all'=>'Semua Notifikasi','submit'=>'Submit','comment'=>'Komentar','project'=>'Project','task'=>'Task','deadline'=>'Deadline','reject'=>'Reject','approved'=>'Verified','general'=>'Umum','system'=>'Sistem','important'=>'Penting'];
$typeCounts = [];
foreach ($allNotifications as $n) {
    $notificationType = get_notification_type($n['title'], $n['message']);
    $typeCounts[$notificationType] = ($typeCounts[$notificationType] ?? 0) + 1;
}
$rows = array_values(array_filter($allNotifications, function($n) use ($filter,$type) {
    $statusMatches = $filter === 'all' || ($filter === 'unread' && !(int)$n['is_read']) || ($filter === 'read' && (int)$n['is_read']);
    return $statusMatches && ($type === 'all' || get_notification_type($n['title'], $n['message']) === $type);
}));

$perPage = 10;
$totalPages = max(1, (int)ceil(count($rows) / $perPage));
$currentPage = min(max(1, (int)($_GET['p'] ?? 1)), $totalPages);
$pageRows = array_slice($rows, ($currentPage - 1) * $perPage, $perPage);
if (!$selectedId && $pageRows) $selectedId = (int)$pageRows[0]['id'];
$selected = null;
foreach ($allNotifications as $n) if ((int)$n['id'] === $selectedId) $selected = $n;

$notificationUrl = function(array $changes = []) use ($filter,$type,$selectedId) {
    return app_url('index.php?' . http_build_query(array_merge(['page'=>'notifications','filter'=>$filter,'type'=>$type,'id'=>$selectedId], $changes)));
};
$tones = ['approved'=>'green','deadline'=>'orange','project'=>'blue','task'=>'green','submit'=>'green','comment'=>'purple','reject'=>'red','general'=>'slate','system'=>'purple','important'=>'red'];
$iconSymbols = ['approved'=>'&#10003;','deadline'=>'&#9889;','project'=>'&#9733;','task'=>'&#9998;','submit'=>'&#9650;','comment'=>'&#9993;','reject'=>'&#10007;','general'=>'&#9679;','system'=>'&#9881;','important'=>'&#9829;'];

$filterGroups = [
    ['status' => true, 'items' => [
        ['key'=>'all', 'label'=>'Semua Notifikasi', 'count'=>$totalCount, 'icon'=>'ion-all'],
        ['key'=>'unread', 'label'=>'Belum Dibaca', 'count'=>$unreadCount, 'icon'=>'ion-unread'],
        ['key'=>'read', 'label'=>'Sudah Dibaca', 'count'=>$readCount, 'icon'=>'ion-read'],
    ]],
    ['status' => false, 'items' => [
        ['key'=>'important', 'label'=>'Penting', 'count'=>$typeCounts['important']??0, 'icon'=>'ion-penting'],
        ['key'=>'system', 'label'=>'Sistem', 'count'=>$typeCounts['system']??0, 'icon'=>'ion-sistem'],
        ['key'=>'project', 'label'=>'Project', 'count'=>$typeCounts['project']??0, 'icon'=>'ion-project'],
        ['key'=>'task', 'label'=>'Task', 'count'=>$typeCounts['task']??0, 'icon'=>'ion-task'],
        ['key'=>'general', 'label'=>'Lainnya', 'count'=>$typeCounts['general']??0, 'icon'=>'ion-lainnya'],
    ]],
];
?>
<div class="notification-center-page">
  <header class="notification-center-header">
    <div>
      <p>Dashboard &gt; Notification &gt; Notification Center</p>
      <h2>Notification Center</h2>
      <span>Pusat semua notifikasi sistem. Pantau, tandai, dan kelola notifikasi Anda.</span>
    </div>
    <form method="post">
      <?= csrf_field() ?>
      <button name="action" value="mark_all_read">&#10003; Tandai Semua Dibaca</button>
    </form>
  </header>

  <section class="notification-center-layout">
    <!-- Filter Panel -->
    <aside class="notification-filter-panel">
      <h3>Filter Notifikasi</h3>
      <?php foreach ($filterGroups as $group): ?>
        <nav>
          <?php foreach ($group['items'] as $item): 
            $isActive = $group['status'] ? ($filter === $item['key']) : ($type === $item['key']);
            $href = $group['status'] 
              ? $notificationUrl(['filter'=>$item['key'],'p'=>1,'id'=>0]) 
              : $notificationUrl(['type'=>$item['key'],'p'=>1,'id'=>0]);
          ?>
            <a class="<?= $isActive ? 'active' : '' ?>" href="<?= e($href) ?>">
              <i class="<?= e($item['icon']) ?>"><?= $iconSymbols[$item['key']] ?? '&#9679;' ?></i>
              <span><?= e($item['label']) ?></span>
              <b><?= e($item['count']) ?></b>
            </a>
          <?php endforeach; ?>
        </nav>
      <?php endforeach; ?>

      <div class="notification-advanced-filter">
        <h3>Filter Lanjutan</h3>
        <form method="get">
          <input type="hidden" name="page" value="notifications">
          <input type="hidden" name="filter" value="<?= e($filter) ?>">
          <select name="type" onchange="this.form.submit()">
            <?php foreach($typeLabels as $key=>$label): ?>
              <option value="<?= e($key) ?>" <?= $type===$key?'selected':'' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <a href="<?= e(app_url('index.php?page=notifications')) ?>">&#8635; Reset Filter</a>
        <form method="post" onsubmit="return confirm('Hapus semua notifikasi yang sudah dibaca?')">
          <?= csrf_field() ?>
          <button name="action" value="clear_read">Bersihkan Terbaca</button>
        </form>
      </div>
    </aside>

    <!-- Inbox Panel -->
    <section class="notification-inbox-panel">
      <header>
        <h3><?= e(count($rows)) ?> Notifikasi</h3>
        <span>Terbaru di Atas</span>
      </header>
      <div class="notification-list">
        <?php if(!$pageRows): ?>
          <div class="notification-empty">
            <h3>Data Tidak Ditemukan</h3>
            <p>Belum ada notifikasi untuk filter ini.</p>
            <a href="<?= e(app_url('index.php?page=notifications')) ?>">Reset Filter</a>
          </div>
        <?php else: ?>
          <?php foreach ($pageRows as $n): 
            $nType = get_notification_type($n['title'],$n['message']);
            $tone = $tones[$nType] ?? 'slate';
            $isUnread = !(int)$n['is_read'];
          ?>
            <a class="notification-list-item <?= $isUnread ? 'unread' : '' ?> <?= $selectedId === (int)$n['id'] ? 'selected' : '' ?>" 
               href="<?= e($notificationUrl(['id'=>$n['id']])) ?>">
              <i class="tone-<?= e($tone) ?>"><?= $iconSymbols[$nType] ?? '&#9679;' ?></i>
              <span>
                <b><?= e($n['title']) ?></b>
                <small><?= e($n['message']) ?></small>
                <em>
                  <?php if($n['project_title']): ?>
                    <span class="notif-tag tag-project"><?= e($n['project_title']) ?></span>
                  <?php endif; ?>
                  <?php if($n['task_id']): ?>
                    <span class="notif-tag tag-task">Task</span>
                  <?php endif; ?>
                  <?php if($n['project_id'] && !$n['task_id']): ?>
                    <span class="notif-tag tag-project">Project</span>
                  <?php endif; ?>
                </em>
              </span>
              <time><?= e(date('d M, H:i', strtotime($n['created_at']))) ?></time>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <?php if($totalPages > 1): ?>
        <footer>
          <span>Halaman <?= e($currentPage) ?> dari <?= e($totalPages) ?></span>
          <nav>
            <?php for($p = 1; $p <= $totalPages; $p++): ?>
              <a class="<?= $p === $currentPage ? 'active' : '' ?>" href="<?= e($notificationUrl(['p'=>$p,'id'=>0])) ?>"><?= e($p) ?></a>
            <?php endfor; ?>
          </nav>
          <b><?= e($perPage) ?> / halaman</b>
        </footer>
      <?php endif; ?>
    </section>

    <!-- Detail Panel -->
    <aside class="notification-detail-panel">
      <h3>Detail Notifikasi</h3>
      <?php if($selected): 
        $selectedType = get_notification_type($selected['title'],$selected['message']);
        $selectedTone = $tones[$selectedType] ?? 'slate';
        $targetUrl = ($selected['task_id']||$selected['project_id']) ? 'actions/notification-open.php?id='.(int)$selected['id'] : '';
        $senderInitials = '';
        $senderName = 'Sistem';
        $senderRole = 'System';
        if($selected['title'] && preg_match('/([A-Z][a-z]+)/', $selected['title'], $m)) {
          $senderName = $m[1];
          $senderInitials = strtoupper(substr($m[1],0,2));
        }
      ?>
        <div class="notification-detail-icon tone-<?= e($selectedTone) ?>">
          <?= $iconSymbols[$selectedType] ?? '&#9679;' ?>
        </div>
        <div style="text-align:center;padding:0 20px;">
          <span class="notification-detail-type tone-<?= e($selectedTone) ?>"><?= e($typeLabels[$selectedType] ?? 'Umum') ?></span>
        </div>
        <h4><?= e($selected['title']) ?></h4>

        <dl>
          <div>
            <dt>Dari</dt>
            <dd>
              <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                <div class="notification-sender-avatar" style="width:32px;height:32px;font-size:11px;">
                  <?= e($senderInitials ?: 'SY') ?>
                </div>
                <div style="text-align:left;">
                  <b style="font-size:12px;font-weight:800;"><?= e($senderName) ?></b>
                  <small style="display:block;color:#64748b;font-size:10px;">Project Manager</small>
                </div>
              </div>
            </dd>
          </div>
          <div>
            <dt>Waktu</dt>
            <dd><?= e(date('d M Y, H:i', strtotime($selected['created_at']))) ?> WIB</dd>
          </div>
          <div>
            <dt>Status</dt>
            <dd><?= (int)$selected['is_read'] ? 'Sudah Dibaca' : 'Belum Dibaca' ?></dd>
          </div>
          <?php if($selected['project_title']): ?>
            <div>
              <dt>Project</dt>
              <dd><a href="#"><?= e($selected['project_title']) ?></a></dd>
            </div>
          <?php endif; ?>
          <?php if($selected['task_title']): ?>
            <div>
              <dt>Task</dt>
              <dd><a href="#"><?= e($selected['task_title']) ?></a></dd>
            </div>
          <?php endif; ?>
        </dl>

        <div class="notification-message">
          <b>Pesan</b>
          <p><?= nl2br(e($selected['message'])) ?></p>
        </div>

        <div class="notification-detail-actions">
          <?php if(!(int)$selected['is_read']): ?>
            <form method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="notification_id" value="<?= e($selected['id']) ?>">
              <button class="primary" name="action" value="mark_one_read">&#10003; Tandai sebagai Dibaca</button>
            </form>
          <?php endif; ?>
          <?php if($targetUrl): ?>
            <a href="<?= e($targetUrl) ?>">&#9734; Tandai sebagai Penting</a>
          <?php endif; ?>
          <form method="post" onsubmit="return confirm('Hapus notifikasi ini?')">
            <?= csrf_field() ?>
            <input type="hidden" name="notification_id" value="<?= e($selected['id']) ?>">
            <button class="btn-delete" name="action" value="delete_one">&#128465; Hapus Notifikasi</button>
          </form>
        </div>
      <?php else: ?>
        <div class="notification-empty" style="min-height:300px;">
          <h3>Pilih Notifikasi</h3>
          <p>Pilih notifikasi dari daftar untuk melihat detail.</p>
        </div>
      <?php endif; ?>
    </aside>
  </section>
</div>
