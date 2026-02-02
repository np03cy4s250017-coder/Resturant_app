<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="auth-wrap">
    <div class="card auth-card">
      <h2>Login</h2>
      <p class="muted">Customers and Admin both login here.</p>

      <form method="post" action="<?php echo e(url('index.php?url=login')); ?>">
        <?php echo csrf_field(); ?>

        <div class="field">
          <label>Email</label>
          <input type="email" name="email" required>
        </div>

        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Login</button>
      </form>

      <div class="muted small">
        Don't have an account?
        <a href="<?php echo e(url('index.php?url=register')); ?>">Register</a>
      </div>
    </div>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
