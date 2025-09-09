<?php 
$pageTitle = "Thank You";
include "includes/header.php"; 
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg border-0 rounded-4 p-5 text-center">
        
        <!-- Success Icon -->
        <div class="mb-4">
          <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center" 
               style="width:80px; height:80px;">
            <i class="bi bi-check2 text-white" style="font-size:2rem;"></i>
          </div>
        </div>

        <!-- Heading -->
        <h2 class="fw-bold text-success">Thank You!</h2>
        
        <!-- Message -->
        <p class="mt-3 text-muted fs-5">
          <?php if(isset($_SESSION['msg'])): ?>
            <?= $_SESSION['msg']; ?>
            <?php unset($_SESSION['msg']); ?>
          <?php else: ?>
            Your form has been submitted successfully. We’ll get back to you soon.
          <?php endif; ?>
        </p>

        <!-- Button -->
        <a href="index.php" class="btn btn-success btn-lg px-5 mt-4 rounded-3">
          <i class="bi bi-house-door"></i> Back to Home
        </a>

      </div>
    </div>
  </div>
</div>

<?php include "includes/footer.php"; ?>
