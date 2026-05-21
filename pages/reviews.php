<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/review.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  $db = getDatabaseConnection();

  $activeType = isset($_GET['type']) ? trim($_GET['type']) : '';
  $reviews    = Review::getAllReviews($db, $activeType !== '' ? $activeType : null);
  $classTypes = Review::getDistinctClassTypes($db);

  $enrolledClasses = [];
  if ($session->isLoggedIn()) {
    $enrollments = Enrollment::getMemberEnrollments($db, $session->getId());
    foreach ($enrollments as $e) {
      if (!Review::hasReviewed($db, $session->getId(), $e->classId)) {
        $class = FitnessClass::getClass($db, $e->classId);
        if ($class) $enrolledClasses[] = $class;
      }
    }
  }

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/reviews.tpl.php');

  drawHeader($session, 'reviews');
  drawReviews($reviews, $classTypes, $activeType, $session, $enrolledClasses);
  drawFooter();
?>
