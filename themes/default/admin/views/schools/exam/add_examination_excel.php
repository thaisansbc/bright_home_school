<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_examination_excel'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id' => 'stForm');
                echo admin_form_open_multipart("schools/add_examination_excel", $attrib);
                ?>
                <div class="row">
                    <div class="col-lg-12">
						<div class="col-md-4">
							<div class="form-group">
								<?= lang("date", "date"); ?>
								<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : $this->bpas->hrld(date('Y-m-d H:i:s'))), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
							</div>
						</div>
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : date("Y")), 'class="form-control year" '); ?>
                            </div>
                        </div>
						
						
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("year", "year"); ?>
                                <?php echo form_input('year', (isset($_POST['year']) ? $_POST['year'] : date("Y")), 'class="form-control year" '); ?>
                            </div>
                        </div>
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("month", "month"); ?>
                                <?php echo form_input('month', (isset($_POST['month']) ? $_POST['month'] : date("m")), 'class="form-control month_only" '); ?>
                            </div>
                        </div>
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="class"><?= lang("class"); ?></label>
								<?php
									$class_opt = array();
									if($classes){
										foreach ($classes as $class) {
											$class_opt[$class->id] = $class->code.' - '.$class->name;
										}
									}
									echo form_dropdown('class', $class_opt, '', 'class="form-control" id="class" required');	
								?>
                            </div>
                        </div>
						
						<div class="col-sm-4">
                            <div class="form-group">
								<label class="control-label" for="section"><?= lang("section"); ?></label>
								<div class="div_section">	
									<?php
										$sec_opt[0] = lang('select_section');
										echo form_dropdown('section', $sec_opt, '', 'class="form-control" id="section" required');	
									?>
								</div>
                            </div>
                        </div>
						
						<div class="col-sm-4">
                            <div class="form-group">
								<label class="control-label" for="final"><?= lang("final"); ?></label>
								<?php
									$final_opt[0] = lang('no');
									$final_opt[1] = lang('yes');
									echo form_dropdown('final', $final_opt, '', 'class="form-control" id="exfinal"');	
								?>
                            </div>
                        </div>
						
						

                        <div class="col-md-12">
                            <div class="fprom-group">
                                <?= form_submit('add_examination_excel', lang("submit"), 'id="add_examination_excel" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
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