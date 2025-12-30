<?php

include "include/header.php";
$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? null;
// print_r($_SESSION);
?>
<section class="main container">
  
    <div class="cardBody m-auto mt-5 p-4 shadow-lg rounded" style="max-width: 800px;">



        <form action="controller/TodoStore.php" method="POST" class="g-3 needs-validation" novalidate>
          <label for="" class="my-2 fs-4 fw-bold ">Add Todos</label>
  <div class="col-md-4">
    <label for="validationCustom01" class="form-label">Title</label>
    <input value = "<?= $old['title'] ?? '' ?>" name="title" type="text" class="form-control <?= isset($errors['title_error']) ? 'is-invalid' : '' ?>" id="validationCustom01" placeholder="Enter a title here" required>
    <span class="text-danger py-3 fw-bold"><?= $errors['title_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustom02" class="form-label">Description</label>
    <input value = "<?= $old['detail'] ?? '' ?>" name="description" type="text" class="form-control <?= isset($errors['description_error']) ? 'is-invalid' : '' ?>" id="validationCustom02" placeholder="Enter a description here">
    <span class="text-danger py-3 fw-bold"><?= $errors['description_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustom02" class="form-label">Deadline</label>
    <input value = "<?= $old['deadline'] ?? '' ?>" name="deadline" type="datetime-local" class="form-control <?= isset($errors['time_error']) ? 'is-invalid' : '' ?>" id="validationCustom02"  required>
    <span class="text-danger py-3 fw-bold"><?= $errors['time_error'] ?? null ?></span>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  

  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Submit form</button>
  </div>
</form>
    </div>
</section>





<?php
include "include/footer.php";

?>


