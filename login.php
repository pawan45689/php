<?php

$pageTitle = "login";

include "includes/header.php";

if(isset($_SESSION['auth'])) {
  header("Location: index.php","you are logged in");
  exit();
}

?>



<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card login-card shadow-lg p-4 rounded-4">
    <h3 class="text-center mb-4 fw-bold text-primary login-title">Login</h3>
    <?php if (isset($_SESSION['msg'])): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $_SESSION['msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>
    
    <form action="login-code.php" method="POST">

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label login-label fw-semibold">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label class="form-label login-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control " placeholder="Enter your password" required>
      </div>

      <!-- Remember Me -->
      <div class="d-flex justify-content-between align-items-center mb-3 login-options">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="remember" name="remember">
          <label class="form-check-label" for="remember"> Remember me </label>
        </div>
        <a href="#" class="text-decoration-none text-primary small">Forgot password?</a>
      </div>

      <!-- Button -->
      <div class="d-grid">
        <button type="submit" name="loginbtn" class="btn btn-primary btn-lg rounded-pill login-btn">Login</button>
      </div>

      <!-- Register Link -->
      <p class="text-center mt-3 mb-0 login-register">
        Don’t have an account?
        <a href="register.php" class="text-decoration-none text-success fw-semibold">Register</a>
      </p>
    </form>
  </div>
</div>
<?php include "includes/footer.php"; ?>