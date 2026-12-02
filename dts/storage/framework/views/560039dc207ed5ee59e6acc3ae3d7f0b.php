<?php $__env->startSection('title', 'Staff Users'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-container">
  <div class="container" style="max-width: 900px;">
    <div class="page-header mb-3 d-flex align-items-end justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="h3 mb-1">Staff</h1>
        <div class="text-muted">Manage staff users</div>
      </div>
      <a href="<?php echo e(route('admin.userManagement.addForm', ['type' => 'staffs'])); ?>" class="btn btn-brand"><i class="bi bi-person-plus"></i> Add Staff</a>
    </div>
    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary mb-3">
      <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
    <div class="card-surface p-3">
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <div>
            <strong><?php echo e($user->username); ?></strong>
            <span class="text-muted">(<?php echo e($user->firstName); ?> <?php echo e($user->lastName); ?>)</span><br>
            <small class="text-muted"><?php echo e($user->email); ?></small>
          </div>
          <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.userManagement.editForm', ['type' => 'staffs', 'user' => $user])); ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
            <form action="<?php echo e(route('admin.userManagement.delete', ['type' => 'staffs', 'user' => $user])); ?>" method="POST" class="d-inline"
                onsubmit="return confirm('Are you sure you want to delete this user?');">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info mb-0">No staff found.</div>
      <?php endif; ?>

      <?php echo $__env->make('partials.list-pager', ['paginator' => $users, 'noun' => 'staff'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/admin/UserManagement/staffs.blade.php ENDPATH**/ ?>