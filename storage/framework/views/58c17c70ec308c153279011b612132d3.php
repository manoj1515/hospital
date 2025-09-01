<!doctype html>
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Login</title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" height="60px" />
      <!-- Library / Plugin Css Build -->
      <link rel="stylesheet" href="<?php echo e(asset('assets/css/core/libs.min.css')); ?>" />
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
	  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   </head>
   <body class=" " data-bs-spy="scroll" data-bs-target="#elements-section" data-bs-offset="0" tabindex="0">
      <!-- loader Start -->
      <div id="loading">
         <div class="loader simple-loader">
            <div class="loader-body"></div>
         </div>
      </div>
      <!-- loader END -->
      <div class="wrapper">
         <section class="login-content">
            <div class="row m-0 align-items-center bg-white vh-100">
               <div class="col-md-6">
                  <div class="row justify-content-center">
                     <div class="col-md-10">
                        <div class="card card-transparent shadow-none d-flex justify-content-center mb-0 auth-card">
                           <div class="card-body">
                              <img src="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" alt="" width="150px" height="60px">
                              <h2 class="mb-2 text-center">Sign In</h2>
                              <p class="text-center">Login to stay connected.</p>
                              <?php if(Session::has('error')): ?>
                              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                 <?php echo e(Session::get('error')); ?>

                                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                              <?php endif; ?>
                              <form action="<?php echo e(route('login.post')); ?>" method="post">
                                 <?php echo csrf_field(); ?>
                                 <div class="row">
                                    <div class="col-lg-12">
                                       <div class="form-group">
                                          <label for="email" class="form-label fw-bold text-secondary">Email</label>
                                          <input type="email" class="form-control" placeholder="Email" name="email" required>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
									   <div class="form-group">
										  <label for="password" class="form-label fw-bold text-secondary">Password</label>
										  <div class="input-group">
											 <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
											 <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
												<i class="fa-solid fa-eye" id="toggleIcon"></i>
											 </button>
										  </div>
									   </div>
									</div>
                                    <div class="col-lg-12 d-flex justify-content-between">
                                    </div>
                                    <div class="d-flex justify-content-center mt-3">
                                    </div>
                                 </div>
                                 <div class="d-flex justify-content-center">
                                    <button type="submit" class="btn btn-primary">Sign In</button>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-6 d-md-block d-none bg-primary p-0 mt-n1 vh-100 overflow-hidden">
                  <img src="<?php echo e(asset('assets/images/auth/01.png')); ?>" class="img-fluid gradient-main animated-scaleX" alt="images">
               </div>
            </div>
         </section>
      </div>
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
      <!-- App Script -->
      <script src="<?php echo e(asset('assets/js/hope-ui.js')); ?>" defer></script>
	  <script>
		   function togglePassword() {
			  const passwordInput = document.getElementById("password");
			  const toggleIcon = document.getElementById("toggleIcon");

			  if (passwordInput.type === "password") {
				 passwordInput.type = "text";
				 toggleIcon.classList.remove("fa-eye");
				 toggleIcon.classList.add("fa-eye-slash");
			  } else {
				 passwordInput.type = "password";
				 toggleIcon.classList.remove("fa-eye-slash");
				 toggleIcon.classList.add("fa-eye");
			  }
		   }
		</script>
   </body>
</html><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/auth/login.blade.php ENDPATH**/ ?>