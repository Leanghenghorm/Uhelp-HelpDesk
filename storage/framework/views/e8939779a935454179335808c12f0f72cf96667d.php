<?php $__env->startSection('content'); ?>

<!--Page header-->
<div class="page-header d-xl-flex d-block">
	<div class="page-leftheader">
		<h4 class="page-title"><span class="font-weight-normal text-muted ms-2"><?php echo e(lang('Customer')); ?></span></h4>
	</div>
</div>
<!--End Page header-->

<!-- Customer Edit -->
<div class="col-xl-12 col-lg-12 col-md-12">
	<div class="card ">
		<div class="card-header border-0">
			<h4 class="card-title"><?php echo e(lang('Edit Customer')); ?></h4>
		</div>
		<form method="POST" action="<?php echo e(url('/admin/customer/' . $user->id)); ?>" enctype="multipart/form-data">
			<div class="card-body" >
				<?php echo csrf_field(); ?>

				<?php echo view('honeypot::honeypotFormFields'); ?>
				<div class="row">
					<div class="col-sm-6 col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('First Name')); ?></label>
							<input type="text" class="form-control <?php $__errorArgs = ['firstname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="firstname"  value="<?php echo e($user->firstname, old('firstname')); ?>" >
							<?php $__errorArgs = ['firstname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

								<span class="invalid-feedback" role="alert">
									<strong><?php echo e(lang($message)); ?></strong>
								</span>
							<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
						</div>
					</div>
					<div class="col-sm-6 col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Last Name')); ?></label>
							<input type="text" class="form-control <?php $__errorArgs = ['lastname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lastname"  value="<?php echo e($user->lastname, old('lastname')); ?>" >
							<?php $__errorArgs = ['lastname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

								<span class="invalid-feedback" role="alert">
									<strong><?php echo e(lang($message)); ?></strong>
								</span>
							<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
						</div>
					</div>
					<div class="col-sm-6 col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Username')); ?></label>
							<input type="text" class="form-control" name="name"  value="<?php echo e($user->username); ?>" readonly>
						</div>
					</div>
					<div class="col-sm-6 col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Email')); ?></label>
							<input type="email <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" class="form-control" name="email" Value="<?php echo e($user->email, old('email')); ?>">
							<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

								<span class="invalid-feedback" role="alert">
									<strong><?php echo e(lang($message)); ?></strong>
								</span>
							<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Country')); ?></label>
                            <select name="country" class="form-control select2 select2-show-search">
                                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->name); ?>" <?php echo e($country->name == $user->country ? 'selected' : ''); ?>><?php echo e($country->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Timezones')); ?></label>
							<select name="timezone" class="form-control select2 select2-show-search">
                                <?php $__currentLoopData = $timezones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $timezoness): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($timezoness->timezone); ?>" <?php echo e($timezoness->timezone == $user->timezone ? 'selected' : ''); ?>><?php echo e($timezoness->timezone); ?> <?php echo e($timezoness->utc); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
						</div>
					</div>
                    <?php if($customfield != null): ?>
                        <?php $__currentLoopData = $customfield; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customfields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($customfields->fieldtypes != 'textarea'): ?>
                                <?php if($customfields->privacymode == '1'): ?>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><?php echo e($customfields->fieldnames); ?></label>
                                            <input type="email" class="form-control" Value="<?php echo e(decrypt($customfields->values)); ?>" readonly>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><?php echo e($customfields->fieldnames); ?></label>
                                            <input type="email" class="form-control" Value="<?php echo e($customfields->values); ?>" readonly>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
					<div class="col-md-12">
						<div class="form-group">
							<label class="form-label"><?php echo e(lang('Status')); ?></label>
							<select class="form-control  select2" data-placeholder="<?php echo e(lang('Select Status')); ?>" name="status">
								<option label="<?php echo e(lang('Select Status')); ?>"></option>
								<?php if($user->status === '1'): ?>

								<option value="<?php echo e($user->status); ?>" <?php if($user->status === '1'): ?> selected <?php endif; ?>><?php echo e(lang('Active')); ?></option>
								<option value="0"><?php echo e(lang('Inactive')); ?></option>
								<?php else: ?>

								<option value="<?php echo e($user->status); ?>" <?php if($user->status === '0'): ?> selected <?php endif; ?>><?php echo e(lang('Inactive')); ?></option>
								<option value="1"><?php echo e(lang('Active')); ?></option>
								<?php endif; ?>

							</select>
						</div>
					</div>
					<div class="switch_section">
						<div class="switch-toggle d-flex mt-4">
							<a class="onoffswitch2">
								<input type="checkbox" data-id="<?php echo e($user->id); ?>" name="voilated" id="myonoffswitch181" class=" toggle-class onoffswitch2-checkbox sprukoswitch"  <?php if($user->voilated == 'on'): ?> checked="" <?php endif; ?>>
								<label for="myonoffswitch181" class="toggle-class onoffswitch2-label" data-id="<?php echo e($user->id); ?>"></label>
							</a>
							<label class="form-label ps-3"> <?php echo e(lang('Voilated Customer')); ?> </label>
						</div>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<div class="form-group float-end">
					<input type="submit" class="btn btn-secondary" value="<?php echo e(lang('Save Changes')); ?>" onclick="this.disabled=true;this.form.submit();">
				</div>
			</div>
		</form>
	</div>
</div>
<!-- End Customer Edit -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<!-- INTERNAL select2 js-->
<script src="<?php echo e(asset('assets/js/select2.js')); ?>?v=<?php echo time(); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.adminmaster', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/admin/customers/show.blade.php ENDPATH**/ ?>