


							<?php $__env->startSection('content'); ?>

							<!-- Section -->
							<section>
								<div class="bannerimg cover-image" data-bs-image-src="<?php echo e(asset('assets/images/photos/banner1.jpg')); ?>">
									<div class="header-text mb-0">
										<div class="container">
											<div class="row text-white ">
												<div class="col">
													<h1><?php echo e($pages->pagename); ?></h1>
												</div>
												<div class="col col-auto">
													<ol class="breadcrumb text-center">
														<li class="breadcrumb-item">
															<a href="#" class="text-white-50"><?php echo e(lang('Home', 'menu')); ?></a>
														</li>
														<li class="breadcrumb-item active">
															<a href="#" class="text-white"><?php echo e($pages->pagename); ?></a>
														</li>
													</ol>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
							<!-- Section -->

							<!--Section-->
							<section>
								<div class="cover-image sptb">
									<div class="container">
										<div class="row justify-content-center">
											<div class="col-xl-8">
												<div class="card">
													<div class="card-header border-0">
														<h4 class="card-title "><?php echo e($pages->pagename); ?></h4>
													</div>
													<div class="card-body ">
														<div class="mb-4">
															<?php echo $pages->pagedescription; ?>

														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
							<!--Section-->
							<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.usermaster', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/generalspage/index.blade.php ENDPATH**/ ?>