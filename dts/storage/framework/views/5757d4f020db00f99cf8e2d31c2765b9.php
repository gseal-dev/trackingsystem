<?php $__env->startSection('title', 'Users List'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>


  .staff-layout {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 2rem;
    align-items: start;
  }

  .staff-sidebar {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 1.5rem;
    position: sticky;
    top: 2rem;
  }

  .staff-nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .staff-nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    color: #4b5563;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
  }

  .staff-nav-link:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .staff-nav-link.active {
    background: #001253;
    color: #fff;
  }


  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    /* margin-bottom: 2rem; */
    flex-wrap: wrap;
    gap: 1rem;
  }

  .section-title {
    font-size: 1.875rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    margin: 0;
  }

  .table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .search-box {
    position: relative;
    max-width: 320px;
    width: 100%;
  }

  .search-box input {
    padding-left: 2.5rem;
    height: 44px;
  }

  .search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
  }

  .actions-cell {
    display: flex;
    gap: 0.5rem;
  }

  .btn-action {
    width: 36px;
    height: 36px;
    padding: 0;
    display: grid;
    place-items: center;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #4b5563;
    transition: all 0.2s;
  }

  .btn-action:hover {
    background: #f9fafb;
    border-color: #d1d5db;
    color: #111827;
  }

  .table th {
    text-transform: uppercase;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #646771;
  }

  @media (max-width: 1024px) {
    .staff-layout {
      grid-template-columns: 1fr;
    }
    .staff-sidebar {
      position: static;
    }
    .staff-nav-list {
      flex-direction: row;
      overflow-x: auto;
    }
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-shell">
  <div class="dashboard-container wide">
      <div class="page-card">
        <div class="page-card-header"><i class="bi bi-people-fill"></i> Users List</div>
        <div class="section-header">
          <div>
            <p class="text-muted">Manage and track all system users</p>
          </div>
        </div>

        <div class="table-toolbar">
          <form method="GET" action="<?php echo e(route('admin.userManagement.admins')); ?>" class="d-flex align-items-center gap-2 flex-wrap flex-grow-1 me-3">
            <div class="search-box">
              <i class="bi bi-search"></i>
              <input type="text" id="admin-user-search" name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search users..." autocomplete="off">
            </div>
            <?php if(request('q')): ?>
              <a href="<?php echo e(route('admin.userManagement.admins')); ?>" class="btn btn-outline-secondary px-3 py-2" style="border-radius: 50px;">Reset</a>
            <?php endif; ?>
            <?php echo $__env->make('partials.per-page-select', ['paginator' => $users, 'id' => 'users-per-page'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </form>
          <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.userManagement.export', request()->only('q'))); ?>" class="btn btn-outline-secondary px-3 py-2" id="export-users" style="border-radius: 50px;" title="Exports every user matching the search"><i class="bi bi-download me-1"></i> Export Excel</a>
            <button type="button" class="btn btn-dark px-4 py-2" style="background-color: #ea3a14; color: #ffffff; border-radius: 50px; font-weight: 600;" data-bs-toggle="modal" data-bs-target="#addUserModal" title="Add user"><i class="bi bi-person-plus me-1"></i> Add User</button>
          </div>
        </div>

        <div class="border rounded-2 overflow-hidden">
          <div class="table-responsive">
          <table class="table table-hover table-sm align-middle">
            <thead class="bg-light">
              <tr>
                <th class="border-0">Name</th>
                <th class="border-0">Email</th>
                <th class="border-0">Role</th>
                <th class="border-0">Password</th>
                <th class="border-0 text-end">Actions</th>
              </tr>
            </thead>
            <tbody id="admin-users-body">
              <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="fw-bold"><?php echo e($user->firstName); ?> <?php echo e($user->lastName); ?></td>
                  <td><?php echo e($user->email); ?></td>
                  <td><span class="badge bg-light text-dark border"><?php echo e($user->role->roleName ?? 'Admin'); ?></span></td>
                  <td><span class="text-muted" style="letter-spacing: 0.12em;">********</span></td>
                  <td>
                    <div class="actions-cell justify-content-end">
                      <a class="btn-action" href="<?php echo e(route('admin.userManagement.editForm', ['type' => 'admins', 'user' => $user])); ?>" title="Edit user"><i class="bi bi-pencil"></i></a>
                      <form action="<?php echo e(route('admin.userManagement.delete', ['type' => 'admins', 'user' => $user])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-action text-danger border-0 bg-transparent" title="Delete user"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center py-5 text-muted">
                    <i class="bi bi-people display-4 mb-3 d-block"></i>
                    No users found.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
          </div>
        </div>

        <?php echo $__env->make('partials.list-pager', ['paginator' => $users, 'noun' => 'users'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
    </div>
  </div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header border-0 pb-0 px-4 pt-4">
        <h5 class="modal-title fw-bold" id="addUserModalLabel">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="<?php echo e(route('admin.userManagement.add', ['type' => 'admins'])); ?>">
        <?php echo csrf_field(); ?>
        <div class="modal-body px-4 py-3">
          <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-3">
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($error); ?></div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php endif; ?>
          <div class="mb-3">
            <label for="username" class="form-label fw-bold small text-muted">Username <span class="text-danger">*</span></label>
            <input type="text" id="username" name="username" class="form-control" value="<?php echo e(old('username')); ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label fw-bold small text-muted">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="firstName" class="form-label fw-bold small text-muted">First Name <span class="text-danger">*</span></label>
              <input type="text" id="firstName" name="firstName" class="form-control" value="<?php echo e(old('firstName')); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="lastName" class="form-label fw-bold small text-muted">Last Name <span class="text-danger">*</span></label>
              <input type="text" id="lastName" name="lastName" class="form-control" value="<?php echo e(old('lastName')); ?>" required>
            </div>
          </div>
          <div class="mb-3">
            <label for="roleID" class="form-label fw-bold small text-muted">Role <span class="text-danger">*</span></label>
            <select id="roleID" name="roleID" class="form-select" required>
              <option value="" disabled <?php echo e(old('roleID') ? '' : 'selected'); ?>>Select Role</option>
              <?php $__currentLoopData = $roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($role->roleID); ?>" <?php if(old('roleID') == $role->roleID): echo 'selected'; endif; ?>><?php echo e($role->roleName); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label fw-bold small text-muted">Password <span class="text-danger">*</span></label>
            <input type="password" id="password" name="password" class="form-control" required minlength="8">
          </div>
          <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-bold small text-muted">Confirm Password <span class="text-danger">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8">
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 50px;">Cancel</button>
          <button type="submit" class="btn btn-dark px-4" style="background-color: #000; color: #fff; border-radius: 50px;">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if($errors->any()): ?>
<script>
  function showAddUserModalOnError() {
    var modalEl = document.getElementById('addUserModal');
    if (modalEl) {
      var addUserModal = new bootstrap.Modal(modalEl);
      addUserModal.show();
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', showAddUserModalOnError);
  } else {
    showAddUserModalOnError();
  }
</script>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Search runs on the server (it has to look through every page, not just the rows on screen)
  (function () {
    const input = document.getElementById('admin-user-search');
    let timer = null;
    input.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { input.form.submit(); }, 450);
    });
    if (input.value) {
      input.focus({ preventScroll: true });
      input.setSelectionRange(input.value.length, input.value.length);
    }
  })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/admin/UserManagement/admins.blade.php ENDPATH**/ ?>