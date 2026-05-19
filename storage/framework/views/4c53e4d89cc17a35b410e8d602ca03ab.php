
<?php $__env->startSection('title','Register'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:400px;margin:60px auto">
    <h1>Create Account</h1>
    <form method="post" action="<?php echo e(url('/register')); ?>"><?php echo csrf_field(); ?>
        <label>Username</label>
        <input name="username" value="<?php echo e(old('username')); ?>" required>
        <?php if($errors->has('username')): ?>
        <p style="color:red;font-size:12px"><?php echo e($errors->first('username')); ?></p>
        <?php endif; ?>

        <label>Password</label>
        <input type="password" name="password" required>
        <?php if($errors->has('password')): ?>
        <p style="color:red;font-size:12px"><?php echo e($errors->first('password')); ?></p>
        <?php endif; ?>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <p style="font-size:12px;color:#64748b">Password must be at least 8 characters with uppercase, lowercase, numbers and symbols</p>
        <button type="submit">Create Account</button>
    </form>
    <p style="text-align:center;margin-top:20px">
        Already have an account? <a href="<?php echo e(url('/login')); ?>">Login here</a>
    </p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/auth/register.blade.php ENDPATH**/ ?>