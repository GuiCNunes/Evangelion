<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawRegister(?Session $session = null) { ?>
<main class="login page centered">
  <div class="card wide">
    <header>
      <span>join evangelion</span>
      <h1>create account</h1>
    </header>
    <div class="content">
      <?php if ($session): foreach ($session->getMessages() as $msg): ?>
        <p class="message <?= htmlspecialchars($msg['type']) ?>">
          <?= htmlspecialchars($msg['text']) ?>
        </p>
      <?php endforeach; endif; ?>
      <form method="post" action="../actions/action_register.php">
        <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
        <div class="form">
          <label for="name">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            placeholder="Jonh Doe"
            autocomplete="name"
            required
          />
        </div>
        <div class="form">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            placeholder="jonhDoe"
            autocomplete="username"
            required
          />
        </div>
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
            autocomplete="new-password"
            required
          />
        </div>
        <div class="form">
          <label for="confirm_password">Confirm Password</label>
          <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            placeholder="••••••••"
            autocomplete="new-password"
            required
          />
        </div>
        <button type="submit" class="btn primary full">Create Account</button>
      </form>
    </div>
    <footer>
      <p>Already have an account? <a href="login.php">Log In</a></p>
    </footer>
  </div>
</main>
<?php } ?>
