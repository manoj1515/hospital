<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all ">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="#" class="navbar-brand">
           
            <div class="logo-main">
                <div class="logo-normal">
                  <img src="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" alt="" width="150px" height="60px">
                </div>
                <div class="logo-mini">
                    <svg class=" icon-30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="-0.757324" y="19.2427" width="28" height="4" rx="2" transform="rotate(-45 -0.757324 19.2427)" fill="currentColor"/>
                        <rect x="7.72803" y="27.728" width="28" height="4" rx="2" transform="rotate(-45 7.72803 27.728)" fill="currentColor"/>
                        <rect x="10.5366" y="16.3945" width="16" height="4" rx="2" transform="rotate(45 10.5366 16.3945)" fill="currentColor"/>
                        <rect x="10.5562" y="-0.556152" width="28" height="4" rx="2" transform="rotate(45 10.5562 -0.556152)" fill="currentColor"/>
                    </svg>
                </div>
            </div>
           
        </a>
        
    </div>
    <?php
        $user = auth()->user();
        $role = $user->role ?? null;
    ?>

     <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
        <?php if($role === 'admin'): ?>
            <?php echo $__env->make('partials.sidebar.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($role === 'doctor'): ?>
            <?php echo $__env->make('partials.sidebar.doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($role === 'PRO'): ?>
            <?php echo $__env->make('partials.sidebar.pro', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($role === 'receptionist'): ?>
            <?php echo $__env->make('partials.sidebar.receptionist', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($role === 'accountant'): ?>
            <?php echo $__env->make('partials.sidebar.accountaint', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <p class="p-3 text-danger">No menu available for your role: <?php echo e($role); ?></p>
        <?php endif; ?>
	</div>  
   </div>
    <div class="sidebar-footer"></div>
</aside>   
<?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/partials/sidebar.blade.php ENDPATH**/ ?>