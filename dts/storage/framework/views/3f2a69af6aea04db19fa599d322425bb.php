<?php $__env->startSection('title', 'Edit User'); ?>
<?php $__env->startSection('content'); ?>
<div class="login-card" style="max-width: 580px;">
  <h1 class="login-title">Edit User</h1>
  <p class="login-subtitle">Update the user account details</p>

  <?php if($errors->any()): ?>
    <div class="alert alert-danger text-start py-2 px-3 mb-4 rounded-4" style="font-size: 0.85rem;">
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div><?php echo e($error); ?></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('admin.userManagement.edit', ['type' => $type, 'user' => $user])); ?>">
    <?php echo csrf_field(); ?>

    <div class="input-group-custom">
      <div class="icon-wrapper"><i class="bi bi-person"></i></div>
      <input type="text" name="username" id="username" class="input-pill" placeholder="username" value="<?php echo e(old('username', $user->username)); ?>" required autofocus>
    </div>

    <div class="input-group-custom">
      <div class="icon-wrapper"><i class="bi bi-envelope"></i></div>
      <input type="email" name="email" id="email" class="input-pill" placeholder="email address" value="<?php echo e(old('email', $user->email)); ?>" required>
    </div>

    <div class="row g-2 mb-3 ms-md-4 ps-md-2">
      <div class="col-md-6">
        <input type="text" name="firstName" id="firstName" class="input-pill" placeholder="first name" value="<?php echo e(old('firstName', $user->firstName)); ?>" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="lastName" id="lastName" class="input-pill" placeholder="last name" value="<?php echo e(old('lastName', $user->lastName)); ?>" required>
      </div>
    </div>

    <div class="input-group-custom">
      <div class="icon-wrapper"><i class="bi bi-person-badge"></i></div>
      <select name="roleID" id="roleID" class="input-pill" required>
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($role->roleID); ?>" <?php if(old('roleID', $user->roleID) == $role->roleID): echo 'selected'; endif; ?>><?php echo e($role->roleName); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="input-group-custom">
      <div class="icon-wrapper"><i class="bi bi-key"></i></div>
      <input type="password" name="password" id="password" class="input-pill" placeholder="new password (optional)">
    </div>

    <div class="input-group-custom">
      <div class="icon-wrapper"><i class="bi bi-shield-lock"></i></div>
      <input type="password" name="password_confirmation" id="password_confirmation" class="input-pill" placeholder="confirm new password">
    </div>

    <div class="mt-4 d-flex flex-column gap-2">
      <button type="submit" class="btn-login-submit">Save Changes</button>
      <a href="<?php echo e(route('dashboard')); ?>" class="footer-link">Back to Dashboard</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/admin/UserManagement/editUser.blade.php ENDPATH**/ ?>