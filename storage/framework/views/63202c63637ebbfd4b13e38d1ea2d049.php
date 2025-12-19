 <nav class="bottom-nav d-lg-none">
        <div class="container">
            <ul class="nav justify-content-between w-100">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">
                        <i class="fas fa-home"></i>
                        <span class="d-block">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('send') ? 'active' : ''); ?>" href="<?php echo e(route('send')); ?>">
                        <i class="fas fa-paper-plane"></i>
                        <span class="d-block">Send</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link deposit-btn <?php echo e(request()->routeIs('deposit') ? 'active' : ''); ?>" href="<?php echo e(route('deposit')); ?>">
                        <i class="fas fa-plus"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('history') ? 'active' : ''); ?>" href="<?php echo e(route('history')); ?>">
                        <i class="fas fa-history"></i>
                        <span class="d-block">History</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('me') ? 'active' : ''); ?>" href="<?php echo e(route('me')); ?>">
                        <i class="fas fa-user"></i>
                        <span class="d-block">Account</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/inc/mobar.blade.php ENDPATH**/ ?>