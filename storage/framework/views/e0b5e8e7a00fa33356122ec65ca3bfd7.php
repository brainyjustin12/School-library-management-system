<?php $__env->startSection('title','Report'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <h1>Borrowed & Returned Books per Borrower</h1>
  <table>
    <tr><th>Borrower Name</th><th>Book Title</th><th>Borrow Date</th><th>Return Date</th><th>Status</th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><?php echo e($r->borrower_name); ?></td>
        <td><?php echo e($r->book_title); ?></td>
        <td><?php echo e($r->borrow_date); ?></td>
        <td><?php echo e($r->return_date ?? '—'); ?></td>
        <td><?php echo e($r->return_date ? 'Returned' : 'Outstanding'); ?></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" style="text-align:center;color:#64748b">No records yet</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/reports/index.blade.php ENDPATH**/ ?>