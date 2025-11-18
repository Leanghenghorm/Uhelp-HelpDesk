
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
	<head>

		<!-- Meta data -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta content="<?php echo e($seopage->description ? $seopage->description :''); ?>" name="description">
		<meta content="<?php echo e($seopage->author ? $seopage->author :''); ?>" name="author">
		<meta name="keywords" content="<?php echo e($seopage->keywords ? $seopage->keywords :''); ?>"/>
		<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

		<!-- Title -->
		<title><?php echo e($title->title); ?></title>

		<?php if($title->image4 == null): ?>

		<!--Favicon -->
		<link rel="icon" href="<?php echo e(asset('uploads/logo/favicons/favicon.ico')); ?>" type="image/x-icon"/>
		<?php else: ?>

		<!--Favicon -->
		<link rel="icon" href="<?php echo e(asset('uploads/logo/favicons/'.$title->image4)); ?>" type="image/x-icon"/>
		<?php endif; ?>

		<?php if(getIsRtl() == 'rtl'): ?>

		<!-- Bootstrap css -->
		<link href="<?php echo e(asset('assets/plugins/bootstrap/css/bootstrap.rtl.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<?php else: ?>

		<!-- Bootstrap css -->
		<link href="<?php echo e(asset('assets/plugins/bootstrap/css/bootstrap.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<?php endif; ?>

		<!-- Style css -->
		<link href="<?php echo e(asset('assets/css/style.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<link href="<?php echo e(asset('assets/css/dark.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<link href="<?php echo e(asset('assets/css/skin-modes.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<link href="<?php echo e(asset('assets/css/updatestyles.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />

		<!-- Animate css -->
		<link href="<?php echo e(asset('assets/css/animated.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />

		<!---Icons css-->
		<link href="<?php echo e(asset('assets/css/icons.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />

		<!--INTERNAL Toastr css -->
		<link href="<?php echo e(asset('assets/plugins/toastr/toastr.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />

		<style>
			:root {
		--primary:<?php echo setting('theme_color') ?>;
		--secondary:<?php echo setting('theme_color_dark') ?>;
			}

		</style>

		<style>

			<?php echo customcssjs('CUSTOMCSS'); ?>

		</style>

		<?php if(setting('GOOGLEFONT_DISABLE') == 'off'): ?>

		<style>
			@import  url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');

		</style>

		<?php endif; ?>

		<?php if(setting('GOOGLE_ANALYTICS_ENABLE') == 'yes'): ?>
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(setting('GOOGLE_ANALYTICS')); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());

			gtag('config', '<?php echo e(setting('GOOGLE_ANALYTICS')); ?>');
		</script>
		<?php endif; ?>

	</head>

	<body class="<?php if(setting('DARK_MODE') == 1): ?> dark-mode <?php endif; ?> <?php echo e(getIsRtl()); ?>">

    <div class="page login-bg1">
        <div class="page-single">
            <div class="container">
                <div class="row justify-content-center py-4">
                    <div class="col-sm-12">
                        <div class="card authentication-card mx-auto">
                            <div class="pt-0 pb-2 pt-4 text-center">

                                <a class="header-brand ms-0" href="<?php echo e(url('/')); ?>">
                                    <?php if($title->image !== null): ?>

                                    <img src="<?php echo e(asset('uploads/logo/logo/'.$title->image)); ?>" class="header-brand-img custom-logo-dark"
                                        alt="<?php echo e($title->image); ?>">
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('uploads/logo/logo/logo-white.png')); ?>" class="header-brand-img custom-logo-dark"
                                        alt="logo">
                                    <?php endif; ?>
                                    <?php if($title->image1 !== null): ?>

                                        <img src="<?php echo e(asset('uploads/logo/darklogo/'.$title->image1)); ?>" class="header-brand-img custom-logo"
                                        alt="<?php echo e($title->image1); ?>">
                                    <?php else: ?>

                                    <img src="<?php echo e(asset('uploads/logo/darklogo/logo.png')); ?>" class="header-brand-img custom-logo"
                                        alt="logo">

                                    <?php endif; ?>

                                </a>
                            </div>
                            <div class="px-5 my-2 pt-0 text-center">
                                <h3 class="mb-2">Guest Authentication</h3>
                                <p class="text-muted fs-13 mb-1">Sign In to your account</p>
                            </div>

                            <div class="card-body pt-2">
                                <?php
                                $email = $ticket->cust->email;
                                list($emailname, $domain) = explode('@', $email);
                                $emailname = substr_replace($emailname, str_repeat("*", 8), 2, -2);
                                $EmailAddresshide = $emailname.'@'.$domain;

                                ?>
                                <table class="table mb-0 border-0 table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="w-100">
                                                <span class="w-50"><?php echo e(lang('Ticket ID')); ?></span>
                                            </td>
                                            <td>:</td>
                                            <td>
                                                <span class="font-weight-semibold"><?php echo e($ticket->ticket_id); ?></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-100">
                                                <span class="w-50"><?php echo e(lang('Email')); ?></span>
                                            </td>
                                            <td>:</td>
                                            <td>
                                                <span class="font-weight-semibold"><?php echo e($EmailAddresshide); ?></span>

                                            </td>
                                        </tr>
                                        <tr id="sprukootpverify">
                                            <td class="w-100">
                                                <span class="w-50"><?php echo e(lang('Verify OTP')); ?></span>
                                            </td>
                                            <td>:</td>
                                            <td>
                                                <input class="form-control " placeholder="<?php echo e(lang('OTP')); ?>" type="password" maxlength="6" name="verifyguestotp" id="guestsprukoverifyotp" >
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>


                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary w-100 sprukobtnverifyemail" data-id="<?php echo e($ticket->id); ?>" ><?php echo e(lang('Get OTP')); ?></button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

		<!-- Jquery js-->
		<script src="<?php echo e(asset('assets/plugins/jquery/jquery.min.js')); ?>?v=<?php echo time(); ?>"></script>

		<!-- Bootstrap4 js-->
		<script src="<?php echo e(asset('assets/plugins/bootstrap/popper.min.js')); ?>?v=<?php echo time(); ?>"></script>
		<script src="<?php echo e(asset('assets/plugins/bootstrap/js/bootstrap.min.js')); ?>?v=<?php echo time(); ?>"></script>

		<script>

			<?php echo customcssjs('CUSTOMJS') ?>
		</script>

		<!--INTERNAL Toastr js -->
		<script src="<?php echo e(asset('assets/plugins/toastr/toastr.min.js')); ?>?v=<?php echo time(); ?>"></script>

			<?php if(Session::has('error')): ?>
				<script>
					toastr.error("<?php echo Session::get('error'); ?>");
				</script>
			<?php elseif(Session::has('success')): ?>
				<script>
					toastr.success("<?php echo Session::get('success'); ?>");
				</script>
			<?php elseif(Session::has('info')): ?>
				<script>
					toastr.info("<?php echo Session::get('info'); ?>");
				</script>
			<?php elseif(Session::has('warning')): ?>
				<script>
					toastr.warning("<?php echo Session::get('warning'); ?>");
				</script>
			<?php endif; ?>


			<script type="text/javascript">
				'use strict';

				$('#sprukootpverify').hide();
				const sprukobtnverifyemail = document.getElementsByClassName('sprukobtnverifyemail');
				sprukobtnverifyemail[0].addEventListener("click", verifyclick);

				function verifyclick(e){
					let id = e.target.getAttribute('data-id');
					$(e.target).html('<i class="fa fa-spinner fa-spin"></i>');
					$.ajax({
						type: "post",
						url: "<?php echo e(route('guest.senddataverify')); ?>",
						data: {
							_token : "<?php echo e(csrf_token()); ?>",
							id : id

						},
						success: function (data) {

                            $('#sprukootpverify').show();
                                var timeleft = 15;

                                var downloadTimer = setInterval(() => {

                                $(e.target).html(`verify your otp in ${timeleft} sec`);
                                sprukobtnverifyemail[0].removeEventListener("click", verifyclick);


                                timeleft -= 1;
                                if(timeleft <= 0){
                                    clearInterval(downloadTimer);
                                    $(e.target).html('<?php echo e(lang('Resend OTP')); ?>');
                                    sprukobtnverifyemail[0].addEventListener("click", verifyclick);

                                }
                            }, 1000);

						},

						error: function (data) {
							console.log('Error:', data);
						}
					});
				}


				$('#guestsprukoverifyotp').on('keyup', function(e){

					let otpvalue = e.target.value;
					let otplength = otpvalue.length;
					let result = otpvalue.match(/[0-9]/g);
					var stop = $(this);
					$('#verifyotpError').html('');
					if(result){
						if(otplength == '6')
						{
							$.ajax({
								url: '<?php echo e(route('guest.verifyguestotp')); ?>',
								method: 'post',
								data:{
									_token : "<?php echo e(csrf_token()); ?>",
									otpvalue : otpvalue,
								},
								success:(data) => {

									if(data.success)
									{
										toastr.success(data.success)
										location.replace('<?php echo e(route('guest.ticketdetailshow', $ticket->ticket_id)); ?>');
									}
									if(data.error)
									{
										toastr.error(data.error)
									}

								},

								error:(data) => {
									console.log(data);
								}
							});

						}
					}
				})
			</script>

			<?php echo $__env->yieldContent('modal'); ?>
	</body>
</html>






<?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/guestticket/ticketverify.blade.php ENDPATH**/ ?>