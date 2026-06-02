<?php
declare(strict_types=1);

require __DIR__ . '/../config.php';
require __DIR__ . '/../lib/functions.php';

session_start();
$csrf = csrf_token();

$logged = isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;

function admin_redirect(): void {
  header('Location: index.php');
  exit;
}

if (!$logged && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
  if (!csrf_check($_POST['csrf'] ?? null)) {
    $err = 'Session expired. Refresh and try again.';
  } else {
    $pass = (string)($_POST['password'] ?? '');
    if ($pass === ADMIN_PASSWORD) {
      $_SESSION['admin_logged'] = true;
      admin_redirect();
    } else {
      $err = 'Wrong password.';
    }
  }
}

if ($logged && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  if (!csrf_check($_POST['csrf'] ?? null)) {
    $err = 'Session expired. Refresh and try again.';
  } else {
    $blocked = get_blocked_dates();

    if ($_POST['action'] === 'add_single') {
      $date = trim((string)($_POST['date'] ?? ''));
      if (validate_date($date) && !in_array($date, $blocked, true)) {
        $blocked[] = $date;
        sort($blocked);
        json_write(BLOCKED_DATES_FILE, $blocked);
        $msg = 'Date blocked.';
      } else {
        $err = 'Invalid date or already blocked.';
      }
    }

    if ($_POST['action'] === 'add_range') {
      $from = trim((string)($_POST['from'] ?? ''));
      $to = trim((string)($_POST['to'] ?? ''));
      if (validate_date($from) && validate_date($to)) {
        $d1 = new DateTime($from);
        $d2 = new DateTime($to);
        if ($d1 > $d2) { $tmp = $d1; $d1 = $d2; $d2 = $tmp; }
        $iter = clone $d1;
        while ($iter <= $d2) {
          $dd = $iter->format('Y-m-d');
          if (!in_array($dd, $blocked, true)) $blocked[] = $dd;
          $iter->modify('+1 day');
        }
        sort($blocked);
        json_write(BLOCKED_DATES_FILE, $blocked);
        $msg = 'Range blocked.';
      } else {
        $err = 'Invalid range.';
      }
    }

    if ($_POST['action'] === 'remove') {
      $date = trim((string)($_POST['date'] ?? ''));
      $blocked = array_values(array_filter($blocked, fn($d) => $d !== $date));
      json_write(BLOCKED_DATES_FILE, $blocked);
      $msg = 'Date removed.';
    }

    if ($_POST['action'] === 'mark_request') {
      $id = trim((string)($_POST['id'] ?? ''));
      $status = trim((string)($_POST['status'] ?? ''));
      $allowed = ['pending','confirmed','declined'];
      if ($id && in_array($status, $allowed, true)) {
        $list = json_read(REQUESTS_FILE, []);
        if (!is_array($list)) $list = [];
        foreach ($list as &$r) {
          if (isset($r['id']) && $r['id'] === $id) {
            $r['status'] = $status;
          }
        }
        json_write(REQUESTS_FILE, $list);
        $msg = 'Request updated.';
      } else {
        $err = 'Invalid request update.';
      }
    }

    if ($_POST['action'] === 'block_from_request') {
      $date = trim((string)($_POST['date'] ?? ''));
      if (validate_date($date) && !in_array($date, $blocked, true)) {
        $blocked[] = $date;
        sort($blocked);
        json_write(BLOCKED_DATES_FILE, $blocked);
        $msg = 'Date blocked.';
      } else {
        $err = 'Invalid date or already blocked.';
      }
    }

    if ($_POST['action'] === 'delete_request') {
      $id = trim((string)($_POST['id'] ?? ''));
      if ($id !== '') {
        $list = json_read(REQUESTS_FILE, []);
        if (!is_array($list)) $list = [];
        $before = count($list);
        $list = array_values(array_filter($list, fn($r) => (string)($r['id'] ?? '') !== $id));
        json_write(REQUESTS_FILE, $list);
        $msg = count($list) < $before ? 'Request deleted.' : 'Request not found.';
      } else {
        $err = 'Invalid request id.';
      }
    }
  }
}

$blocked = get_blocked_dates();
$requests = json_read(REQUESTS_FILE, []);
if (!is_array($requests)) $requests = [];

