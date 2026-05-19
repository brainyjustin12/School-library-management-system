<?php $__env->startSection('title','Returned'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <h1>Record Return</h1>
  <p style="font-size:13px;color:#64748b">Returns are tied to a previous borrow — this guarantees the book was borrowed and links to the same borrower.</p>
  <form method="post" action="<?php echo e(route('returned.store')); ?>"><?php echo csrf_field(); ?>
    <div class="grid">
      <div><label>Borrow record</label>
        <select name="borrow_id" required>
          <option value="">-- choose outstanding borrow --</option>
          <?php $__currentLoopData = $borrows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($b->borrow_id); ?>">#<?php echo e($b->borrow_id); ?> — <?php echo e($b->book->book_title ?? ''); ?> / <?php echo e($b->borrower->borrower_names ?? ''); ?> (<?php echo e($b->borrow_date); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div><label>Return Date</label><input type="date" name="return_date" value="<?php echo e(date('Y-m-d')); ?>" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Returned Books</h2>
  <table>
    <tr><th>#</th><th>Book</th><th>Borrower</th><th>Borrow Date</th><th>Return Date</th><th>Actions</th></tr>
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php echo e($r->return_id); ?></td>
        <td><?php echo e($r->borrow->book->book_title ?? '-'); ?></td>
        <td><?php echo e($r->borrow->borrower->borrower_names ?? '-'); ?></td>
        <td><?php echo e($r->borrow->borrow_date ?? '-'); ?></td>
        <td><?php echo e($r->return_date); ?></td>
        <td>
          <a class="btn btn-sm" href="<?php echo e(route('returned.edit',$r->return_id)); ?>">Edit</a>
          <form method="post" action="<?php echo e(route('returned.destroy',$r->return_id)); ?>" style="display:inline" onsubmit="return confirm('Delete?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/returned/index.blade.php ENDPATH**/ ?>