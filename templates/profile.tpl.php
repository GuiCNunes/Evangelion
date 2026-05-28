<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawProfile(User $user, ?Session $session = null) { ?>
<main class="profile page centered">
  <h1 class="display">your<br /><em>profile.</em></h1>
  <div class="card wide">
    <header>
      <span>your account</span>
      <h1>edit profile</h1>
    </header>
    <div class="content">

      <?php if ($session): foreach ($session->getMessages() as $msg): ?>
        <p class="message <?= htmlspecialchars($msg['type']) ?>">
          <?= htmlspecialchars($msg['text']) ?>
        </p>
      <?php endforeach; endif; ?>

      <form method="post" action="../actions/action_profile.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">

        <div class="form">
          <label>Profile Photo</label>
          <div class="current">
            <?php if ($user->photo): ?>
              <img src="<?= htmlspecialchars($user->photo) ?>"
                   alt="<?= htmlspecialchars($user->name) ?>"
                   class="photo lg" />
            <?php else: ?>
              <div class="photo lg placeholder">
                <?= htmlspecialchars(substr($user->name, 0, 1)) ?>
              </div>
            <?php endif; ?>
          </div>
          <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" />
        </div>

        <div class="form">
          <label for="name">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($user->name) ?>"
            required
          />
        </div>

        <div class="form">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            value="<?= htmlspecialchars($user->username) ?>"
            autocomplete="username"
            required
          />
        </div>

        <button type="submit" class="btn primary full">Save Changes</button>
      </form>

    </div>
  </div>

  <div class="card wide">
    <header>
      <span>security</span>
      <h1>change password</h1>
    </header>
    <div class="content">
      <form method="post" action="../actions/action_password.php">
        <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">

        <div class="form">
          <label for="current_password">Current Password</label>
          <input
            type="password"
            id="current_password"
            name="current_password"
            placeholder="••••••••"
            autocomplete="current-password"
            required
          />
        </div>

        <div class="form">
          <label for="new_password">New Password</label>
          <input
            type="password"
            id="new_password"
            name="new_password"
            placeholder="••••••••"
            autocomplete="new-password"
            required
          />
        </div>

        <div class="form">
          <label for="confirm_password">Confirm New Password</label>
          <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            placeholder="••••••••"
            autocomplete="new-password"
            required
          />
        </div>

        <button type="submit" class="btn primary full">Update Password</button>
      </form>
    </div>
  </div>

  <?php if ($user->isMember()): ?>
  <section class="plans section">
    <header>
      <span>membership</span>
      <h2>your plan</h2>
    </header>
    <?php drawPlanGrid(); ?>
  </section>
  <?php endif; ?>

</main>
<?php } ?>
