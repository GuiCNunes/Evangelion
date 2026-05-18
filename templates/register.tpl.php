<?php function drawRegister() { ?>
<main class="login-main">
  <div class="card wide">
    <header>
      <span>join evangelion</span>
      <h1>create account</h1>
    </header>
    <div class="content">
      <form method="post" action="#">
        <div class="form">
          <label for="name">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            placeholder="Your Full Name"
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
            placeholder="yourhandle"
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
        <button type="submit" class="btn primary login">Create Account</button>
      </form>
    </div>
    <footer>
      <p>Already have an account? <a href="login.php">Log In</a></p>
    </footer>
  </div>
</main>
<?php } ?>
