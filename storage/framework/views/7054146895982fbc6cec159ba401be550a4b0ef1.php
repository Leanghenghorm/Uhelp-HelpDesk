<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>#<?php echo e($showprintticket->subject); ?></title>
        <link href="<?php echo e(asset('assets/plugins/bootstrap/css/bootstrap.css')); ?>" rel="stylesheet" />
        <link href="<?php echo e(asset('assets/css/style.css')); ?>?v=<?php echo time(); ?>" rel="stylesheet" />



    </head>
    <body>
        <div class="text-center fs-20 font-weight-800 pb-1">
            #<?php echo e($showprintticket->ticket_id); ?> - <h3><?php echo e($showprintticket->subject); ?> </h3>
        </div>
        <div class="row">
            <div class="col-3">
                <div class="border p-4 w-100">
                    <table >
                        <tr>
                            <td><strong><?php echo e(lang('Ticket Category :')); ?></strong></td>
                            <?php if($showprintticket->category): ?>
                                <td><?php echo e($showprintticket->category->name); ?></td>
                            <?php else: ?>
                                <td>Null</td>
                            @endelse
                            <?php endif; ?>
                        </tr>
                        <tr style="">
                            <td><strong><?php echo e(lang('Status :')); ?></strong></td>
                            <td><?php echo e($showprintticket->status); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php echo e(lang('Reply Status :')); ?></strong></td>
                            <td><?php echo e($showprintticket->replystatus); ?></td>
                        </tr>
                    </table>
                </div>

            </div>
            <div class="col-9">
                <div class="border p-4">
                    <div>
                        <h4><?php echo e($showprintticket->subject); ?> </h4>
                    </div>
                    <div>
                        <span><?php echo $showprintticket->message; ?></span>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <span>Created - <?php echo e($showprintticket->created_at->timezone(setting('default_timezone'))->format('d-m-y')); ?> <?php echo e($showprintticket->created_at->timezone(setting('default_timezone'))->format('h:i A')); ?></span>
                        </div>
                        <div class="col-6">
                            <span>By
                                <?php if($showprintticket->user_id == null): ?>

                                    <?php if($showprintticket->cust != null): ?>


                                        <?php echo e($showprintticket->cust->username); ?>

                                        <span class="fs-12 text-muted">(<?php echo e($showprintticket->cust->userType); ?>)</span>


                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if(setting('customer_panel_employee_protect') == 'on'): ?>
                                    <?php echo e(setting('employeeprotectname')); ?>

                                <?php else: ?>
                                    <?php if($showprintticket->user_id != null): ?>
                                        <?php if($showprintticket->users != null): ?>


                                            <?php echo e($showprintticket->users->name); ?>

                                            <?php if(!empty($showprintticket->users->getRoleNames()[0])): ?>
                                            <span>(<?php echo e($showprintticket->users->getRoleNames()[0]); ?>)</span>
                                            <?php endif; ?>

                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <?php $__currentLoopData = $showprintticket->getMedia('ticket'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticketss): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div>
                                <img src="<?php echo e($ticketss->getFullUrl()); ?>" class="br-5" alt="<?php echo e($ticketss->file_name); ?>">

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>



                <?php $commentsprints = $showprintticket->comments()->latest()->get(); ?>


                <?php $__currentLoopData = $commentsprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commentsprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php if($commentsprint->cust_id != null): ?>
                

                <div class="border p-4 mt-2">
                    <!--- Image -->
                    <div>

                        <?php if($commentsprint->cust != null): ?>
                            <?php if($commentsprint->cust->image == null): ?>

                            <img src="<?php echo e(asset('uploads/profile/user-profile.png')); ?>"  class="media-object brround avatar-lg" alt="default">
                            <?php else: ?>

                            <img class="media-object brround avatar-lg" alt="<?php echo e($commentsprint->cust->image); ?>" src="<?php echo e(asset('uploads/profile/'. $commentsprint->cust->image)); ?>">
                            <?php endif; ?>
                        <?php else: ?>

                        <img src="<?php echo e(asset('uploads/profile/user-profile.png')); ?>"  class="media-object brround avatar-lg" alt="default">
                        <?php endif; ?>


                    </div>
                    <!--- username -->
                    <div>
                        <?php if($commentsprint->cust != null): ?>

                        <h5 class="font-weight-semibold">
                            <?php echo e($commentsprint->cust->username); ?>

                            <span class="border p-1 br-7 ms-2">
                                <?php echo e($commentsprint->cust->userType); ?>

                            </span>
                        </h5>
                        <?php else: ?>

                        <h5 class="font-weight-semibold text-muted">~</h5>
                        <?php endif; ?>
                    </div>
                    <!--- comment -->
                    <div>
                        <?php echo $commentsprint->comment; ?>

                    </div>
                    <!-- comment Images --->
                    <div>
                        <?php $__currentLoopData = $commentsprint->getMedia('comments'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commentss): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="file-image-1">
                            <div class="product-image ">

                                <img src="<?php echo e($commentss->getFullUrl()); ?>" class="br-5" alt="<?php echo e($commentss->file_name); ?>">

                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <span><?php echo e(lang('Created')); ?> - <?php echo e($commentsprint->created_at->timezone(setting('default_timezone'))->format('d-m-y')); ?>

                                <?php echo e($showprintticket->created_at->timezone(setting('default_timezone'))->format('h:i A')); ?></span>
                        </div>
                        <div class="col-6">
                            <span><?php echo e(lang('Replied By')); ?>

                                <?php if($commentsprint->user_id == null): ?>

                                    <?php if($commentsprint->cust != null): ?>


                                        <?php echo e($commentsprint->cust->username); ?>

                                        <span class="fs-12 text-muted">(<?php echo e($commentsprint->cust->userType); ?>)</span>


                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if(setting('customer_panel_employee_protect') == 'on'): ?>
                                    <?php echo e(setting('employeeprotectname')); ?>

                                <?php else: ?>
                                    <?php if($commentsprint->user_id != null): ?>
                                        <?php if($commentsprint->user != null): ?>


                                            <?php echo e($commentsprint->user->name); ?>

                                            <?php if(!empty($commentsprint->user->getRoleNames()[0])): ?>
                                            <span>(<?php echo e($commentsprint->user->getRoleNames()[0]); ?>)</span>
                                            <?php endif; ?>

                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>

                
                <?php endif; ?>
                <?php if($commentsprint->user_id != null): ?>
                    

                        <div class="border p-4 mt-2">
                            <!--- Image -->
                            <div>
                                <?php if(setting('customer_panel_employee_protect') == 'on'): ?>
                                    <img src="<?php echo e(asset('uploads/profile/user-profile.png')); ?>"
                                    class="media-object brround avatar-lg" alt="default">
                                <?php else: ?>
                                    <?php if($commentsprint->user != null): ?>
                                        <?php if($commentsprint->user->image == null): ?>

                                        <img src="<?php echo e(asset('uploads/profile/user-profile.png')); ?>"  class="media-object brround avatar-lg" alt="default">
                                        <?php else: ?>

                                        <img class="media-object brround avatar-lg" alt="<?php echo e($commentsprint->user->image); ?>" src="<?php echo e(asset('uploads/profile/'. $commentsprint->user->image)); ?>">
                                        <?php endif; ?>
                                    <?php else: ?>

                                        <img src="<?php echo e(asset('uploads/profile/user-profile.png')); ?>"  class="media-object brround avatar-lg" alt="default">
                                    <?php endif; ?>
                                <?php endif; ?>


                            </div>
                            <!--- username -->
                            <div>
                                <?php if(setting('customer_panel_employee_protect') == 'on'): ?>
                                    <h5 class="font-weight-semibold"><?php echo e(setting('employeeprotectname')); ?></h5>
                                <?php else: ?>
                                    <?php if($commentsprint->user != null): ?>
                                        <h5 class="font-weight-semibold"><?php echo e($commentsprint->user->name); ?><?php if(!empty($commentsprint->user->getRoleNames()[0])): ?><span class="border p-1 br-7 ms-2"><?php echo e($commentsprint->user->getRoleNames()[0]); ?></span><?php endif; ?></h5>
                                    <?php else: ?>
                                        <h5 class="font-weight-semibold text-muted">~</h5>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <!--- comment -->
                            <div>
                                <?php echo $commentsprint->comment; ?>

                            </div>
                            <!-- comment Images --->
                            <div>
                                <?php $__currentLoopData = $commentsprint->getMedia('comments'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commentss): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="file-image-1">
                                    <div class="product-image ">

                                        <img src="<?php echo e($commentss->getFullUrl()); ?>" class="br-5" alt="<?php echo e($commentss->file_name); ?>">

                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <span><?php echo e(lang('Created')); ?> - <?php echo e($commentsprint->created_at->timezone(setting('default_timezone'))->format('d-m-y')); ?> <?php echo e($showprintticket->created_at->timezone(setting('default_timezone'))->format('h:i A')); ?></span>
                                </div>
                                <div class="col-6">
                                    <span><?php echo e(lang('Replied By')); ?>

                                        <?php if($commentsprint->user_id == null): ?>

                                            <?php if($commentsprint->cust != null): ?>


                                                <?php echo e($commentsprint->cust->username); ?>

                                                <span class="fs-12 text-muted">(<?php echo e($commentsprint->cust->userType); ?>)</span>


                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if(setting('customer_panel_employee_protect') == 'on'): ?>
                                            <?php echo e(setting('employeeprotectname')); ?>

                                        <?php else: ?>
                                            <?php if($commentsprint->user_id != null): ?>
                                                <?php if($commentsprint->user != null): ?>


                                                    <?php echo e($commentsprint->user->name); ?>

                                                    <?php if(!empty($commentsprint->user->getRoleNames()[0])): ?>
                                                    <span>(<?php echo e($commentsprint->user->getRoleNames()[0]); ?>)</span>
                                                    <?php endif; ?>

                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    

                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

    </body>
</html>
<?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/user/ticket/ticketshowpdf.blade.php ENDPATH**/ ?>