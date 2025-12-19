<?php $__env->startSection('content'); ?>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">User Management</h1>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Manage users, view their details, and perform administrative tasks.
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">Registered Users</h2>
                        </div>
                    </div>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php
                        $users = \App\Models\User::paginate(10);
                    ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>

                                    <td><?php echo e($user->firstname); ?> <?php echo e($user->lastname); ?></td>
                                    <td><?php echo e($user->email); ?></td>
                                    <td><?php echo e($user->is_admin ? 'Admin' : 'User'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('admin.user.show', $user->id)); ?>" class="btn btn-info btn-sm">View</a>
                                        <?php if(!$user->is_admin): ?>
                                            <form action="<?php echo e(route('admin.user.delete', $user->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm m-2">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                     <?php if($users->hasPages()): ?>
                                <nav class="mt-4">
                                    <?php echo e($users->links('pagination::bootstrap-5')); ?>

                                </nav>
                     <?php endif; ?>

                   </div>
                </main>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.inc.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\MIB\resources\views/admin/users.blade.php ENDPATH**/ ?>