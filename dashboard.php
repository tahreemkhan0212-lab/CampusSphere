<?php
require_once 'config.php'; require_admin();
$pdo = db();
$students = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$courses = (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$notices = (int)$pdo->query('SELECT COUNT(*) FROM notices')->fetchColumn();
$recent = $pdo->query('SELECT * FROM students ORDER BY id DESC LIMIT 5')->fetchAll();
$pageTitle='Dashboard'; require 'header.php';
?>
<div class="welcome-panel"><div><p class="eyebrow light">YOUR CAMPUS AT A GLANCE</p><h1>Good to see you, <?=e($_SESSION['admin_name'])?>.</h1><p>Manage students, courses and campus updates from one place.</p><a class="btn white" href="students.php">Manage students <span>→</span></a></div><div class="welcome-art">✦</div></div>
<div class="stats-grid">
<div class="stat-card"><div class="stat-icon blue">♙</div><span>Total Students</span><strong><?=$students?></strong><small>Registered student records</small></div>
<div class="stat-card"><div class="stat-icon violet">▤</div><span>Available Courses</span><strong><?=$courses?></strong><small>Courses in the catalogue</small></div>
<div class="stat-card"><div class="stat-icon orange">▧</div><span>Campus Notices</span><strong><?=$notices?></strong><small>Published announcements</small></div>
</div>
<div class="section-heading"><div><h3>Recent student registrations</h3><p class="muted">The latest records added to your campus.</p></div><a class="text-link" href="students.php">View all students →</a></div>
<div class="panel table-wrap"><table><thead><tr><th>Student</th><th>Email</th><th>Course</th><th>Year</th></tr></thead><tbody>
<?php if(!$recent): ?><tr><td colspan="4" class="empty">No student records yet. Add your first student from the Students page.</td></tr><?php endif; ?>
<?php foreach($recent as $s): ?><tr><td><b><?=e($s['full_name'])?></b></td><td><?=e($s['email'])?></td><td><span class="pill"><?=e($s['course'])?></span></td><td><?=e($s['year_level'])?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require 'footer.php'; ?>
