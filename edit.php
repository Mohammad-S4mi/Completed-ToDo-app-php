<?php
include "database/env.php";
include "include/header.php";
$id = $_REQUEST['id'];
$errors = $_SESSION['errors'] ?? null;
if(!$id){
    header("Location: 404.php");
    exit();
}

$query = "SELECT * FROM todos WHERE id = $id";
$res = mysqli_query($conn,$query);
$todos = mysqli_fetch_assoc($res);

// print_r($_SESSION);
?>
<section class="main container">
  
    <div class="cardBody m-auto mt-5 p-4 shadow-lg rounded" style="max-width: 800px;">



        <form action="controller/TodoUpdate.php" method="POST" class="g-3 needs-validation" novalidate>
          <input type="hidden" name="id" value="<?= $id ?>">
          <label for="" class="my-2 fs-4 fw-bold ">Edit Task</label>
  <div class="col-md-4">
    <label for="validationCustom01" class="form-label">Title</label>
    <input value = "<?= $todos['title'] ?? '' ?>" name="title" type="text" class="form-control <?= isset($errors['title_error']) ? 'is-invalid' : '' ?>" id="validationCustom01" placeholder="Enter a title here" required>
    <span class="text-danger py-3 fw-bold"><?= $errors['title_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustom02" class="form-label">Description</label>
    <input value = "<?= $todos['detail'] ?? '' ?>" name="description" type="text" class="form-control <?= isset($errors['description_error']) ? 'is-invalid' : '' ?>" id="validationCustom02" placeholder="Enter a description here">
    <span class="text-danger py-3 fw-bold"><?= $errors['description_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustom02" class="form-label">Deadline</label>
    <input value = "<?= $todos['deadline'] ?? '' ?>" name="deadline" type="datetime-local" class="form-control <?= isset($errors['time_error']) ? 'is-invalid' : '' ?>" id="validationCustom02"  required>
    <span class="text-danger py-3 fw-bold"><?= $errors['time_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  

  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Update form</button>
  </div>
</form>
    </div>
</section>





<?php
include "include/footer.php";

?>


