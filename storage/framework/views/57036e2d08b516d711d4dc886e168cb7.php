<!DOCTYPE html>
<html>

  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      
      <title><?php echo e($pageTitle ?? 'Rich Care'); ?></title>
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
       <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      
      <?php echo $__env->yieldPushContent('styles'); ?>

      <style>
        body { margin: 0; height: 100%; overflow-x: hidden;
    overflow-y: auto;}
        .main { flex: 1; display: flex; }
        /* .main-content { flex: 1; padding: 20px; overflow-y: auto; } */
    </style>
       
  </head>

<body>
<div id="alertBox"
     class="alert d-none position-fixed"
     style="top: 20px; right: 20px; z-index: 9999; min-width: 250px; border-radius: 5px;"
     role="alert">
</div>

    <?php echo $__env->make('partials.doctorsidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="container-fluid mt-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
         <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </main>
<!-- Order matters -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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


<script>
function showMessage(type, message) {
    const alertBox = $('#alertBox');
    alertBox.removeClass('d-none alert-success alert-danger alert-warning alert-info')
            .addClass('alert')
            .text(message);
    if (type === 'success') {
        alertBox.css({
            'background-color': '#11af0d', // dark green
            'color': '#fff',
            'border': '1px solid #0f3d2e',
            'box-shadow': '0 4px 8px rgba(0, 0, 0, 0.1)'
        });
    } else if (type === 'danger') {
        alertBox.css({
            'background-color': '#721c24',
            'color': '#fff',
            'border': '1px solid #f5c6cb',
            'box-shadow': '0 4px 8px rgba(0, 0, 0, 0.1)'
        });
    }
    alertBox.removeClass('d-none').fadeIn();
    setTimeout(() => {
        alertBox.fadeOut(400, function () {
            $(this).addClass('d-none');
        });
    }, 5000);
}
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/layouts/appdoctor.blade.php ENDPATH**/ ?>