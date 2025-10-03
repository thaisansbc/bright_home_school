<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_teacher_attendance_excel'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                echo admin_form_open_multipart("schools/add_teacher_attendance_excel", $attrib);
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "date"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : $this->bpas->hrld(date('Y-m-d H:i:s'))), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
							</div>
						</div>
						
						<?php if ($Owner || $Admin || !$this->session->userdata('biller_id')) { ?>
							<div class="col-lg-4">
								<div class="form-group">
									<?php echo lang('biller', 'biller'); ?>
									<div class="controls">
										<?php
											$biller_ops= array();
											if($billers){
												foreach ($billers as $biller) {
													$biller_ops[$biller->id] = $biller->name; 
												}
											}
											echo form_dropdown('biller', $biller_ops, $Settings->default_biller, 'id="biller" required class="form-control biller"');
										?>
									</div>
								</div>
							</div>
						<?php } else {
							$biller_input = array(
											'type' => 'hidden',
											'name' => 'biller',
											'id' => 'slbiller',
											'value' => $this->session->userdata('biller_id'),
										);

										echo form_input($biller_input);
						} ?>
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("year", "year"); ?>
                                <?php echo form_input('year', (isset($_POST['year']) ? $_POST['year'] : date("Y")), 'class="form-control year" id="exyear"'); ?>
                            </div>
                        </div>
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("month", "month"); ?>
                                <?php echo form_input('month', (isset($_POST['month']) ? $_POST['month'] : date("m")), 'class="form-control month_only" id="exmonth"'); ?>
                            </div>
                        </div>
						
                        <div class="col-md-12">
                            <div class="fprom-group">
                                <?= form_submit('add_teacher_attendance_excel', lang("submit"), 'id="add_teacher_attendance_excel" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?></div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>

            </div>

        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
		function getSection(){
			var class_id = $("#class").val();
			$.ajax({
				url : "<?= admin_url("schools/get_section") ?>",
				type : "GET",
				dataType : "JSON",
				data : { class_id : class_id},
				success : function(data){
					if(data){
						$(".div_section").html(data.result);
						$("#section").select2();
					}
				}
			});
		}
		getSection();
		$("#class").live('change',function(){
			getSection();
		});
    });
</script>
