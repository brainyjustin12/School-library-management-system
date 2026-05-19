<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>SLMS — <?php echo $__env->yieldContent('title','Library'); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  *{box-sizing:border-box} body{font-family:system-ui,Arial,sans-serif;margin:0;background:#f4f6f8;color:#1f2937}
  nav{background:#0f172a;color:#fff;padding:12px 24px;display:flex;gap:18px;align-items:center}
  nav a{color:#e5e7eb;text-decoration:none;font-weight:500} nav a:hover{color:#fff}
  nav .spacer{flex:1}
  main{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:#fff;border-radius:10px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.08);margin-bottom:20px}
  h1{margin-top:0;font-size:22px} h2{font-size:18px;margin-top:0}
  label{display:block;margin:8px 0 4px;font-size:14px;font-weight:500}
  input,select{width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px}
  button,.btn{background:#2563eb;color:#fff;padding:8px 14px;border:0;border-radius:6px;cursor:pointer;font-weight:500;text-decoration:none;display:inline-block}
  button:hover{background:#1d4ed8} .btn-danger{background:#dc2626} .btn-danger:hover{background:#b91c1c}
  .btn-sm{padding:4px 10px;font-size:13px}
  table{width:100%;border-collapse:collapse;margin-top:12px} th,td{padding:8px;border-bottom:1px solid #e5e7eb;text-align:left;font-size:14px}
  th{background:#f1f5f9}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
  .ok{background:#dcfce7;color:#166534;padding:8px 12px;border-radius:6px;margin-bottom:12px}
  .err{background:#fee2e2;color:#991b1b;padding:8px 12px;border-radius:6px;margin-bottom:12px}
</style>
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<nav>
  <strong>SLMS</strong>
  <a href="<?php echo e(route('books.index')); ?>">Book</a>
  <a href="<?php echo e(route('borrowers.index')); ?>">Borrower</a>
  <a href="<?php echo e(route('borrowed.index')); ?>">Borrowed</a>
  <a href="<?php echo e(route('returned.index')); ?>">Returned</a>
  <a href="<?php echo e(route('report.index')); ?>">Report</a>
  <span class="spacer"></span>
  <span><?php echo e(auth()->user()->username); ?></span>
  <form method="post" action="<?php echo e(route('logout')); ?>" style="margin:0"><?php echo csrf_field(); ?>
    <button class="btn-sm btn-danger">Logout</button>
  </form>
</nav>
<?php endif; ?>
<main>
  <?php if(session('ok')): ?><div class="ok"><?php echo e(session('ok')); ?></div><?php endif; ?>
  <?php if($errors->any()): ?><div class="err"><ul style="margin:0;padding-left:18px"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
  <?php echo $__env->yieldContent('content'); ?>
</main>
</body>
</html>
<?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/layouts/app.blade.php ENDPATH**/ ?>