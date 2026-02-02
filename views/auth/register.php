<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="auth-wrap">
    <div class="card auth-card">
      <h2>Register</h2>
      <p class="muted">Create a customer account to place orders.</p>

      <form method="post" action="<?php echo e(url('index.php?url=register')); ?>">
        <?php echo csrf_field(); ?>

        <div class="field">
          <label>Full Name</label>
          <input type="text" name="name" required maxlength="120">
        </div>

        <div class="field">
          <label>Email</label>
          <input type="email" name="email" required maxlength="150">
        </div>

        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required minlength="6">
        </div>

        <button class="btn btn-primary btn-block" type="submit">Create Account</button>
      </form>

      <div class="muted small">
        Already registered?
        <a href="<?php echo e(url('index.php?url=login')); ?>">Login</a>
      </div>
    </div>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
