<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
	.radio, .checkbox{
		display: revert !important;
	}
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_teacher_attendance'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
					$attrib = array('data-toggle' => 'validator', 'role' => 'form');
					echo admin_form_open_multipart("schools/add_teacher_attendance", $attrib);
                ?>
                <div class="row">
					<div class="col-md-12">
						<div class="panel panel-warning">
							<div class="panel-heading"><?= lang('please_select_these_before_adding_employee') ?></div>
							<div class="panel-body" style="padding: 5px;">
								<?php if ($Owner || $Admin || $GP['hr-id_cards_date']) { ?>
									<div class="col-md-4">
										<div class="form-group">
											<?= lang("date", "date"); ?>
											<?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="date" required="required"'); ?>
										</div>
									</div>
								<?php } ?>
								<div class="col-md-4">
									<div class="form-group">
										<?= lang("academic_year", "academic_year"); ?>
										<div class="controls">
											<?php echo form_input('academic_year', date("Y"), 'class="form-control year" id="academic_year" required="required" '); ?>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<?= lang("biller", "biller"); ?>
									<div class="form-group">
										<?php
										$bl[""] = "";
										foreach ($billers as $biller) {
											$bl[$biller->id] = $biller->name != '-' ? $biller->name : $biller->company;
										}
										echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ''), 'id="biller" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("biller") . '" required="required" class="form-control input-tip select" style="width:100%;"');
										?>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<?= lang("attendance_day", "attendance_day"); ?> *
										<div class="controls">
											<?php echo form_input('attendance_day', date("d/m/Y"), 'class="form-control date" id="att_date" required="required" '); ?>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<?= lang("teacher", "teacher"); ?>
									<div class="employee_box form-group">
										<?php
											$em[""] = lang("select")." ".lang("teacher");
											echo form_dropdown('teacher', $em, (isset($_POST['teacher']) ? $_POST['teacher'] : ''), 'id="employee" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("teacher") . '"  class="form-control input-tip select" style="width:100%;"');
										?>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <div class="col-lg-12">
                        <div class="col-md-12">
                            <div class="control-group table-group">
                                <label class="table-label"><?= lang("student"); ?> *</label>
                                <div class="controls table-controls">
                                    <table id="expTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                        <thead>
											<tr>
												<th><?= lang('ID') ?></th>
												<th><?= lang("name"); ?></th>
												<th><?= lang("class"); ?></th>
												<th><?= lang("room"); ?></th>
												<th><?= lang("subject"); ?></th>
												<th><?= lang("start_time"); ?></th>
												<th><?= lang("end_time"); ?></th>
												<th width="220"><?= lang("attendance"); ?></th>
												<th><?= lang("note"); ?></th>
												<th style="width: 30px !important; text-align: center;"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
											</tr>
                                        </thead>
                                        <tbody id="dataEmp"></tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="bt">
                            <div class="col-sm-12">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <?= lang("note", "note"); ?>
                                        <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="note" style="margin-top: 10px; height: 100px;"'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="fprom-group">
								<?php echo form_submit('add_attendance', $this->lang->line("submit"), 'id="add_attendance" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
							</div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		<?php if ($Owner || $Admin || $GP['hr-id_cards_date']) { ?>
			$("#date").datetimepicker({
				<?= ($Settings->date_with_time == 0 ? 'format: site.dateFormats.js_sdate, minView: 2' : 'format: site.dateFormats.js_ldate') ?>,
				fontAwesome: true,
				language: 'bms',
				weekStart: 1,
				todayBtn: 1,
				autoclose: 1,
				todayHighlight: 1,
				startView: 2,
				forceParse: 0
			}).datetimepicker('update', new Date());
		<?php } ?>
		function translateGender(x){
			if(x == "male"){
				return "<?= lang('male') ?>";
			} else {
				return "<?= lang('female') ?>";
			}
		}
		function getNameTeacher(){
			var biller_id     = $("#biller").val();
			var position_id   = $("#position").val();
			var department_id = $("#department").val();
			var group_id      = $("#group").val();
			var employee_id   = $("#employee").val();
			var att_date      = $("#att_date").val();
			var academic_year = $("#academic_year").val();
			$.ajax({
				type: "get", 
				async: true,
				url: site.base_url + "schools/get_class_attendance_teacher/",
				data : { 
					biller_id : biller_id,
					position_id : position_id,
					department_id : department_id,
					group_id : group_id,
					att_date : att_date,
					employee_id : employee_id,
					academic_year : academic_year
				},
				dataType: "json",
				success: function (data) {
					var dataEmp = "";
					if (data != false) {
						var i=0;
						$.each(data, function () {
								dataEmp += "<tr>";
									dataEmp += "<td><input name='tid[]' value='"+this.id+"' type='hidden'/>"+
											"<input name='teacher_id[]' value='"+this.teacher_id+"' type='hidden'/>"+this.code+"</td>";
									dataEmp += "<td>"+this.lastname+" "+this.firstname+"</td>";
									dataEmp += "<td>"+this.class+"</td>";
									dataEmp += "<td>"+this.room+"</td>";
									dataEmp += "<td>"+this.subject+"</td>";
									dataEmp += "<td>"+this.start_time+"</td>";
									dataEmp += "<td>"+this.end_time+"</td>";
									dataEmp += "<td>"+
											'<input type="radio" class="checkbox type" value="1" id="present'+this.id+'" name="att'+this.id+'" checked="checked" required="required">' +
										    '<label for="present'+this.id+'" class="padding05"><?= lang('present')?></label>'+
										    '<input type="radio" class="checkbox type" value="0" id="absent'+this.id+'" name="att'+this.id+'">'+
										    '<label for="absent'+this.id+'" class="padding05"><?= lang('absent')?></label>'
										+"</td>";
								dataEmp +="<td><input style='width: 100% !important;' type='text' name='note"+this.id+"' value=''></td>";	
								dataEmp += "<td class='text-center'><i class='fa fa-times tip pointer del' title='Remove' style='cursor:pointer'></i></td>";	
								dataEmp += "</tr>";
							i++;
						});
					}
					$("#dataEmp").html(dataEmp);
					$('select').select2();
				}
			});
		}
		
		$(document).on("change", "#biller, #academic_year", function () {	
			var biller_id = $(this).val();
			var employee_id = $("#employee").val();
			$.ajax({
				type: "get", 
				async: true,
				url: site.base_url + "schools/get_teachers/",
				data : { biller_id : biller_id },
				dataType: "json",
				success: function (data) {
					var employee_sel = "<select class='form-control' id='employee' name='employee'><option value=''><?= lang('select').' '.lang('employee') ?></option>";
					if (data != false) {
						$.each(data, function () {
							employee_sel += "<option value='"+this.id+"'>"+this.lastname+" "+this.firstname+" ("+this.code+")</option>";
						});
					}
					employee_sel += "</select>";
					$(".employee_box").html(employee_sel);
					$("#employee").val(employee_id);
					$('select').select2();
				}
			});
			getNameTeacher();
		});
		$(document).on("change", "#group, #position, #employee, #att_date, #academic_year", function () {	
			getNameTeacher();
		});
		$(document).on("click", ".del", function () {		
			var row = $(this).closest('tr');
			row.remove();
		});
	});
</script>