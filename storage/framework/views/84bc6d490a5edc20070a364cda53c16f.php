<?php $__env->startSection('title','Login'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:400px;margin:60px auto">
  <h1>SLMS Login</h1>
  <form method="post" action="<?php echo e(url('/login')); ?>"><?php echo csrf_field(); ?>
    <label>Username</label><input name="username" value="<?php echo e(old('username')); ?>" required>
    <label>Password</label><input type="password" name="password" required>
    <p style="font-size:12px;color:#64748b">Default: admin / Admin@12345</p>
    <button type="submit">Login</button>
  </form>
  <p style="text-align:center;margin-top:20px">
    Don't have an account? <a href="<?php echo e(url('/register')); ?>">Create one here</a>
  </p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/auth/login.blade.php ENDPATH**/ ?>