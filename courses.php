<?php
require_once 'config.php';require_admin();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';$id=(int)($_POST['id']??0);
 if($action==='delete'){$st=$pdo->prepare('DELETE FROM courses WHERE id=?');$st->execute([$id]);flash('Course deleted.');header('Location: courses.php');exit;}
 $name=trim($_POST['course_name']??'');$code=strtoupper(trim($_POST['course_code']??''));$duration=trim($_POST['duration']??'');$desc=trim($_POST['description']??'');
 if($name===''||$code===''||$duration==='')flash('Course name, code and duration are required.','error');
 else{try{if($id){$st=$pdo->prepare('UPDATE courses SET course_name=?,course_code=?,duration=?,description=? WHERE id=?');$st->execute([$name,$code,$duration,$desc,$id]);flash('Course updated.');}else{$st=$pdo->prepare('INSERT INTO courses(course_name,course_code,duration,description) VALUES(?,?,?,?)');$st->execute([$name,$code,$duration,$desc]);flash('Course added.');}}catch(PDOException $ex){flash('Course code already exists or could not be saved.','error');}}
 header('Location: courses.php');exit;
}
$edit=null;if(isset($_GET['edit'])){$st=$pdo->prepare('SELECT * FROM courses WHERE id=?');$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$rows=$pdo->query('SELECT * FROM courses ORDER BY course_name')->fetchAll();$pageTitle='Courses';require 'header.php';
?>
<div class="section-heading"><div><h3>Course catalogue</h3><p class="muted">Manage the programmes offered by your institution.</p></div><span class="count-label"><?=count($rows)?> courses</span></div>
<div class="two-column">
<div class="panel form-panel"><h3><?=$edit?'Edit course':'Add a course'?></h3><form method="post" class="stack"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><input type="hidden" name="action" value="save">
<label>Course name *<input name="course_name" required value="<?=e($edit['course_name']??'')?>"></label><label>Course code *<input name="course_code" required value="<?=e($edit['course_code']??'')?>"></label><label>Duration *<input name="duration" required placeholder="e.g. 3 Years" value="<?=e($edit['duration']??'')?>"></label><label>Description<textarea name="description" rows="4"><?=e($edit['description']??'')?></textarea></label><button class="btn primary"><?=$edit?'Save changes':'Add course'?></button><?php if($edit):?><a class="btn subtle" href="courses.php">Cancel</a><?php endif;?></form></div>
<div class="course-grid"><?php foreach($rows as $i=>$c):?><article class="course-card"><div class="course-top"><span class="course-symbol"><?=['✦','⌘','◈','▣','✧','◇'][$i%6]?></span><span class="pill"><?=e($c['course_code'])?></span></div><h3><?=e($c['course_name'])?></h3><p class="muted"><?=e($c['description'])?></p><div class="course-bottom"><span>◷ <?=e($c['duration'])?></span><div class="actions"><a class="action-link" href="courses.php?edit=<?=$c['id']?>">Edit</a><form method="post" onsubmit="return confirm('Delete this course?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$c['id']?>"><button class="action-link danger-link">Delete</button></form></div></div></article><?php endforeach;?></div></div>
<?php require 'footer.php'; ?>