// sort requests by submitted_at desc (if present)
usort($requests, function($a, $b){
  $ta = $a['submitted_at'] ?? '';
  $tb = $b['submitted_at'] ?? '';
  return strcmp($tb, $ta);
});
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — <?php echo h(SITE_NAME); ?></title>
  <link rel="stylesheet" href="../assets/style.css?v=2"/>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <strong><?php echo h(SITE_NAME); ?> ADMIN</strong>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn" href="../">← Sito</a>
        <?php if ($logged): ?>
          <a class="btn danger" href="logout.php">Logout</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($msg)): ?>
      <div class="notice success"><?php echo h($msg); ?></div>
    <?php endif; ?>
    <?php if (!empty($err)): ?>
      <div class="notice error"><?php echo h($err); ?></div>
    <?php endif; ?>

    <?php if (!$logged): ?>
      <div class="card">
        <div class="inner">
          <h1 class="h1">Login</h1>
          <p class="sub">Inserisci la password admin per gestire le date.</p>

          <form method="post">
            <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
            <input type="hidden" name="action" value="login"/>
            <div class="input">
              <label for="password">Password</label>
              <input id="password" name="password" type="password" required>
            </div>
            <button class="btn primary" type="submit">Accedi</button>
            <small class="help">Suggerimento: cambia la password in <code>config.php</code></small>
          </form>
        </div>
      </div>
    <?php else: ?>

      <div class="hero" style="grid-template-columns: 1fr 1fr;">
        <div class="card">
          <div class="inner">
            <h1 class="h1" style="font-size:28px">Blocca date</h1>
            <p class="sub">Queste date risultano occupate nel calendario.</p>

            <form method="post" style="margin-top:14px">
              <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
              <input type="hidden" name="action" value="add_single"/>
              <div class="grid2">
                <div class="input">
                  <label for="date">Data singola</label>
                  <input id="date" name="date" type="date" required>
                </div>
                <div class="input" style="justify-content:flex-end">
                  <label>&nbsp;</label>
                  <button class="btn primary" type="submit">Blocca</button>
                </div>
              </div>
            </form>

            <form method="post" style="margin-top:8px">
              <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
              <input type="hidden" name="action" value="add_range"/>
              <div class="grid2">
                <div class="input">
                  <label for="from">Da</label>
                  <input id="from" name="from" type="date" required>
                </div>
                <div class="input">
                  <label for="to">A</label>
                  <input id="to" name="to" type="date" required>
                </div>
              </div>
              <button class="btn primary" type="submit">Blocca intervallo</button>
            </form>

            <div style="margin-top:16px">
              <div class="notice">
                <strong>Date bloccate:</strong><br><br>
                <?php if (empty($blocked)): ?>
                  <span style="color:var(--muted)">Nessuna data bloccata.</span>
                <?php else: ?>
                  <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <?php foreach ($blocked as $d): ?>
                      <form method="post" style="margin:0">
                        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
                        <input type="hidden" name="action" value="remove"/>
                        <input type="hidden" name="date" value="<?php echo h($d); ?>"/>
                        <button class="btn danger" type="submit" title="Rimuovi"><?php echo h($d); ?> ✕</button>
                      </form>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="inner">
            <h1 class="h1" style="font-size:28px">Richieste</h1>
            <p class="sub">Le richieste inviate dal sito (status: pending/confirmed/declined).</p>

            <?php if (empty($requests)): ?>
              <div class="notice">Nessuna richiesta al momento.</div>
            <?php else: ?>
              <?php foreach ($requests as $r): ?>
                <div class="notice" style="margin-bottom:12px">
                  <strong><?php echo h(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')); ?></strong>
                  <div style="color:var(--muted); font-size:12px; margin-top:6px">
                    <?php echo h($r['submitted_at'] ?? ''); ?> — <?php echo h($r['ip'] ?? ''); ?>
                  </div>
                  <div style="margin-top:10px">
                    <div><span style="color:var(--muted)">Date:</span> <?php echo h($r['date'] ?? ''); ?></div>
                    <div><span style="color:var(--muted)">Time:</span> <?php echo h($r['time'] ?? ''); ?></div>
                    <div><span style="color:var(--muted)">Participants:</span> <?php echo h($r['participants'] ?? ''); ?></div>
                    <div><span style="color:var(--muted)">Email:</span> <?php echo h($r['email'] ?? ''); ?></div>
                    <div><span style="color:var(--muted)">Phone:</span> <?php echo h($r['phone'] ?? ''); ?></div>
                    <?php if (!empty($r['notes'])): ?>
                      <div style="margin-top:8px"><span style="color:var(--muted)">Notes:</span> <?php echo h($r['notes']); ?></div>
                    <?php endif; ?>
                    <div style="margin-top:8px"><span style="color:var(--muted)">Status:</span> <strong><?php echo h($r['status'] ?? 'pending'); ?></strong></div>
                  </div>

                  <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:12px">
                    <form method="post" style="margin:0">
                      <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
                      <input type="hidden" name="action" value="mark_request"/>
                      <input type="hidden" name="id" value="<?php echo h($r['id'] ?? ''); ?>"/>
                      <input type="hidden" name="status" value="confirmed"/>
                      <button class="btn primary" type="submit">Confirm</button>
                    </form>
                    <form method="post" style="margin:0">
                      <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
                      <input type="hidden" name="action" value="mark_request"/>
                      <input type="hidden" name="id" value="<?php echo h($r['id'] ?? ''); ?>"/>
                      <input type="hidden" name="status" value="declined"/>
                      <button class="btn danger" type="submit">Decline</button>
                    </form>

                    <form method="post" style="margin:0">
                      <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
                      <input type="hidden" name="action" value="block_from_request"/>
                      <input type="hidden" name="date" value="<?php echo h($r['date'] ?? ''); ?>"/>
                      <button class="btn" type="submit">Block date</button>
                    </form>
                    <form method="post" style="margin:0" onsubmit="return confirm('Delete this request permanently?');">
                      <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
                      <input type="hidden" name="action" value="delete_request"/>
                      <input type="hidden" name="id" value="<?php echo h($r['id'] ?? ''); ?>"/>
                      <button class="btn danger" type="submit">Delete</button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

    <?php endif; ?>

    <div class="footer">
      <div>© <?php echo date('Y'); ?> <?php echo h(SITE_NAME); ?> — Admin</div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="../privacy.php">Privacy</a>
        <a href="../policy.php">Policy</a>
      </div>
    </div>
  </div>
</body>
</html>
