<?php

$current_user = getUser() ?? null;

#Delete Blog

if (isset($_GET['delete'])) {
    $delete_id=$_GET['delete'];

    $db->prepare('DELETE FROM posts WHERE id=?')->execute([$delete_id]);
    header("Location: index.php?tab=blogs");
    exit;
}







# Add Blog && Update 

$title=$content=$status='';
$id = $_GET['update'] ?? null;

if ($id) {
    $stmt=$db->prepare('SELECT * from posts WHERE id = ?');
    $stmt-> execute([$id]);

    $edit_blogs= $stmt->fetch();

    $title= $edit_blogs['title'];
    $content = $edit_blogs['content'];
    $status = $edit_blogs['status'];

}



if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $title= $_POST['title'];
    $content= $_POST['content'];
    $status = $_POST['status'];

    if ($_POST['id']) {
        $stmt=$db->prepare('UPDATE posts SET title = ? , content = ? , status = ? WHERE id = ?');
        $stmt->execute([$title, $content, $status, $_POST['id']]);
    }else {
        $title= $_POST['title'];
        $content= $_POST['content'];
        $status = $_POST['status'];
        $stmt= $db->prepare('INSERT INTO posts (user_id, title , content, status) VALUES (?,?,?,?)');
        $stmt->execute([$current_user['id'],$title,$content,$status]);
    }

    header("Location: index.php?tab=blogs");
    exit;
}




#List Blogs
$blogs = $db->query('SELECT posts.*, users.fullname FROM posts INNER JOIN users ON posts.user_id = users.id')->fetchAll(PDO::FETCH_ASSOC);

?>



<form method="post" class="p-4 mb-4 rounded"
      style="background:#11161f; border:1px solid #232931; box-shadow:0 0 20px rgba(85,200,255,0.08);">

    <h4 class="text-info mb-3">
        <i class="bi bi-plus-circle"></i> Add New Blog Post
    </h4>

    <input type="hidden" name="id" value="<?=$id?>" >

    <div class="mb-3">
        <label class="form-label text-info">Title</label>
        <input type="text" name="title" id="title"
               class="form-control"
               style="background:#0d1218; border:1px solid #2e3641; color:#e6eaef;"
               placeholder="Enter log title..." required value="<?= htmlspecialchars($title) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label text-info">Content</label>
        <textarea name="content" id="Content"
                  class="form-control"
                  style="background:#0d1218; border:1px solid #2e3641; color:#e6eaef;"
                  rows="5"
                  placeholder="Enter system log data..." required><?= htmlspecialchars($content) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label text-info">Visibility Level</label>

        <div class="d-flex gap-4 mt-2">

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer; user-select:none;">
                <input type="radio" name="status" value="public" checked
                       style="accent-color:#47ffae;">
                <span class="text-success">[PUBLIC]</span>
            </label>

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer; user-select:none;">
                <input type="radio" name="status" value="private"
                       style="accent-color:#ff4d5c;">
                <span class="text-danger">[PRIVATE / ENCRYPTED]</span>
            </label>

        </div>
    </div>

  <?php $btnColor = $id ? '#47ffae' : '#5cd4ff';?>
<button type="submit" 
        name="add" 
        class="btn px-4 mt-3"
        style="
            background-color: transparent; 
            border: 1px solid <?= $btnColor ?>; 
            color: <?= $btnColor ?>; 
            box-shadow: 0 0 15px <?= $id ? 'rgba(71, 255, 174, 0.2)' : 'rgba(92, 212, 255, 0.2)' ?>;
            transition: all 0.3s ease;
        "
        onmouseover="this.style.backgroundColor='<?= $btnColor ?>'; this.style.color='#11161f'; this.style.boxShadow='0 0 25px <?= $btnColor ?>';"
        onmouseout="this.style.backgroundColor='transparent'; this.style.color='<?= $btnColor ?>'; this.style.boxShadow='0 0 15px <?= $id ? 'rgba(71, 255, 174, 0.2)' : 'rgba(92, 212, 255, 0.2)' ?>';"
        >

    <i class="bi <?= $id ? 'bi-pencil-square' : 'bi-upload' ?>"></i> 
    
    <?= $id ? ' Update' : ' Publish' ?>

</button>

</form>






<?php if(empty($blogs)): ?>
    
    <div class="alert alert-warning text-center">
        <i class="bi bi-exclamation-triangle"></i> No posts yet.
    </div>

<?php else: ?>

<div class="table-responsive">
    <table class="table table-dark table-striped table-hover align-middle"
           style="background:#0f141b; border:1px solid #232931;">

        <thead class="text-info" style="border-bottom:2px solid #47ffae;">
            <tr>
                <th>ID</th>
                <th>Posted By</th>
                <th>Title</th>
                <th>Content</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach($blogs as $blog): ?>
            <tr>
                <td><?= htmlspecialchars($blog['id']) ?></td>
                <td><?= htmlspecialchars($blog['fullname']) ?></td>
                <td><?= htmlspecialchars($blog['title']) ?></td>

                <td>
                    <div style="max-width:350px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        <?= htmlspecialchars($blog['content']) ?>
                    </div>
                </td>

                <td>
                    <?php if($blog['status'] == 'public'): ?>
                        <span class="badge bg-success">Public</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Private</span>
                    <?php endif; ?>
                </td>

                <td class="text-center">

                    <!-- DELETE -->
                    <a href="index.php?tab=blogs&delete=<?= $blog['id'] ?>"
                       class="btn btn-sm btn-outline-danger me-2"
                       onclick="return confirm('Do you want to delete this post?')"
                       title="Delete">
                        <i class="bi bi-trash"></i>
                    </a>

                    <!-- EDIT -->
                    <a href="index.php?tab=blogs&update=<?= $blog['id'] ?>"
                       class="btn btn-sm btn-outline-info"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>

<?php endif; ?>
