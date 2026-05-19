<?php $__env->startSection('title','Borrowed'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <h1>Record Borrowing</h1>
  <form method="post" action="<?php echo e(route('borrowed.store')); ?>"><?php echo csrf_field(); ?>
    <div class="grid">
      <div><label>Book</label>
        <select name="book_code" required>
          <option value="">-- choose --</option>
          <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->book_code); ?>"><?php echo e($b->book_code); ?> — <?php echo e($b->book_title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div><label>Borrower</label>
        <select name="borrower_id" required>
          <option value="">-- choose --</option>
          <?php $__currentLoopData = $borrowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->borrower_id); ?>"><?php echo e($b->borrower_id); ?> — <?php echo e($b->borrower_names); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div><label>Borrow Date</label><input type="date" name="borrow_date" value="<?php echo e(date('Y-m-d')); ?>" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Borrowed Books</h2>
  <table><tr><th>#</th><th>Book</th><th>Borrower</th><th>Date</th></tr>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($r->borrow_id); ?></td><td><?php echo e($r->book->book_title ?? '-'); ?></td><td><?php echo e($r->borrower->borrower_names ?? '-'); ?></td><td><?php echo e($r->borrow_date); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/borrowed/index.blade.php ENDPATH**/ ?>