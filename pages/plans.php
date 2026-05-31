<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  $currentPlan = null;
  if ($session->isLoggedIn()) {
    require_once(__DIR__ . '/../database/connection.db.php');
    require_once(__DIR__ . '/../database/user.class.php');
    $db = getDatabaseConnection();
    $user = User::getUser($db, $session->getId());
    if ($user) $currentPlan = $user->plan;
  }

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/plans.tpl.php');
  drawHeader($session, 'plans');
  drawPlans($currentPlan, $session);
  drawFooter();
?>
