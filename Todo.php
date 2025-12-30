<?php
include "database/env.php";
include "include/header.php";
$query = "SELECT * FROM `todos` ORDER BY ID DESC";
$res = mysqli_query($conn,$query);
$todos = mysqli_fetch_all($res,1);
?>
<section class="main my-5 container">
    <div class="row">


<?php
    foreach($todos as $todo){
        ?>
        <div class="col-lg-4 mb-3" >
      <div class="card p-3">
        <h5 class="card-title"><?= $todo['title'] ?>  -  <?= $todo['status'] ? "<span class='btn btn-sm btn-success p-2'>Completed</span>" : "<span class='btn-sm btn btn-warning p-2'>Pending</span>" ?></h5>
        <p class="card-detail"><?= $todo['detail'] ?></p>
        <p class="card-deadline"><?= $todo['deadline'] ?></p>
        <div class="action d-flex gap-3">
            <a href="./controller/MarkComplete.php?id=<?= $todo['id'] ?>" class="btn btn-outline-primary <?= $todo['status'] ? 'disabled' : '' ?>">Mark as Complete</a>
            <a href="./edit.php?id=<?= $todo['id'] ?>" class="btn btn-outline-warning <?= $todo['status'] ? 'disabled' : '' ?>">Edit</a>
            <a href="./controller/DeleteTask.php?id=<?= $todo['id'] ?>" class="btn btn-outline-danger <?= $todo['status'] ? 'disabled' : '' ?>">Delete</a>
        </div>
        </div>
    </div>
        <?php
    }
?>

</div>
</section>





<?php
include "include/footer.php";
?>


