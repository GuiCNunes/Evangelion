<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php
function renderStars(int $rating, string $class = '') : string {
    return '<span class="stars ' . htmlspecialchars($class) . '">'
         . str_repeat('★', $rating)
         . str_repeat('☆', 5 - $rating)
         . '</span>';
}

function drawReviews(
    array $reviews,
    array $classTypes,
    string $activeType,
    ?Session $session = null,
    array $enrolledClasses = array()
) { ?>

<main class="reviews page alt">
  <div class="container">

    <h1 class="display">What <em>our</em></br> athletes <em>say.</em></h1>

    <?php if (!empty($classTypes)): ?>
    <nav class="filters">
      <a href="reviews.php"
         class="btn sm <?= $activeType === '' ? 'primary' : 'ghost' ?>">
        All
      </a>
      <?php foreach ($classTypes as $type): ?>
        <a href="reviews.php?type=<?= urlencode($type) ?>"
           class="btn sm <?= $activeType === $type ? 'primary' : 'ghost' ?>">
          <?= htmlspecialchars($type) ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if (empty($reviews)): ?>
      <div class="empty">
        <p>No reviews yet<?= $activeType ? ' for ' . htmlspecialchars($activeType) : '' ?>.</p>
        <?php if (!$session || !$session->isLoggedIn()): ?>
          <a href="login.php" class="btn ghost sm">Log in to leave the first one</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($reviews as $review): ?>
          <article>
            <?= renderStars($review->rating) ?>

            <blockquote class="content">
              <?php if ($review->comment): ?>
                "<?= htmlspecialchars($review->comment) ?>"
              <?php else: ?>
                <em style="color: var(--color-text-muted)">No comment left.</em>
              <?php endif; ?>
            </blockquote>

            <footer class="meta">
              <div class="author">
                <span><?= htmlspecialchars($review->memberName ?? 'Anonymous') ?></span>
              </div>
              <?php if ($review->className): ?>
                <span class="badge accent"><?= htmlspecialchars($review->className) ?></span>
              <?php endif; ?>
            </footer>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <section class="submit">
      <?php if (!$session || !$session->isLoggedIn()): ?>

        <div class="card wide">
          <header>
            <span>share your experience</span>
            <h1>leave a review</h1>
          </header>
          <div class="content" style="text-align:center; padding-block: var(--space-10);">
            <p style="color:var(--color-text-secondary); margin-bottom:var(--space-6);">
              You need to be logged in to leave a review.
            </p>
            <a href="login.php" class="btn primary">Log In</a>
          </div>
        </div>

      <?php elseif (empty($enrolledClasses)): ?>

        <div class="card wide">
          <header>
            <span>share your experience</span>
            <h1>leave a review</h1>
          </header>
          <div class="content" style="text-align:center; padding-block: var(--space-10);">
            <p style="color:var(--color-text-secondary);">
              You have already reviewed all your enrolled classes, or you are not enrolled in any class yet.
            </p>
          </div>
        </div>

      <?php else: ?>

        <div class="card wide">
          <header>
            <span>share your experience</span>
            <h1>leave a review</h1>
          </header>
          <div class="content">
            <?php foreach ($session->getMessages() as $msg): ?>
              <p class="message <?= htmlspecialchars($msg['type']) ?>">
                <?= htmlspecialchars($msg['text']) ?>
              </p>
            <?php endforeach; ?>
            <form method="post" action="../actions/action_review.php">
              <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
              <div class="form">
                <label for="class_id">Class</label>
                <select id="class_id" name="class_id" required>
                  <option value="">Select a class...</option>
                  <?php foreach ($enrolledClasses as $class): ?>
                    <option value="<?= $class->id ?>">
                      <?= htmlspecialchars($class->name) ?> — <?= htmlspecialchars($class->dayOfWeek) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                  <option value="">Select a rating...</option>
                  <option value="5">★★★★★  Excellent</option>
                  <option value="4">★★★★☆  Good</option>
                  <option value="3">★★★☆☆  Average</option>
                  <option value="2">★★☆☆☆  Below average</option>
                  <option value="1">★☆☆☆☆  Poor</option>
                </select>
              </div>
              <div class="form">
                <label for="comment">Comment <span style="color:var(--color-text-muted); text-transform:none; font-weight:400">(optional)</span></label>
                <textarea id="comment" name="comment" placeholder="Share your experience..."></textarea>
              </div>
              <button type="submit" class="btn primary full">Submit Review</button>
            </form>
          </div>
        </div>

      <?php endif; ?>
    </section>

  </div>
</main>
<script src="../js/reviews.js"></script>
<?php } ?>
