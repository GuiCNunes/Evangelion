<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawProfile(User $user, array $trainerClasses = [], ?Session $session = null) { ?>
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

  <?php if ($user->isTrainer()): ?>

  <div class="card wide">
    <header>
      <span>public profile</span>
      <h1>Trainer Info</h1>
    </header>
    <div class="content">
      <form method="post" action="../actions/action_trainer_profile.php">
        <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
        <div class="form">
          <label for="bio">Bio</label>
          <textarea id="bio" name="bio" placeholder="Tell members about yourself..."><?= htmlspecialchars($user->bio ?? '') ?></textarea>
        </div>
        <div class="form">
          <label for="specialization">Specializations <span style="text-transform:none; font-weight:400">(comma-separated)</span></label>
          <input type="text" id="specialization" name="specialization"
                 value="<?= htmlspecialchars($user->specialization ?? '') ?>"
                 placeholder="Yoga, HIIT, Pilates" />
        </div>
        <div class="form">
          <label for="certifications">Certifications</label>
          <input type="text" id="certifications" name="certifications"
                 value="<?= htmlspecialchars($user->certifications ?? '') ?>"
                 placeholder="ACE, NASM..." />
        </div>
        <button type="submit" class="btn primary full">Save Trainer Info</button>
      </form>
    </div>
  </div>

  <?php if (!empty($trainerClasses)): ?>
  <div class="card wide">
    <header>
      <span>assigned classes</span>
      <h1>Your Schedule</h1>
    </header>
    <div class="content">
      <div class="tablescroll"><div class="admintable">
        <div class="row head">
          <span>Class</span>
          <span>Type</span>
          <span>Day</span>
          <span>Time</span>
          <span>Spots</span>
          <span></span>
        </div>
        <?php foreach ($trainerClasses as $class): ?>
        <div class="row">
          <span><?= htmlspecialchars($class->name) ?></span>
          <span><span class="badge accent sm"><?= htmlspecialchars($class->type) ?></span></span>
          <span class="muted"><?= htmlspecialchars($class->dayOfWeek) ?></span>
          <span class="mono"><?= htmlspecialchars($class->startTime) ?>–<?= htmlspecialchars($class->endTime) ?></span>
          <span class="mono"><?= $class->enrolled ?>/<?= $class->capacity ?></span>
          <span class="actions"><a href="roster.php?class=<?= $class->id ?>" class="btn ghost sm">Roster</a></span>
        </div>
        <?php endforeach; ?>
      </div></div>
    </div>
  </div>
  <?php endif; ?>

  <?php endif; ?>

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
