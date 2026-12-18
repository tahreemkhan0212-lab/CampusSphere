<?php
require_once 'config.php'; require_admin(); $pdo=db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $action=$_POST['action']??'';
    if($action==='delete') { $st=$pdo->prepare('DELETE FROM students WHERE id=?'); $st->execute([(int)$_POST['id']]); flash('Student record deleted.'); header('Location: students.php'); exit; }
    $id=(int)($_POST['id']??0); $name=trim($_POST['full_name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??''); $course=trim($_POST['course']??''); $year=trim($_POST['year_level']??'');
    if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $course==='' || $year==='') flash('Please complete all required fields with a valid email.','error');
    else {
        try {
            if($id){$st=$pdo->prepare('UPDATE students SET full_name=?,email=?,phone=?,course=?,year_level=? WHERE id=?');$st->execute([$name,$email,$phone,$course,$year,$id]);flash('Student details updated.');}
            else{$st=$pdo->prepare('INSERT INTO students(full_name,email,phone,course,year_level) VALUES(?,?,?,?,?)');$st->execute([$name,$email,$phone,$course,$year]);flash('Student added successfully.');}
        } catch(PDOException $ex){flash($ex->getCode()==='23000'?'That email address is already registered.':'Unable to save student.','error');}
    }
    header('Location: students.php'); exit;
}
$edit=null;if(isset($_GET['edit'])){$st=$pdo->prepare('SELECT * FROM students WHERE id=?');$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$q=trim($_GET['q']??''); if($q!==''){$st=$pdo->prepare('SELECT * FROM students WHERE full_name LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY id DESC');$like="%$q%";$st->execute([$like,$like,$like]);$rows=$st->fetchAll();}else{$rows=$pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();}
$courseRows=$pdo->query('SELECT course_name FROM courses ORDER BY course_name')->fetchAll();
$pageTitle='Students';require 'header.php';
?>
<div class="section-heading"><div><h3>Student directory</h3><p class="muted">Create and maintain student records.</p></div><span class="count-label"><?=count($rows)?> records</span></div>
<div class="two-column">
<div class="panel form-panel"><h3><?=$edit?'Edit student':'Add a student'?></h3><p class="muted">Fields marked * are required.</p>
<form method="post" class="stack"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
<label>Full name *<input name="full_name" required maxlength="120" value="<?=e($edit['full_name']??'')?>"></label>
<label>Email address *<input type="email" name="email" required value="<?=e($edit['email']??'')?>"></label>
<label>Phone number<input name="phone" value="<?=e($edit['phone']??'')?>"></label>
<label>Course *<select name="course" required><option value="">Select course</option><?php foreach($courseRows as $c):?><option <?=($edit['course']??'')===$c['course_name']?'selected':''?> value="<?=e($c['course_name'])?>"><?=e($c['course_name'])?></option><?php endforeach;?></select></label>
<label>Academic year *<select name="year_level" required><option value="">Select year</option><?php foreach(['1st Year','2nd Year','3rd Year','4th Year'] as $y):?><option <?=($edit['year_level']??'')===$y?'selected':''?>><?=$y?></option><?php endforeach;?></select></label>
<button class="btn primary"><?=$edit?'Save changes':'Add student'?></button><?php if($edit):?><a class="btn subtle" href="students.php">Cancel edit</a><?php endif;?></form></div>
<div class="panel"><div class="panel-head"><h3>All students</h3><form class="search-form" method="get"><input name="q" value="<?=e($q)?>" placeholder="Search students..."><button class="btn subtle">Search</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Student</th><th>Course / Year</th><th>Actions</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="3" class="empty">No matching students found.</td></tr><?php endif;?>
<?php foreach($rows as $s):?><tr><td><b><?=e($s['full_name'])?></b><small class="cell-sub"><?=e($s['email'])?></small><small class="cell-sub"><?=e($s['phone'])?></small></td><td><?=e($s['course'])?><small class="cell-sub"><?=e($s['year_level'])?></small></td><td><div class="actions"><a class="action-link" href="students.php?edit=<?=$s['id']?>">Edit</a><form method="post" onsubmit="return confirm('Delete this student record?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$s['id']?>"><button class="action-link danger-link">Delete</button></form></div></td></tr><?php endforeach;?>
</tbody></table></div></div></div>
<?php require 'footer.php'; ?>
