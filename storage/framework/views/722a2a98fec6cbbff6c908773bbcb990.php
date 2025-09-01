<!DOCTYPE html>
<html>

  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Rich Care</title>
      
      <!-- Favicon -->
      <link rel="shortcut icon" href="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" height="60px" />


      <!-- Library / Plugin Css Build -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/core/libs.min.css')); ?>" />
      
      <!-- Aos Animation Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/aos/dist/aos.css')); ?>" />
      
      <!-- Hope Ui Design System Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/hope-ui.min.css?v=2.0.0')); ?>" />
      
      <!-- Custom Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.min.css?v=2.0.0')); ?>" />
      
      <!-- Dark Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/dark.min.css')); ?>"/>
      
      <!-- Customizer Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/customizer.min.css')); ?>" />
      
      <!-- RTL Css -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/rtl.min.css')); ?>"/>
      
      
      <style>
        body { margin: 0; height: 100%; overflow-x: hidden;
    overflow-y: auto;}
        .main { flex: 1; display: flex; }
        /* .main-content { flex: 1; padding: 20px; overflow-y: auto; } */
    </style>
  </head>

<body>

   <!-- Loader END -->

    <!-- Sidebar -->
    <?php echo $__env->make('superadmin.dashboard.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php echo $__env->make('superadmin.dashboard.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Page Content -->
        <div class="container-fluid mt-4">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <?php echo $__env->make('superadmin.dashboard.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </main>
<!-- Order matters -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>



        <!-- Library Bundle Script -->
    <script src="<?php echo e(asset('assets/js/core/libs.min.js')); ?>"></script>
    
    <!-- External Library Bundle Script -->
    <script src="<?php echo e(asset('assets/js/core/external.min.js')); ?>"></script>
    
    <!-- Widgetchart Script -->
    <script src="<?php echo e(asset('assets/js/charts/widgetcharts.js')); ?>"></script>
    
    <!-- mapchart Script -->
    <script src="<?php echo e(asset('assets/js/charts/vectore-chart.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/charts/dashboard.js')); ?>" ></script>
    
    <!-- fslightbox Script -->
    <script src="<?php echo e(asset('assets/js/plugins/fslightbox.js')); ?>"></script>
    
    <!-- Settings Script -->
    <script src="<?php echo e(asset('assets/js/plugins/setting.js')); ?>"></script>
    
    <!-- Slider-tab Script -->
    <script src="<?php echo e(asset('assets/js/plugins/slider-tabs.js')); ?>"></script>
    
    <!-- Form Wizard Script -->
    <script src="<?php echo e(asset('assets/js/plugins/form-wizard.js')); ?>"></script>
    
    <!-- AOS Animation Plugin-->
    <script src="<?php echo e(asset('assets/vendor/aos/dist/aos.js')); ?>"></script>
    
    <!-- App Script -->
    <script src="<?php echo e(asset('assets/js/hope-ui.js')); ?>" defer></script>


</body>
</html>
<?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/superadmin/dashboard/layouts/app.blade.php ENDPATH**/ ?>