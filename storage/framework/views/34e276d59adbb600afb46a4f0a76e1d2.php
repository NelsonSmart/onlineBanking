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
                            <h2 class="mb-4"><?php echo e($user->firstname); ?> <?php echo e($user->lastname); ?></h2>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <p><strong>Email:</strong> <?php echo e($user->email); ?></p>
                            <p><strong>Role:</strong> <?php echo e($user->is_admin ? 'Admin' : 'User'); ?></p>
                            <p><strong>Created At:</strong> <?php echo e($user->created_at->format('d M Y H:i')); ?></p>
                            <p><strong>Account Balance:</strong> $<?php echo e(number_format($user->account->balance, 2)); ?></p>

                        </div>
                        <div class="col-lg-6 col-md-12">
                            <form action="<?php echo e(route('admin.transactions.fund')); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="account_id" value="<?php echo e($user->account->id); ?>">
                                <div class="form-group">
                                    <label for="amount">Add Funds to Account</label>
                                    <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount to add" required>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Add Funds</button>
                            </form>
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <form action="<?php echo e(route('admin.transactions.remove.fund')); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="account_id" value="<?php echo e($user->account->id); ?>">
                                <div class="form-group">
                                    <label for="amount">Remove Funds from Account</label>
                                    <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount to remove" required>
                                </div>
                                <button type="submit" class="btn btn-warning mt-2">Remove Funds</button>
                            </form>
                        </div>

                    </div>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">Recent Transactions</h2>
                        </div>
                    </div>


                    <?php
                        $recentTransactions = $user->transactions()->with('account')->orderBy('created_at', 'desc')->take(5)->paginate(5);
                    ?>
                    <?php if($recentTransactions->count()): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Account</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>status</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>

                                    <td><?php echo e($transaction->account->name); ?></td>
                                    <td><?php echo e($transaction->type); ?></td>
                                    <td>$<?php echo e(number_format($transaction->amount, 2)); ?></td>
                                    <td><?php echo e($transaction->created_at->format('d M Y H:i')); ?></td>
                                    <td><?php echo e($transaction->status); ?></td>
                                    <td><?php echo e($transaction->reference); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('history.detail', $transaction->id)); ?>" class="btn btn-info btn-sm">View</a>
                                        <?php if($transaction->status !== 'completed'): ?>
                                            <form action="<?php echo e(route('admin.transactions.approve', $transaction->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('POST'); ?>
                                                <button type="submit" class="btn btn-success btn-sm m-2">Complete</button>
                                            </form>
                                            <form action="<?php echo e(route('admin.transactions.reject', $transaction->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('POST'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm m-2">Reject</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                    <?php if($recentTransactions->hasPages()): ?>
                                <nav class="mt-4">
                                    <?php echo e($recentTransactions->links('pagination::bootstrap-5')); ?>

                                </nav>
                     <?php endif; ?>



                    <?php else: ?>
                        <div class="alert alert-warning" role="alert">
                            No recent transactions found for this user.
                        </div>
                    <?php endif; ?>

                </div>

                </main>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.inc.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\MIB\resources\views/admin/user-detail.blade.php ENDPATH**/ ?>