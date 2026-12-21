<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="login-split-container w-100 h-100 d-flex flex-row">
  
  <div class="login-left-brand d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative" style="flex: 1; background: linear-gradient(rgba(0, 18, 83, 0.4), rgba(0, 18, 83, 0.6)), url('<?php echo e(asset("images/Bataan-Cavite-2.png")); ?>') no-repeat center center; background-size: cover;">
    <div class="d-flex align-items-center gap-3">
      <img src="<?php echo e(asset('images/dpwh-logo.png')); ?>" alt="DPWH Logo" style="height: 54px; width: 54px; object-fit: contain; background: white; border-radius: 50%; padding: 4px;">
      <div>
        <h5 class="fw-bold mb-0 text-white" style="letter-spacing: -0.01em;">RECORDS MANAGEMENT</h5>
        <small class="text-white-50">Document Tracking System</small>
      </div>
    </div>
    <div class="my-auto py-5">
      <h1 class="display-5 fw-extrabold text-white mb-3" style="font-weight: 800; line-height: 1.2;">Infrastructure Records & Routing</h1>
      <p class="lead text-white-50 fs-6 mb-0">"We Love Other As We Love Ourselves"</p>
    </div>
    <div class="text-white-50 small">
      &copy; <?php echo e(date('Y')); ?> Department of Public Works and Highways. All rights reserved.
    </div>
  </div>

  
  <div class="login-right-panel d-flex align-items-center justify-content-center p-4 p-md-5" style="width: 100%; max-width: 720px; background-color: var(--card-bg); height: 100%; overflow-y: auto;">
    <div class="login-card w-100" style="max-width: 520px; margin: auto; box-shadow: none !important; padding: 2.5rem 2rem; text-align: left;">
      <div class="mb-4">
        <div class="d-lg-none mb-3 text-center">
          <img src="<?php echo e(asset('images/dpwh-logo.png')); ?>" alt="DPWH Logo" style="height: 48px; width: 48px; object-fit: contain; mix-blend-mode: multiply;">
        </div>
        <h2 class="fw-extrabold text-uppercase" style="font-size: 1.5rem; color: var(--brand-dark); letter-spacing: -0.02em; font-weight: 800; margin-bottom: 0.3rem;">Welcome Back</h2>
        <p class="text-muted" style="font-size: 0.9rem; margin: 0;">Log in to your account to continue</p>
      </div>

      <?php if($errors->any()): ?>
        <div class="alert alert-danger text-start py-2 px-3 mb-4 rounded-4" style="font-size: 0.85rem;">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

        
        <div class="input-group-custom">
          <div class="icon-wrapper">
            <i class="bi bi-person"></i>
          </div>
          <input 
            type="text" 
            name="login" 
            id="login" 
            class="input-pill" 
            placeholder="Username or Email" 
            value="<?php echo e(old('login')); ?>" 
            required 
            autofocus
          >
        </div>

        
        <div class="input-group-custom position-relative">
          <div class="icon-wrapper">
            <i class="bi bi-key"></i>
          </div>
          <div class="w-100 position-relative">
            <input 
              type="password" 
              name="password" 
              id="password" 
              class="input-pill pe-5" 
              placeholder="Password" 
              required
            >
            <button 
              type="button" 
              id="togglePassword" 
              class="btn position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent text-muted p-0"
              style="z-index: 10;"
            >
              <i class="bi bi-eye" id="toggleIcon"></i>
            </button>
          </div>
        </div>

        
        <div class="mt-4">
          <button type="submit" class="btn-login-submit py-3 fw-bold shadow-sm">Log in</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const toggleIcon = document.querySelector('#toggleIcon');

    togglePassword.addEventListener('click', function () {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      
      toggleIcon.classList.toggle('bi-eye');
      toggleIcon.classList.toggle('bi-eye-slash');
    });
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/auth/login.blade.php ENDPATH**/ ?>