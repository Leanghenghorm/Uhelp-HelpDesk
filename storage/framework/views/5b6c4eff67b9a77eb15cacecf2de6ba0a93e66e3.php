		<?php $__env->startSection('styles'); ?>

		<!-- INTERNAL Data table css -->
		<link href="<?php echo e(asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />
		<link href="<?php echo e(asset('assets/plugins/datatable/responsive.bootstrap5.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />

		<!-- INTERNAL Sweet-Alert css -->
		<link href="<?php echo e(asset('assets/plugins/sweet-alert/sweetalert.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />


		<?php $__env->stopSection(); ?>

							<?php $__env->startSection('content'); ?>

                                <!--Page header-->
                                <div class="page-header d-lg-flex d-block">
                                    <div class="page-leftheader">
                                        <div class="page-title d-flex align-items-center"><?php echo e($ticket->ticket_id); ?> <?php echo e($ticket->subject); ?>


                                            <span class="badge fs-11 badge-pill bg-info-transparent text-info mx-2"><?php echo e(lang($ticket->status)); ?></span>

                                        </div>
                                        <div class="ticket-title">
                                            <ul class="fs-13 font-weight-normal custom-ul d-flex">
                                                <li class="px-2 text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Date')); ?>"><i class="fe fe-calendar me-1 fs-14"></i><?php echo e($ticket->created_at->timezone(setting('default_timezone'))->format(setting('date_format'))); ?></li>
                                                <?php if($ticket->priority != null): ?>
                                                    <?php if($ticket->priority == "Low"): ?>
                                                        <li class="ps-5 pe-2 preference preference-low" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Priority')); ?>"><?php echo e(lang($ticket->priority)); ?></li>

                                                    <?php elseif($ticket->priority == "High"): ?>
                                                        <li class="ps-5 pe-2 preference preference-high" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Priority')); ?>"><?php echo e(lang($ticket->priority)); ?></li>

                                                    <?php elseif($ticket->priority == "Critical"): ?>
                                                        <li class="ps-5 pe-2 preference preference-critical" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Priority')); ?>"><?php echo e(lang($ticket->priority)); ?></li>

                                                    <?php else: ?>
                                                        <li class="ps-5 pe-2 preference preference-medium" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Priority')); ?>"><?php echo e(lang($ticket->priority)); ?></li>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    ~
                                                <?php endif; ?>

                                                <?php if($ticket->category_id != null): ?>
                                                <?php if($ticket->category != null): ?>

                                                <li class="px-2 text-muted"><i class="fe fe-grid me-1 fs-14" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Category')); ?>"></i><?php echo e($ticket->category->name); ?></li>

                                                    <?php else: ?>

                                                    ~
                                                    <?php endif; ?>
                                                <?php else: ?>

                                                    ~
                                                <?php endif; ?>

                                                <?php if($ticket->last_reply == null): ?>
                                                        <li class="px-2 text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Last Replied')); ?>"><i class="fe fe-clock me-1 fs-14"></i><?php echo e($ticket->created_at->diffForHumans()); ?></li>
                                                <?php else: ?>

                                                    <li class="px-2 text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Last Replied')); ?>"><i class="fe fe-clock me-1 fs-14"></i><?php echo e($ticket->last_reply->diffForHumans()); ?></li>

                                                <?php endif; ?>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!--End Page header-->

                                <!-- row -->
                                <div class="container">
                                    <ul class="notification">
                                        <?php $__currentLoopData = $ticket->ticket_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tickethistory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <div class="notification-time">
                                                <span class="date"><?php echo e($tickethistory->created_at->timezone(setting('default_timezone'))->format(setting('date_format'))); ?></span>
                                                <span class="time"><?php echo e($tickethistory->created_at->timezone(setting('default_timezone'))->format(setting('time_format'))); ?></span>
                                            </div>
                                            <div class="notification-icon">
                                                <a href="javascript:void(0);"></a>
                                            </div>
                                            <div class="notification-body">
                                                <div class="media mt-0">
                                                    <div class="media-body">
                                                        <?php echo $tickethistory->ticketactions; ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>



                                    
                                </div>
                                <!-- row closed -->

							<?php $__env->stopSection(); ?>


		<?php $__env->startSection('scripts'); ?>






		<script type="text/javascript">

			"use strict";

			(function($)  {

				// Variables
				var SITEURL = '<?php echo e(url('')); ?>';

				// Csrf Field
				$.ajaxSetup({
					headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					}
				});





			})(jQuery);


		</script>

		<?php $__env->stopSection(); ?>
		<?php $__env->startSection('modal'); ?>



		<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.adminmaster', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/admin/tickethistory/index.blade.php ENDPATH**/ ?>