<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawContact(?Session $session = null) { ?>
<main class="contact page">
  <div class="container">

    <div class="split">

      <div class="info">
        <span class="eyebrow">get in touch</span>
        <h1>contact <em>us</em></h1>
        <p>
          Have a question, a suggestion, or just want to say hello?
          We'd (not) love to hear from you.
        </p>

        <div class="details">
          <div class="item">
            <p class="label">Address</p>
            <p>Rua Dr. Cristiano Ronaldo</p>
            <p>4400-123 Porto, Portugal</p>
          </div>
          <div class="item">
            <p class="label">Email</p>
            <p>info@evangelion.gym</p>
          </div>
          <div class="item">
            <p class="label">Phone</p>
            <p>+351 111 111 111</p>
          </div>
          <div class="item">
            <p class="label">Hours</p>
            <p>Monday / Friday: 06:00 / 22:00</p>
            <p>Saturday / Sunday: 08:00 / 20:00</p>
          </div>
        </div>
      </div>

      <div class="card wide">
        <header>
          <span>send a message</span>
          <h1>feedback</h1>
        </header>
        <div class="content">
          <?php if ($session): foreach ($session->getMessages() as $msg): ?>
            <p class="message <?= htmlspecialchars($msg['type']) ?>">
              <?= htmlspecialchars($msg['text']) ?>
            </p>
          <?php endforeach; endif; ?>
          <form method="post" action="../actions/action_contact.php">
            <input type="hidden" name="csrf" value="<?= $session ? $session->generateCsrf() : '' ?>">
            <div class="form">
              <label for="name">Name</label>
              <input
                type="text"
                id="name"
                name="name"
                placeholder="Your name"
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
                required
              />
            </div>
            <div class="form">
              <label for="subject">Subject</label>
              <select id="subject" name="subject" required>
                <option value="">Select a topic...</option>
                <option value="general">General</option>
                <option value="membership">Membership</option>
                <option value="classes">Classes &amp; Schedule</option>
                <option value="trainers">Trainers</option>
                <option value="feedback">Feedback</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="form">
              <label for="message">Message</label>
              <textarea
                id="message"
                name="message"
                placeholder="Write your message here..."
                required
              ></textarea>
            </div>
            <button type="submit" class="btn primary full">Send Message</button>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>
<script src="../js/contact.js"></script>
<?php } ?>
