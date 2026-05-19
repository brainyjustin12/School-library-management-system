<?php $__env->startSection('title','Borrowers'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <h1>Add Borrower</h1>
  <form method="post" action="<?php echo e(route('borrowers.store')); ?>"><?php echo csrf_field(); ?>
    <div class="grid">
      <div><label>Borrower ID (PK)</label><input name="borrower_id" required></div>
      <div><label>Names</label><input name="borrower_names" required></div>
      <div><label>Category</label><input name="category" required></div>
      <div><label>Contact Number</label><input name="contact_number" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Borrowers</h2>
  <table><tr><th>ID</th><th>Names</th><th>Category</th><th>Contact</th></tr>
  <?php $__currentLoopData = $borrowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($b->borrower_id); ?></td><td><?php echo e($b->borrower_names); ?></td><td><?php echo e($b->category); ?></td><td><?php echo e($b->contact_number); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/borrowers/index.blade.php ENDPATH**/ ?>