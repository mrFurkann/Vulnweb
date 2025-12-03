<?php
require '../includes/auth.php';
require '../includes/config.php';

$edit_id= $_GET['edit'] ?? null;
$stmt=$db->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$edit_id]);
$edit_post=$stmt->fetch();


if (isset($_GET['edit'])) {
    


}

?>


<form method="post">

    <label for="Title">Title:</label>
    <input type="text" name="title" id="Title" value="<?= $edit_post['title'] ?>">
    <label class="form-label text-info">Content</label>
    <textarea name="content" id="Content"
        class="form-control"
        rows="5"
        placeholder="Enter system log data..." required><?= htmlspecialchars($content) ?>
    </textarea>
     <label class="form-label text-info">Visibility Level</label>

        <div class="d-flex gap-4 mt-2">

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer; user-select:none;">
                <input type="radio" name="status" value="public" <?php if($edit_post['status']=="public"):?>checked<?php endif; ?>
                       style="accent-color:#47ffae;">
                <span class="text-success">[PUBLIC]</span>
            </label>

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer; user-select:none;">
                <input type="radio" name="status" value="private" <?php if($edit_post['status']=="private"):?>checked<?php endif; ?>
                       style="accent-color:#ff4d5c;">
                <span class="text-danger">[PRIVATE / ENCRYPTED]</span>
            </label>

        </div>
</form>