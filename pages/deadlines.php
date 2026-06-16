<?php
$user = current_user();

$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? 'all';
$allowedStatuses = ['all', 'overdue', 'today', 'week', 'month', 'open', 'submitted', 'approved', 'rejected'];
if (!in_array($statusFilter, $allowedStatuses, true)) $statusFilter = 'all';

$where = [];
$params = [];
if ($user['role'] !== 'SUPERADMIN') {
    $where[] = "(pm.user_id = ? OR ta.user_id = ?)";
    $params[] = $user['id'];
    $params[] = $user['id'];
}
$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

$stmt = $pdo->prepare("
    SELECT DISTINCT t.id, t.title, t.deadline_at, t.status, t.description,
           p.id AS project_id, p.title AS project_title, p.status AS project_status,
           u.name AS creator_name,
           (SELECT GROUP_CONCAT(u2.name ORDER BY u2.name SEPARATOR ', ')
              FROM task_assignees ta2
              JOIN users u2 ON u2.id = ta2.user_id
              WHERE ta2.task_id = t.id) AS assignee_names
    FROM tasks t
    JOIN projects p ON p.id = t.project_id
    JOIN users u ON u.id = t.created_by
    LEFT JOIN project_members pm ON pm.project_id = p.id
    LEFT JOIN task_assignees ta ON ta.task_id = t.id
    {$whereSql}
    ORDER BY t.deadline_at ASC
    LIMIT 200
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

if ($search !== '') {
    $needle = strtolower($search);
    $rows = array_values(array_filter($rows, fn($r) =>
        str_contains(strtolower($r['title']), $needle) ||
        str_contains(strtolower($r['project_title']), $needle) ||
        str_contains(strtolower($r['assignee_names'] ?? ''), $needle)
    ));
}

$now = time();
$todayStart = strtotime('today');
$todayEnd   = strtotime('tomorrow') - 1;
$weekEnd    = strtotime('+7 days', $todayStart);
$monthEnd   = strtotime('+30 days', $todayStart);

$isOverdue = fn($r) => strtotime($r['deadline_at']) < $now && $r['status'] !== 'approved';
$isToday   = function($r) use ($todayStart, $todayEnd) {
    $t = strtotime($r['deadline_at']);
    return $t >= $todayStart && $t <= $todayEnd;
};
$isWeek    = function($r) use ($todayStart, $weekEnd) {
    $t = strtotime($r['deadline_at']);
    return $t >= $todayStart && $t <= $weekEnd;
};
$isMonth   = function($r) use ($todayStart, $monthEnd) {
    $t = strtotime($r['deadline_at']);
    return $t >= $todayStart && $t <= $monthEnd;
};

$overdueRows = array_values(array_filter($rows, $isOverdue));
$todayRows   = array_values(array_filter($rows, $isToday));
$weekRows    = array_values(array_filter($rows, $isWeek));
$monthRows   = array_values(array_filter($rows, $isMonth));
$upcomingRows = array_values(array_filter($rows, fn($r) => !$isOverdue($r)));

$totalActive  = count(array_filter($rows, fn($r) => $r['status'] !== 'approved'));
$totalApproved = count(array_filter($rows, fn($r) => $r['status'] === 'approved'));

$statusMeta = [
    'open'       => ['Berjalan',   '#3b82f6', 'bg-blue-50 text-blue-700'],
    'submitted'  => ['Review',     '#f59e0b', 'bg-amber-50 text-amber-700'],
    'approved'   => ['Selesai',    '#22c55e', 'bg-green-50 text-green-700'],
    'rejected'   => ['Revisi',     '#ef4444', 'bg-red-50 text-red-700'],
];

function deadline_days($date) {
    $diff = (int)ceil((strtotime($date) - time()) / 86400);
    if ($diff < 0) return ['overdue', abs($diff) . ' hari lewat', '#dc2626', 'bg-red-50 text-red-700'];
    if ($diff === 0) return ['today', 'Hari ini', '#f97316', 'bg-orange-50 text-orange-700'];
    if ($diff <= 3) return ['urgent', $diff . ' hari lagi', '#ea580c', 'bg-amber-50 text-amber-700'];
    if ($diff <= 7) return ['soon', $diff . ' hari lagi', '#2563eb', 'bg-blue-50 text-blue-700'];
    return ['normal', $diff . ' hari lagi', '#64748b', 'bg-slate-50 text-slate-600'];
}

function priority_from_deadline($date, $status) {
    if ($status === 'approved') return ['Rendah', 'bg-green-50 text-green-700'];
    $diff = (int)ceil((strtotime($date) - time()) / 86400);
    if ($diff < 0) return ['Mendesak', 'bg-red-50 text-red-700'];
    if ($diff <= 3) return ['Tinggi',  'bg-amber-50 text-amber-700'];
    if ($diff <= 7) return ['Sedang',  'bg-blue-50 text-blue-700'];
    return ['Rendah', 'bg-slate-50 text-slate-600'];
}

$canReminder = in_array($user['role'], ['SUPERADMIN', 'ADMIN', 'MODERATOR'], true);

$tabItems = [
    ['key' => 'all',      'label' => 'Semua',     'count' => count($rows)],
    ['key' => 'overdue',  'label' => 'Terlambat', 'count' => count($overdueRows)],
    ['key' => 'today',    'label' => 'Hari Ini',  'count' => count($todayRows)],
    ['key' => 'week',     'label' => 'Minggu Ini','count' => count($weekRows)],
    ['key' => 'month',    'label' => 'Bulan Ini', 'count' => count($monthRows)],
];

$filteredRows = match($statusFilter) {
    'overdue'   => $overdueRows,
    'today'     => $todayRows,
    'week'      => $weekRows,
    'month'     => $monthRows,
    'open'      => array_values(array_filter($rows, fn($r) => $r['status'] === 'open')),
    'submitted' => array_values(array_filter($rows, fn($r) => $r['status'] === 'submitted')),
    'approved'  => array_values(array_filter($rows, fn($r) => $r['status'] === 'approved')),
    'rejected'  => array_values(array_filter($rows, fn($r) => $r['status'] === 'rejected')),
    default     => $rows,
};
?>
<div class="deadline-page-v3">
  <header class="deadline-header-v3">
    <div>
      <p>Dashboard / Deadline / Pusat Deadline</p>
      <h2>Pusat Deadline</h2>
      <span>Pantau deadline semua task dan project yang Anda ikuti.</span>
    </div>
    <div>
      <?php if ($canReminder): ?>
        <button type="button" id="open-deadline-reminder" class="deadline-btn-primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Zm-8 13h4"/></svg>
          Buat Reminder
        </button>
      <?php endif; ?>
    </div>
  </header>

  <section class="deadline-kpis">
    <article class="deadline-kpi tone-red">
      <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 3h.01"/></svg></i>
      <div><small>Terlambat</small><b><?= count($overdueRows) ?></b><em>Butuh tindakan</em></div>
    </article>
    <article class="deadline-kpi tone-orange">
      <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v6l4 2"/></svg></i>
      <div><small>Hari Ini</small><b><?= count($todayRows) ?></b><em>Selesaikan sekarang</em></div>
    </article>
    <article class="deadline-kpi tone-blue">
      <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4m8-4v4M3 10h18"/></svg></i>
      <div><small>Minggu Ini</small><b><?= count($weekRows) ?></b><em>7 hari ke depan</em></div>
    </article>
    <article class="deadline-kpi tone-green">
      <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4m8-4v4M3 10h18"/></svg></i>
      <div><small>Bulan Ini</small><b><?= count($monthRows) ?></b><em>30 hari ke depan</em></div>
    </article>
    <article class="deadline-kpi tone-purple">
      <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H6v16h12V5h-3M9 3h6v4H9z"/><path d="m9 14 2 2 4-5"/></svg></i>
      <div><small>Total Task</small><b><?= count($rows) ?></b><em><?= $totalActive ?> aktif · <?= $totalApproved ?> selesai</em></div>
    </article>
  </section>

  <nav class="deadline-tabs" role="tablist">
    <?php foreach ($tabItems as $t): ?>
      <a class="<?= $statusFilter === $t['key'] ? 'active' : '' ?>" href="index.php?page=deadlines&status=<?= e($t['key']) ?>">
        <span><?= e($t['label']) ?></span>
        <b><?= e($t['count']) ?></b>
      </a>
    <?php endforeach; ?>
  </nav>

  <section class="deadline-toolbar">
    <form method="get">
      <input type="hidden" name="page" value="deadlines">
      <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
      <label class="deadline-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
        <input name="q" value="<?= e($search) ?>" placeholder="Cari task, project, atau assignee...">
      </label>
      <button type="submit" class="deadline-btn-secondary">Cari</button>
      <?php if ($search !== ''): ?>
        <a href="index.php?page=deadlines&status=<?= e($statusFilter) ?>" class="deadline-btn-ghost">Reset</a>
      <?php endif; ?>
    </form>
  </section>

  <?php if ($statusFilter === 'all' && $search === ''): ?>
    <?php
    $sections = [
      ['key' => 'overdue', 'label' => 'Terlambat', 'subtitle' => 'Task yang sudah melewati deadline', 'rows' => $overdueRows, 'tone' => 'red', 'icon' => '!'],
      ['key' => 'today',   'label' => 'Hari Ini',  'subtitle' => 'Task dengan deadline hari ini',     'rows' => $todayRows,   'tone' => 'orange', 'icon' => '◐'],
      ['key' => 'week',    'label' => 'Minggu Ini','subtitle' => 'Task dalam 7 hari ke depan',         'rows' => array_values(array_filter($weekRows, fn($r) => !$isOverdue($r) && !$isToday($r))), 'tone' => 'blue', 'icon' => '▣'],
    ];
    foreach ($sections as $section):
      if (empty($section['rows'])) continue;
    ?>
      <section class="deadline-section tone-<?= e($section['tone']) ?>">
        <header>
          <div>
            <i class="tone-<?= e($section['tone']) ?>"><?= e($section['icon']) ?></i>
            <h3><?= e($section['label']) ?> <span>(<?= count($section['rows']) ?>)</span></h3>
            <small><?= e($section['subtitle']) ?></small>
          </div>
          <a href="index.php?page=deadlines&status=<?= e($section['key']) ?>">Lihat semua →</a>
        </header>
        <div class="deadline-list-v3">
          <?php foreach (array_slice($section['rows'], 0, 5) as $row):
            [$urgencyKey, $urgencyLabel, $urgencyHex, $urgencyClass] = deadline_days($row['deadline_at']);
            [$priorityLabel, $priorityClass] = priority_from_deadline($row['deadline_at'], $row['status']);
            $metaStatus = $statusMeta[$row['status']] ?? ['—', '#94a3b8', 'bg-slate-50 text-slate-600'];
            $projectInitial = strtoupper(substr($row['project_title'], 0, 1));
          ?>
            <a class="deadline-row" href="actions/task-detail.php?id=<?= e($row['id']) ?>">
              <i class="deadline-row-icon tone-<?= e($section['tone']) ?>"><?= e($projectInitial) ?></i>
              <div class="deadline-row-main">
                <span class="deadline-row-label">Task</span>
                <b><?= e($row['title']) ?></b>
                <small>
                  <span>PRJ-<?= e(str_pad((string)$row['project_id'], 4, '0', STR_PAD_LEFT)) ?></span>
                  <i>•</i>
                  <span><?= e($row['project_title']) ?></span>
                  <?php if (!empty($row['assignee_names'])): ?>
                    <i>•</i>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg> <?= e($row['assignee_names']) ?></span>
                  <?php endif; ?>
                </small>
              </div>
              <div class="deadline-row-meta">
                <span class="deadline-pill <?= e($urgencyClass) ?>"><?= e($urgencyLabel) ?></span>
                <time>
                  <b><?= e(date('d M Y', strtotime($row['deadline_at']))) ?></b>
                  <small><?= e(date('H:i', strtotime($row['deadline_at']))) ?> WIB</small>
                </time>
                <span class="deadline-status <?= e($metaStatus[2]) ?>"><?= e($metaStatus[0]) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>

    <?php if (empty($overdueRows) && empty($todayRows) && empty($weekRows)): ?>
      <section class="deadline-empty">
        <i>✓</i>
        <h3>Tidak ada deadline mendesak</h3>
        <p>Semua task dalam kondisi aman. Tetap pantau progress project secara berkala.</p>
        <a href="index.php?page=projects">Lihat Semua Project</a>
      </section>
    <?php endif; ?>
  <?php else: ?>
    <section class="deadline-list-card">
      <header>
        <h3><?= count($filteredRows) ?> Task</h3>
        <span><?= e(ucfirst($statusFilter)) ?></span>
      </header>
      <div class="deadline-list-v3">
        <?php if (empty($filteredRows)): ?>
          <div class="deadline-list-empty">
            <i>⌕</i>
            <h4>Tidak ada task</h4>
            <p>Coba ubah filter atau kata kunci pencarian.</p>
          </div>
        <?php endif; ?>
        <?php foreach ($filteredRows as $row):
          [$urgencyKey, $urgencyLabel, $urgencyHex, $urgencyClass] = deadline_days($row['deadline_at']);
          $metaStatus = $statusMeta[$row['status']] ?? ['—', '#94a3b8', 'bg-slate-50 text-slate-600'];
          $projectInitial = strtoupper(substr($row['project_title'], 0, 1));
        ?>
          <a class="deadline-row" href="actions/task-detail.php?id=<?= e($row['id']) ?>">
            <i class="deadline-row-icon <?= $urgencyKey === 'overdue' ? 'tone-red' : ($urgencyKey === 'today' ? 'tone-orange' : 'tone-blue') ?>"><?= e($projectInitial) ?></i>
            <div class="deadline-row-main">
              <span class="deadline-row-label">Task</span>
              <b><?= e($row['title']) ?></b>
              <small>
                <span>PRJ-<?= e(str_pad((string)$row['project_id'], 4, '0', STR_PAD_LEFT)) ?></span>
                <i>•</i>
                <span><?= e($row['project_title']) ?></span>
                <?php if (!empty($row['assignee_names'])): ?>
                  <i>•</i>
                  <span><?= e($row['assignee_names']) ?></span>
                <?php endif; ?>
              </small>
            </div>
            <div class="deadline-row-meta">
              <span class="deadline-pill <?= e($urgencyClass) ?>"><?= e($urgencyLabel) ?></span>
              <time>
                <b><?= e(date('d M Y', strtotime($row['deadline_at']))) ?></b>
                <small><?= e(date('H:i', strtotime($row['deadline_at']))) ?> WIB</small>
              </time>
              <span class="deadline-status <?= e($metaStatus[2]) ?>"><?= e($metaStatus[0]) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php if ($canReminder): ?>
<div id="deadline-reminder-modal" class="deadline-modal-overlay">
  <div class="deadline-modal-panel">
    <div class="deadline-modal-header">
      <div>
        <p>Reminder Deadline</p>
        <h3>Kirim Reminder Deadline</h3>
        <span>Sistem akan mengirim notifikasi reminder ke semua assignee task yang overdue, deadline hari ini, atau dalam 3 hari ke depan.</span>
      </div>
      <button type="button" id="close-deadline-reminder" aria-label="Tutup">×</button>
    </div>
    <div class="deadline-modal-body">
      <div class="deadline-modal-stat tone-red">
        <b><?= count($overdueRows) ?></b>
        <small>Task Terlambat</small>
      </div>
      <div class="deadline-modal-stat tone-orange">
        <b><?= count($todayRows) ?></b>
        <small>Deadline Hari Ini</small>
      </div>
      <div class="deadline-modal-stat tone-blue">
        <b><?= count(array_filter($weekRows, fn($r) => (int)ceil((strtotime($r['deadline_at']) - time()) / 86400) <= 3 && strtotime($r['deadline_at']) >= time())) ?></b>
        <small>≤ 3 Hari Lagi</small>
      </div>
    </div>
    <form method="post" action="actions/deadline-reminder.php" class="deadline-modal-footer">
      <?= csrf_field() ?>
      <button type="button" id="cancel-deadline-reminder" class="deadline-btn-ghost">Batal</button>
      <button type="submit" class="deadline-btn-primary">Kirim Reminder</button>
    </form>
  </div>
</div>
<script>
(() => {
  const modal = document.getElementById('deadline-reminder-modal');
  const open  = document.getElementById('open-deadline-reminder');
  const close = document.getElementById('close-deadline-reminder');
  const cancel = document.getElementById('cancel-deadline-reminder');
  if (!modal) return;
  const show = () => { modal.classList.add('is-open'); document.body.style.overflow = 'hidden'; };
  const hide = () => { modal.classList.remove('is-open'); document.body.style.overflow = ''; };
  open?.addEventListener('click', show);
  close?.addEventListener('click', hide);
  cancel?.addEventListener('click', hide);
  modal.addEventListener('click', e => { if (e.target === modal) hide(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });
})();
</script>
<?php endif; ?>
