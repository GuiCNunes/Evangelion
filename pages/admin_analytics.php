<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/equipment.class.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/admin_analytics.tpl.php');

  $db = getDatabaseConnection();

  $classes = FitnessClass::getClasses($db);
  usort($classes, fn($a, $b) => $b->enrolled - $a->enrolled);
  $topClasses = array_slice($classes, 0, 5);

  $equipment        = Equipment::getAll($db);
  $equipAvailable   = count(array_filter($equipment, fn($e) => $e->status === 'available'));
  $equipMaintenance = count(array_filter($equipment, fn($e) => $e->status === 'maintenance'));
  $equipUnavailable = count(array_filter($equipment, fn($e) => $e->status === 'unavailable'));

  $memberCount      = User::countByRole($db, 'member');
  $totalEnrollments = Enrollment::countAll($db);
  $activeMembers    = Enrollment::countActiveMembers($db);
  $classesAtCap     = count(array_filter($classes, fn($c) => $c->enrolled >= $c->capacity));

  drawHeader($session, 'admin');
  drawAdminAnalytics($topClasses, $memberCount, $activeMembers, $totalEnrollments, $classesAtCap, $equipAvailable, $equipMaintenance, $equipUnavailable, $session);
  drawFooter();
?>
