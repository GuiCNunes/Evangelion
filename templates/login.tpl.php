<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawLogin(?Session $session = null) { ?>
<main class="login page centered">
  <div class="card wide">
    <header>
      <span>welcome back</span>
      <h1>log in</h1>
    </header>
    <div class="content">
      <?php if ($session): foreach ($session->getMessages() as $msg): ?>
        <p class="message <?= htmlspecialchars($msg['type']) ?>">
          <?= htmlspecialchars($msg['text']) ?>
        </p>
      <?php endforeach; endif; ?>
      <form method="post" action="../actions/action_login.php">
        <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
        <div class="form">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="your@email.com"
            autocomplete="email"
            required
          />
        </div>
        <div class="form">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="••••••••"
            autocomplete="current-password"
            required
          />
          <div class="form forgot">
            <a href="#">Forgot password?</a>
          </div>
        </div>
        <button type="submit" class="btn primary full">Log In</button>
      </form>
    </div>
    <footer>
      <p>Don't have an account? <a href="register.php">Join Now</a></p>
    </footer>
  </div>
</main>
<?php } ?>
