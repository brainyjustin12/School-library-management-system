<?php $__env->startSection('title','Books'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <h1>Add Book</h1>
  <form method="post" action="<?php echo e(route('books.store')); ?>"><?php echo csrf_field(); ?>
    <div class="grid">
      <div><label>Book Code (PK)</label><input name="book_code" required></div>
      <div><label>Title</label><input name="book_title" required></div>
      <div><label>Author</label><input name="book_author" required></div>
      <div><label>Category</label><input name="book_category" required></div>
      <div><label>Publisher</label><input name="publisher" required></div>
      <div><label>Quantity</label><input type="number" name="quantity" min="0" value="1" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Books</h2>
  <table><tr><th>Code</th><th>Title</th><th>Author</th><th>Category</th><th>Publisher</th><th>Qty</th></tr>
  <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($b->book_code); ?></td><td><?php echo e($b->book_title); ?></td><td><?php echo e($b->book_author); ?></td><td><?php echo e($b->book_category); ?></td><td><?php echo e($b->publisher); ?></td><td><?php echo e($b->quantity); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Student\Desktop\laravel\SLMS\resources\views/books/index.blade.php ENDPATH**/ ?>