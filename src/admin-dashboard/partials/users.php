<?php

//DELETE

if (isset($_GET['delete'])) {
    $delete_id= $_GET['delete'] ?? null;
    $db->prepare("DELETE FROM users WHERE id=?")->execute([$delete_id]);
    header('Location: index.php?tab=users');
    exit;

    //Burada Foreign hatası var bunu daha sonra proje sonuna doğru düzelt bir kullancııcnı post u varsa silmiyor foreign olduğu için

    
}

#Update
$fullname=$email=$role='';
$id=$_GET['update'] ?? null;
if ($id) {
    $stmt=$db->prepare('SELECT users.fullname, users.email , users.role FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $edit_user=$stmt->fetch();

    $fullname= $edit_user['fullname'];
    $email = $edit_user['email'];
    $role = $edit_user['role'];
}


if ($_SERVER['REQUEST_METHOD']=== 'POST' && isset($_POST['add'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    if ($_POST['id']) {
        $stmt=$db->prepare('UPDATE users SET fullname = ? , email= ? , role= ? WHERE id = ?');
        $stmt->execute([$fullname,$email,$role,$_POST['id']]);
    }else{
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $role = $_POST['role'];

        $stmt=$db->prepare('INSERT INTO users (fullname,email,password,role) VALUES (?,?,?,?)');
        $stmt->execute([$fullname,$email,"123",$role]); // Şifreyi default olarak verdim kullanıcı profil ekranından değiştirebilir olucak.

    }

    header("Location: index.php?tab=users");
    exit;
}




#Users List

$users=$db->query('SELECT users.id, users.fullname, users.email, users.role  from users')->fetchAll(PDO::FETCH_ASSOC);

?>


<form method="post" class="p-4 mb-4 rounded"
      style="background:#11161f; border:1px solid #232931; box-shadow:0 0 20px rgba(85,200,255,0.08);">

    <h4 class="text-info mb-3">
        <i class="bi bi-person-gear"></i> <?= $id ? "Edit User" : "Add User" ?>
    </h4>

    <input type="hidden" name="id" value="<?= $id ?>">

    <!-- Fullname -->
    <div class="mb-3">
        <label class="form-label text-info">Fullname</label>
        <input type="text" name="fullname"
               class="form-control"
               style="background:#0d1218; border:1px solid #2e3641; color:#e6eaef;"
               placeholder="Enter fullname..."
               required
               value="<?= htmlspecialchars($fullname) ?>">
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label text-info">Email</label>
        <input type="email" name="email"
               class="form-control"
               style="background:#0d1218; border:1px solid #2e3641; color:#e6eaef;"
               placeholder="Enter email..."
               required
               value="<?= htmlspecialchars($email) ?>">
    </div>

    <!-- ROLE Radio Buttons -->
    <div class="mb-3">
        <label class="form-label text-info">Role</label>

        <div class="d-flex gap-4 mt-2">

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer;">
                <input type="radio" name="role" value="user"
                       style="accent-color:#47ffae;"
                       <?php if($role=='user'):?> checked <?php endif;?>>
                <span class="text-success">User</span>
            </label>
            

            <label class="radio-option d-flex align-items-center gap-2"
                style="cursor:pointer;">
                <input type="radio" name="role" value="author"
                        style="accent-color:#5cd4ff;"
                    <?php if($role=='author'):?> checked <?php endif;?>>
            <span class="text-info">Author</span>
            </label>

            <label class="radio-option d-flex align-items-center gap-2"
                   style="cursor:pointer;">
                <input type="radio" name="role" value="admin"
                       style="accent-color:#ff0000;"
                       <?php if($role=='admin'):?> checked <?php endif;?>>
                <span class="text-danger">Admin</span>
            </label>

         

        </div>
    </div>


    <!-- SUBMIT BUTTON -->
    <?php $btnColor = $id ? '#47ffae' : '#5cd4ff'; ?>

    <button type="submit"
            class="btn px-4 mt-3"
            name ="add"
            style="
                background-color: transparent;
                border:1px solid <?= $btnColor ?>;
                color: <?= $btnColor ?>;
                box-shadow:0 0 15px <?= $id ? 'rgba(71,255,174,0.3)' : 'rgba(92,212,255,0.3)' ?>;
                transition:0.3s;
            "
            onmouseover="this.style.backgroundColor='<?= $btnColor ?>';
                         this.style.color='#11161f';
                         this.style.boxShadow='0 0 25px <?= $btnColor ?>';"
            onmouseout="this.style.backgroundColor='transparent';
                        this.style.color='<?= $btnColor ?>';
                        this.style.boxShadow='0 0 15px <?= $id ? 'rgba(71,255,174,0.3)' : 'rgba(92,212,255,0.3)' ?>';">
        <i class="bi <?= $id ? 'bi-pencil-square' : 'bi-person-plus' ?>"></i>
        <?= $id ? 'Update User' : 'Add User' ?>
    </button>

</form>












<div class="table-responsive">
    <table class="table table-dark table-striped table-hover align-middle"
           style="background:#0f141b; border:1px solid #232931;">

        <thead class="text-info" style="border-bottom: 2px solid #47ffae;">
            <tr>
                <td>ID</td>
                <td>Full Name</td>
                <td>Email</td>
                <td>Role</td>
                <td class="text-center">Actions</td>
            </tr>
        </thead>

        <tbody>
        <?php foreach($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>

                <td><?= $user['fullname'] ?></td> <!-- Burada xss bırakmak için bilerek kontrol yapmadan yazdırdım -->

                <td><?= htmlspecialchars($user['email']) ?></td>

                <td>
                    <?php if($user['role'] == 'admin'): ?>
                        <span class="badge bg-danger">Admin</span>
                    <?php elseif($user['role'] == "author"): ?>
                        <span class="badge bg-info">Author</span>
                    <?php else:?>
                        <span class="badge bg-success">User</span>
                    <?php endif; ?>
                </td>

                <td class="text-center">

                    <!-- DELETE -->
                    <a href="index.php?tab=users&delete=<?= $user['id'] ?>"
                       onclick="return confirm('Do you want to delete this post?')"
                       class="btn btn-sm btn-outline-danger me-2"
                       title="Delete">
                        <i class="bi bi-trash"></i>
                    </a>

                    <!-- EDIT -->
                    <a href="index.php?tab=users&update=<?= $user['id'] ?>"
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


