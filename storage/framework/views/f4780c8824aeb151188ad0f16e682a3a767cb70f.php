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
                                    <h4 class="page-title">
                                        <span class="font-weight-normal text-muted ms-2"><?php echo e(lang('Custom Notifications', 'menu')); ?></span>
                                    </h4>
                                </div>
                                <div class="page-rightheader ms-md-auto">
                                    <div class="d-flex align-items-end flex-wrap my-auto end-content breadcrumb-end">
                                        <div class="d-flex">
                                            <div class="btn-list">
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Custom Notifications Employee')): ?>

                                                <a href="<?php echo e(route('mail.employee')); ?>" class="btn btn-success"><?php echo e(lang('Compose for Employees')); ?></a>
                                                <?php endif; ?>
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Custom Notifications Customer')): ?>

                                                <a href="<?php echo e(route('mail.customer')); ?>" class="btn btn-info "><?php echo e(lang('Compose for Customers')); ?></a>
                                                <?php endif; ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--End Page header-->

                            <!-- Custom Notification List -->
                            <div class="row">
                                <div class="col-md-12 col-lg-12 col-xl-12">
                                    <div class="card">
                                        <div class="card-header border-0">
                                            <h4 class="card-title"><?php echo e(lang('Custom Notifications List')); ?></h4>
                                        </div>
                                        <div class="card-body" >
                                            <div class="table-responsive spruko-delete">
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Custom Notifications Delete')): ?>

                                                <button id="massdeletenotify" class="btn btn-outline-light btn-sm mb-4 data-table-btn"><i class="fe fe-trash"></i> <?php echo e(lang('Delete')); ?></button>
                                                <?php endif; ?>

                                                <table class="table table-bordered border-bottom text-nowrap w-100 ticketdeleterow" id="customnotifications">
                                                    <thead>
                                                        <tr>
                                                            <th><?php echo e(lang('Sl.No')); ?></th>
                                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('Custom Notifications Delete')): ?>

                                                            <th>
                                                                <input type="checkbox"  id="customCheckAll" disabled>
                                                                <label  for="customCheckAll"></label>
                                                            </th>
                                                            <?php endif; ?>
                                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Custom Notifications Delete')): ?>

                                                            <th>
                                                                <input type="checkbox"  id="customCheckAll" >
                                                                <label  for="customCheckAll"></label>
                                                            </th>
                                                            <?php endif; ?>

                                                            <th ><?php echo e(lang('Name')); ?></th>
                                                            <th ><?php echo e(lang('User Type')); ?></th>
                                                            <th ><?php echo e(lang('Subject')); ?></th>
                                                            <th ><?php echo e(lang('Actions')); ?></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        <?php $__currentLoopData = $customnotify; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customnotifys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr>
                                                                <td><?php echo e($i++); ?></td>
                                                                <td>
                                                                    <?php if(Auth::user()->can('Project Delete')): ?>

                                                                    <input type="checkbox" name="custom_checkbox[]" class="checkall" value="<?php echo e($customnotifys->id); ?>" />
                                                                    <?php else: ?>

                                                                    <input type="checkbox" name="custom_checkbox[]" class="checkall" value="<?php echo e($customnotifys->id); ?>" disabled />
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <?php $__currentLoopData = $customnotifys->touser()->paginate(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php if($submail->touser != null): ?>
                                                                            <?php if( $customnotifys->touser()->paginate(1) > '1'): ?>
                                                                                Multiple Employees
                                                                            <?php else: ?>
                                                                              <?php echo e(Str::limit($submail->touser->name, '40')); ?> <?php echo e((Str::limit($submail->touser->getRoleNames()[0], '40'))); ?>

                                                                            <?php endif; ?>
                                                                        <?php endif; ?>
                                                                        <?php if($submail->tocust_id != null): ?>
                                                                            <?php if($customnotifys->touser()->paginate(1) > '1'): ?>
                                                                                Multiple Customers
                                                                            <?php else: ?>
                                                                               <?php echo e(Str::limit($submail->tocust->username, '40')); ?>

                                                                            <?php endif; ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </td>
                                                                <td>
                                                                    <?php $__currentLoopData = $customnotifys->touser()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php if($submail->touser != null): ?>
                                                                        <?php if($loop->first): ?>

                                                                        Employees
                                                                        <?php endif; ?>
                                                                        <?php endif; ?>
                                                                        <?php if($submail->tocust_id != null): ?>
                                                                            <?php if($submail->tocust->userType == 'Customer'): ?>
                                                                            <?php if($loop->first): ?>

                                                                              Customer
                                                                            <?php endif; ?>
                                                                            <?php endif; ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </td>
                                                                <td><?php echo e(Str::limit($customnotifys->mailsubject, '40')); ?></td>
                                                                <td>
                                                                    <div class = "d-flex">
                                                                    <?php if(Auth::user()->can('Custom Notifications View')): ?>

                                                                        <a href="javascript:void(0)" data-id="<?php echo e($customnotifys->id); ?>" onclick="viewc(event.target)" class="action-btns1 edit-testimonial">
                                                                            <i class="feather feather-eye text-primary" data-id="<?php echo e($customnotifys->id); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('View')); ?>"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        ~
                                                                    <?php endif; ?>
                                                                    <?php if(Auth::user()->can('Custom Notifications Delete')): ?>

                                                                        <a href="javascript:void(0)" data-id="<?php echo e($customnotifys->id); ?>" class="action-btns1" onclick="deletecustom(event.target)" >
                                                                            <i class="feather feather-trash-2 text-danger" data-id="<?php echo e($customnotifys->id); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo e(lang('Delete')); ?>"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        ~
                                                                    <?php endif; ?>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- End Custom Notification List -->
                            <?php $__env->stopSection(); ?>

        <?php $__env->startSection('scripts'); ?>

		<!-- INTERNAL Vertical-scroll js-->
		<script src="<?php echo e(asset('assets/plugins/vertical-scroll/jquery.bootstrap.newsbox.js')); ?>?v=<?php echo time(); ?>"></script>

		<!-- INTERNAL Data tables -->
		<script src="<?php echo e(asset('assets/plugins/datatable/js/jquery.dataTables.min.js')); ?>?v=<?php echo time(); ?>"></script>
		<script src="<?php echo e(asset('assets/plugins/datatable/js/dataTables.bootstrap5.js')); ?>?v=<?php echo time(); ?>"></script>
		<script src="<?php echo e(asset('assets/plugins/datatable/dataTables.responsive.min.js')); ?>?v=<?php echo time(); ?>"></script>
		<script src="<?php echo e(asset('assets/plugins/datatable/responsive.bootstrap5.min.js')); ?>?v=<?php echo time(); ?>"></script>

		<!-- INTERNAL Sweet-Alert js-->
		<script src="<?php echo e(asset('assets/plugins/sweet-alert/sweetalert.min.js')); ?>?v=<?php echo time(); ?>"></script>

        <script type="text/javascript">

			"use strict";

			(function($)  {

                // Csrf field
                $.ajaxSetup({
                    headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // Datatable
                // $('#customnotifications').DataTable({
                //     responsive: true,
				// 	language: {
				// 		searchPlaceholder: search,
				// 		scrollX: "100%",
				// 		sSearch: '',
				// 	},
				// 	order:[],
				// 	columnDefs: [
				// 		{ "orderable": false, "targets":[ 0,1,4] }
				// 	],
                // });

                let prev = <?php echo json_encode(lang("Previous")); ?>;
                let next = <?php echo json_encode(lang("Next")); ?>;
                let nodata = <?php echo json_encode(lang("No data available in table")); ?>;
                let noentries = <?php echo json_encode(lang("No entries to show")); ?>;
                let showing = <?php echo json_encode(lang("showing page")); ?>;
                let ofval = <?php echo json_encode(lang("of")); ?>;
                let maxRecordfilter = <?php echo json_encode(lang("- filtered from ")); ?>;
                let maxRecords = <?php echo json_encode(lang("records")); ?>;
                let entries = <?php echo json_encode(lang("entries")); ?>;
                let show = <?php echo json_encode(lang("Show")); ?>;
                let search = <?php echo json_encode(lang("Search...")); ?>;
                // Datatable
                $('#customnotifications').dataTable({
                    language: {
                        searchPlaceholder: search,
                        scrollX: "100%",
                        sSearch: '',
                        paginate: {
                        previous: prev,
                        next: next
                        },
                        emptyTable : nodata,
                        infoFiltered: `${maxRecordfilter} _MAX_ ${maxRecords}`,
                        info: `${showing} _PAGE_ ${ofval} _PAGES_`,
                        infoEmpty: noentries,
                        lengthMenu: `${show} _MENU_ ${entries} `,
                    },
                    order:[],
                    columnDefs: [
                        { "orderable": false, "targets":[ 0,1,4] }
                    ],
                });

                // Mass Delete
                $('body').on('click', '#massdeletenotify', function () {
                    var id = [];
                    $('.checkall:checked').each(function(){
                        id.push($(this).val());
                    });
                    if(id.length > 0){
                        swal({
                            title: `<?php echo e(lang('Are you sure you want to continue?', 'alerts')); ?>`,
						    text: "<?php echo e(lang('This might erase your records permanently', 'alerts')); ?>",
                            icon: "warning",
                            buttons: true,
                            dangerMode: true,
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                $.ajax({
                                    url:"<?php echo e(route('notifyall.delete')); ?>",
                                    method:"post",
                                    data:{id:id},
                                    success:function(data)
                                    {
                                        toastr.success(data.success);
                                        location.reload();

                                    },
                                    error:function(data){
                                        console.log(data);
                                    }
                                });
                            }
                        });
                    }else{
                        toastr.error('<?php echo e(lang('Please select at least one check box.', 'alerts')); ?>');
                    }
                });

                // Checkbox check all
                $('#customCheckAll').on('click', function() {
                    $('.checkall').prop('checked', this.checked);
                });

                $('.form-select').select2({
                    minimumResultsForSearch: Infinity,
                    width: '100%'
                });
                $('#customCheckAll').prop('checked', false);

                $('.checkall').on('click', function(){
                    if($('.checkall:checked').length == $('.checkall').length){
                        $('#customCheckAll').prop('checked', true);
                    }else{
                        $('#customCheckAll').prop('checked', false);
                    }
                });

            })(jQuery);

            // View the custom notification
            function viewc(event) {
                var id  = $(event).data("id");
                let _url = `<?php echo e(url('/admin/customnotification/${id}')); ?>`;
                $('#questionError').text('');
                $('#answerError').text('');
                $.ajax({
                    url: _url,
                    type: "GET",
                    success: function(response) {
                        if(response) {
                            $(".modal-title").text('View CustomNotification');
                            $("#mailsubject").html(response.mailsubject);
                            $("#mailtest").html(response.mailtext);
                            $('#addfaq').modal('show');

                        }
                    }
                });
            }

            // Delete the custom notification
            function deletecustom(event) {
                var id  = $(event).data("id");
                let _url = `<?php echo e(url('/admin/customnotification/delete/${id}')); ?>`;
                let _token   = $('meta[name="csrf-token"]').attr('content');
                swal({
                    title: `<?php echo e(lang('Are you sure you want to continue?', 'alerts')); ?>`,
					text: "<?php echo e(lang('This might erase your records permanently', 'alerts')); ?>",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.ajax({
                            url: _url,
                            type: 'DELETE',
                            data: {
                                _token: _token
                            },
                            success: function(response) {

                                toastr.success(response.success);
                                location.reload();
                            },
                            error: function (data) {
                                console.log('Error:', data);
                            }
                        });
                    }
                });
            }

        </script>

        <?php $__env->stopSection(); ?>
            <?php $__env->startSection('modal'); ?>

            <?php echo $__env->make('admin.custom-notification.model', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.adminmaster', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/admin/custom-notification/index.blade.php ENDPATH**/ ?>