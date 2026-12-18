<?php
require_once 'config.php';require_admin();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';$id=(int)($_POST['id']??0);
 if($action==='delete'){$st=$pdo->prepare('DELETE FROM notices WHERE id=?');$st->execute([$id]);flash('Notice deleted.');header('Location: notices.php');exit;}
 $title=trim($_POST['title']??'');$message=trim($_POST['message']??'');$date=$_POST['publish_date']??'';
 if($title===''||$message===''||$date==='')flash('Please complete all notice fields.','error');
 else{if($id){$st=$pdo->prepare('UPDATE notices SET title=?,message=?,publish_date=? WHERE id=?');$st->execute([$title,$message,$date,$id]);flash('Notice updated.');}else{$st=$pdo->prepare('INSERT INTO notices(title,message,publish_date) VALUES(?,?,?)');$st->execute([$title,$message,$date]);flash('Notice published.');}}
 header('Location: notices.php');exit;
}
$edit=null;if(isset($_GET['edit'])){$st=$pdo->prepare('SELECT * FROM notices WHERE id=?');$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$rows=$pdo->query('SELECT * FROM notices ORDER BY publish_date DESC,id DESC')->fetchAll();$pageTitle='Notices';require 'header.php';
?>
<div class="section-heading"><div><h3>Campus noticeboard</h3><p class="muted">Publish important updates and announcements.</p></div><span class="count-label"><?=count($rows)?> notices</span></div>
<div class="two-column notice-layout"><div class="panel form-panel"><h3><?=$edit?'Edit notice':'Create a notice'?></h3><form method="post" class="stack"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><input type="hidden" name="action" value="save"><label>Notice title *<input name="title" required value="<?=e($edit['title']??'')?>"></label><label>Message *<textarea name="message" rows="5" required><?=e($edit['message']??'')?></textarea></label><label>Publish date *<input type="date" name="publish_date" required value="<?=e($edit['publish_date']??date('Y-m-d'))?>"></label><button class="btn primary"><?=$edit?'Save changes':'Publish notice'?></button><?php if($edit):?><a class="btn subtle" href="notices.php">Cancel</a><?php endif;?></form></div>
<div class="notice-list"><?php foreach($rows as $n):?><article class="panel notice-card"><div class="notice-date"><?=date('d M Y',strtotime($n['publish_date']))?></div><h3><?=e($n['title'])?></h3><p><?=nl2br(e($n['message']))?></p><div class="actions"><a class="action-link" href="notices.php?edit=<?=$n['id']?>">Edit</a><form method="post" onsubmit="return confirm('Delete this notice?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$n['id']?>"><button class="action-link danger-link">Delete</button></form></div></article><?php endforeach;?><?php if(!$rows):?><div class="panel empty">No notices yet.</div><?php endif;?></div></div>
<?php require 'footer.php'; ?>
