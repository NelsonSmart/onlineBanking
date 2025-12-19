<?php $__env->startSection('content'); ?>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Transaction</h1>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Manage transactions, view, approve and reject, and perform administrative tasks.
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">All Transactions</h2>
                        </div>
                    </div>

                     <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($transactions->count()): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Account</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>

                                    <td><?php echo e($transaction->account->name); ?></td>
                                    <td><?php echo e($transaction->type); ?></td>
                                    <td>$<?php echo e(number_format($transaction->amount, 2)); ?></td>
                                    <td><?php echo e($transaction->created_at->format('d M Y H:i')); ?></td>
                                    <td><?php echo e(ucfirst($transaction->status)); ?></td>
                                    <td><?php echo e($transaction->reference); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('admin.transactions.delete', $transaction->id )); ?>" class="btn btn-danger btn-sm">Delete</a>
                                        <?php if($transaction->status !== 'completed'): ?>
                                            <form action="<?php echo e(route('admin.transactions.approve', $transaction->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('POST'); ?>
                                                <button type="submit" class="btn btn-success btn-sm m-2">Complete</button>
                                            </form>
                                            <form action="<?php echo e(route('admin.transactions.reject', $transaction->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('POST'); ?>
                                                <button type="submit" class="btn btn-danger bg-warning btn-sm m-2">Reject</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <div class="alert alert-warning" role="alert">
                            No recent transactions found for this user.
                        </div>
                    <?php endif; ?>
                    <?php if($transactions->hasPages()): ?>
                        <nav class="mt-4">
                            <?php echo e($transactions->links('pagination::bootstrap-5')); ?>

                        </nav>
                    <?php endif; ?>
                </main>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.inc.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\MIB\resources\views/admin/transactions.blade.php ENDPATH**/ ?>