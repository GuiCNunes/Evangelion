<?php
  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawAdminMessages(array $messages, int $unreadCount, ?Session $session = null) { ?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Contact<br /><em>Messages.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn ghost sm">Dashboard</a>
      <a href="admin_users.php" class="btn ghost sm">Users</a>
      <a href="admin_classes.php" class="btn ghost sm">Classes</a>
      <a href="admin_equipment.php" class="btn ghost sm">Equipment</a>
      <a href="admin_analytics.php" class="btn ghost sm">Analytics</a>
      <a href="admin_messages.php" class="btn primary sm">
        Messages<?= $unreadCount > 0 ? ' (' . $unreadCount . ')' : '' ?>
      </a>
    </nav>

    <?php if (empty($messages)): ?>
      <div class="card wide">
        <div class="content">
          <p class="muted">No messages yet.</p>
        </div>
      </div>
    <?php else: ?>
      <?php foreach ($messages as $msg): ?>
        <article class="card wide msg-card <?= htmlspecialchars($msg->status) ?>">
          <header>
            <span><?= htmlspecialchars($msg->subject) ?></span>
            <h1><?= htmlspecialchars($msg->name) ?></h1>
          </header>
          <div class="content">
            <div class="msg-meta">
              <span class="msg-email"><?= htmlspecialchars($msg->email) ?></span>
              <div class="msg-badges">
                <span class="badge <?= $msg->status === 'unread' ? 'accent' : ($msg->status === 'replied' ? 'green' : 'muted') ?>">
                  <?= htmlspecialchars($msg->status) ?>
                </span>
                <span class="msg-date"><?= htmlspecialchars(substr($msg->createdAt, 0, 16)) ?></span>
              </div>
            </div>
            <p class="msg-body"><?= nl2br(htmlspecialchars($msg->message)) ?></p>
            <form method="post" action="../actions/action_admin_message.php" class="msg-form">
              <input type="hidden" name="csrf" value="<?= $session->generateCsrf() ?>">
              <input type="hidden" name="message_id" value="<?= $msg->id ?>">
              <div class="form-actions">
                <?php if ($msg->status !== 'unread'): ?>
                  <button type="submit" name="status" value="unread" class="btn ghost sm">Mark as Unread</button>
                <?php endif; ?>
                <?php if ($msg->status !== 'read'): ?>
                  <button type="submit" name="status" value="read" class="btn ghost sm">Mark as Read</button>
                <?php endif; ?>
                <?php if ($msg->status !== 'replied'): ?>
                  <button type="submit" name="status" value="replied" class="btn primary sm">Mark as Replied</button>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>
</main>
<?php } ?>
