		<?php $__env->startSection('styles'); ?>

		<!-- INTERNAl Summernote css -->
		<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/summernote/summernote.css')); ?>?v=<?php echo time(); ?>">

        <!-- INTERNAL Sweet-Alert css -->
		<link href="<?php echo e(asset('assets/plugins/sweet-alert/sweetalert.css')); ?>" rel="stylesheet" />
		<?php $__env->stopSection(); ?>

							<?php $__env->startSection('content'); ?>

							<!--Page header-->
							<div class="page-header d-xl-flex d-block">
								<div class="page-leftheader">
									<h4 class="page-title"><span class="font-weight-normal text-muted ms-2"><?php echo e(lang('Email Templates', 'menu')); ?></span></h4>
								</div>
							</div>
							<!--End Page header-->

							<div class="row">
								<!-- Email Template Edit -->
								<div class="col-xl-8 col-lg-12 col-md-12">
									<div class="card ">
										<div class="card-header border-0 d-flex">
											<h4 class="card-title"><?php echo e(lang('Email Template')); ?></h4>
                                            <?php if(setting('enable_gpt') == 'on'): ?>
                                                <button class="btn btn-primary ms-auto" id="gptmodal" data-target="#exampleModal234"><?php echo e(lang('Ask Chat GPT')); ?></button>
                                            <?php endif; ?>
										</div>
										<div class="card-body" >
											<form method="POST" action="<?php echo e(route('settings.email.update', [$template->id])); ?>" enctype="multipart/form-data">
												<?php echo csrf_field(); ?>

												<?php echo view('honeypot::honeypotFormFields'); ?>
												<div class="row">
													<div class="col-sm-12 col-md-12">
														<div class="form-group">
															<label class="form-label"><?php echo e(lang('Email Subject')); ?> <span class="text-red">*</span></label>
															<input type="text" class="form-control <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="subject" Value="<?php echo e(old('subject', $template->subject)); ?>">
															<?php $__errorArgs = ['subject'];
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
													<div class="col-sm-12 col-md-12">
														<div class="form-group">
															<label class="form-label"><?php echo e(lang('Email Body')); ?> <span class="text-red">*</span></label>
															<textarea class="form-control summernote <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="<?php echo e(lang('FAQ Answer')); ?>" name="body" id="answer" aria-multiline="true">
																<?php echo e(old('body', $template->body)); ?>

															</textarea>
															<?php $__errorArgs = ['body'];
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
													<div class="col-md-12 card-footer ">
														<div class="form-group float-end mb-0">
															<input type="submit" class="btn btn-secondary" value="<?php echo e(lang('Save Changes')); ?>" onclick="this.disabled=true;this.form.submit();">
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
								<div class="col-xl-4 col-lg-12 col-md-12">
									<div class="card">
										<div class="card-header border-0">
											<h4 class="card-title"><?php echo e(lang('Email Template Fields')); ?></h4>
										</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{Contact_name}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{Contact_email}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{Contact_subject}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{Contact_phone}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{Contact_message}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_username}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_id}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_title}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{comment}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_description}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_customer_url}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_admin_url}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ratinglink}}'; ?></div>

													</div>
												</div>
                                                <div class="col-md-6 col-sm-12 p-1">
                                                    <div class="border br-3 p-2">
                                                        <div class="fs-14 font-weight-semibold"><?php echo '{{url}}'; ?></div>

                                                    </div>
                                                </div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_overduetime}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_closingtime}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{ticket_status}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{replystatus}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{username}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{email}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{email_verify_url}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{guestotp}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{guestname}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{guestemail}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{reset_password_url}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{notification_subject}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{notification_message}}'; ?></div>

													</div>
												</div>
												<div class="col-md-6 col-sm-12 p-1">
													<div class="border br-3 p-2">
														<div class="fs-14 font-weight-semibold"><?php echo '{{notification_tag}}'; ?></div>

													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
								<!-- Email Template Edit -->
							</div>



                            <?php $__env->stopSection(); ?>

                            <?php $__env->startSection('modal'); ?>

                                <?php if(setting('enable_gpt') == 'on'): ?>
                                    <!-- GPT Model-->
                                    <div class="modal fade"  id="addgptmodal" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><?php echo e(lang('Ask Chat GPT')); ?></h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo view('honeypot::honeypotFormFields'); ?>
                                                    <div class="modal-body pb-0 position-relative">
                                                        <div class="form-group">
                                                            <label class="form-label"><?php echo e(lang('Type your query here')); ?></label>
                                                            <div class="d-flex gap-2">
                                                                <input type="text" class="form-control" placeholder="Enter Here" name="" id="spk_gpt">
                                                                <input type="button" class="btn btn-secondary" id="priority_form1"  value="<?php echo e(lang('Generate Text')); ?>">
                                                            </div>
                                                            <span class="invalid-feedback d-block mt-4" role="alert">
                                                                <strong id="error-message-gpt"></strong>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="gap-2 mt-sm-0 mt-3 me-2 position-absolute open-pen d-none" id="loader-gpt">
                                                        <div class="px-1 py-1 d-flex align-items-center">
                                                            <span class="avatar text-muted me-0 bg-transparent" style="background-image: url(&quot;<?php echo e(asset('assets/images/typing.gif')); ?>&quot;);">
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body pt-0">
                                                        <div class="form-group" id="main-gpt">
                                                            <div id="textares-gpt">
                                                                <label class="form-label"><?php echo e(lang('Generated text')); ?></label>
                                                                <div class="" >
                                                                    <div class="form-control openanswer" name="" id="answershow" ></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <input type="button" class="ms-0 btn btn-primary d-none" name="" id="copytoresponse-gpt" data-bs-dismiss="modal" value="<?php echo e(lang('Copy Response')); ?>">
                                                        <a href="#" class="btn btn-outline-danger" data-bs-dismiss="modal"><?php echo e(lang('Close')); ?></a>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- GPT Model end -->
                                <?php endif; ?>

                            <?php $__env->stopSection(); ?>
		<?php $__env->startSection('scripts'); ?>

		<!-- INTERNAL Summernote js  -->
		<script src="<?php echo e(asset('assets/plugins/summernote/summernote.js')); ?>?v=<?php echo time(); ?>"></script>

        <!-- INTERNAL Sweet-Alert js-->
		<script src="<?php echo e(asset('assets/plugins/sweet-alert/sweetalert.min.js')); ?>"></script>

		<!-- INTERNAL Index js-->
		<script src="<?php echo e(asset('assets/js/support/support-sidemenu.js')); ?>?v=<?php echo time(); ?>"></script>
        <script src="<?php echo e(asset('assets/js/support/support-createticket.js')); ?>?v=<?php echo time(); ?>"></script>

        <script type="text/javascript">

            $('body').on('click', '#gptmodal', function(){
                $('#spk_gpt').val('');
                $('#answershow').html('');
                $('#addgptmodal').modal('show');
                document.getElementById("copytoresponse-gpt").classList.add("d-none")
            });

        </script>

        <script type="module">
            import openai from "<?php echo e(asset('assets/js/openapi/openapi.min.js')); ?>"

            if(document.getElementById("priority_form1")){
                //Chat GPT
                document.getElementById("priority_form1").disabled = true

                var i

                if(document.getElementById("spk_gpt")){
                    ['click','keyup'].forEach( evt =>
                        document.getElementById("spk_gpt").addEventListener(evt,(ele)=>{
                            i = ele.target.value
                            if(i.length){
                                document.getElementById("priority_form1").disabled = false
                            }
                            else{
                                document.getElementById("priority_form1").disabled = true
                            }
                        })
                    );

                }



                document.getElementById("priority_form1").onclick = ()=>{
                    if(i){
                        // copytoresponse button
                        document.getElementById("copytoresponse-gpt").classList.add("d-none")
                        // End copytoresponse button

                        // Loader
                        document.getElementById("loader-gpt").classList.remove("d-none")
                        //End Loader


                        // text area

                        //Adding the text area
                        document.getElementById("answershow").innerText  = ""
                        //End Adding the text area

                        var aaaa;
                        aaaa = <?php echo json_encode(setting('openai_api')); ?>


                        const configuration = new openai.Configuration({
                            apiKey: aaaa,
                        });
                        const Openai = new openai.OpenAIApi(configuration);
                        const main = async ()=>{
                            const question = i
                            const completion = await Openai.createCompletion({
                                model: "text-davinci-003",
                                prompt: question,
                                max_tokens:2048,
                                temperature:1
                            })
                            return completion.data.choices[0].text
                        }
                        let responce = main()

                        responce.then((data)=>{

                            // Loader
                            document.getElementById("loader-gpt").classList.add("d-none")
                            //End Loader

                            //Adding the text area

                            document.getElementById("answershow").innerText  = data

                            // Adding the Copy Response
                            document.getElementById("copytoresponse-gpt").classList.remove("d-none")

                            //copytoresponse Button event
                            document.getElementById("copytoresponse-gpt").addEventListener("click",()=>{
                                document.querySelector(".note-editable").innerText = `${data}`
                                document.querySelector(".summernote").innerHTML = `${data}`
                            })
                        })

                        responce.catch((error)=>{
                            //To add The Error Message
                            document.getElementById("error-message-gpt").innerText = error?.response.data.error.message
                            //End To add The Error Message


                            // Loader
                            document.getElementById("loader-gpt").classList.add("d-none")
                            //End Loader

                            // copytoresponse button
                            document.getElementById("copytoresponse-gpt").classList.add("d-none")
                            // End copytoresponse button

                        })
                    }
                    else{
                        toastr.error('Please enter somthing!');
                        document.getElementById("priority_form1").disabled = true
                    }
                }
            }

        </script>

		<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.adminmaster', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /opt/lampp/htdocs/uhelp/resources/views/admin/email/edit.blade.php ENDPATH**/ ?>