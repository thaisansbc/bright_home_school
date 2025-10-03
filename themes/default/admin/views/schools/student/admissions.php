<style>
	.scroll_table{
		display: block;
    overflow-x: auto;
    white-space: nowrap;

	}
</style>
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$v = "";
if ($this->input->post('biller')) {
	$v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('academic_year')) {
	$v .= "&academic_year=" . $this->input->post('academic_year');
} else if ($academic_year) {
	$v .= "&academic_year=" . $academic_year;
}
if ($this->input->post('admission_no')) {
	$v .= "&admission_no=" . $this->input->post('admission_no');
}
if ($this->input->post('student_name')) {
	$v .= "&student_name=" . $this->input->post('student_name');
}
if ($this->input->post('gender')) {
	$v .= "&gender=" . $this->input->post('gender');
}
if ($this->input->post('program')) {
	$v .= "&program=" . $this->input->post('program');
}
if ($this->input->post('skill')) {
	$v .= "&skill=" . $this->input->post('skill');
}
if ($this->input->post('timeshift')) {
	$v .= "&timeshift=" . $this->input->post('timeshift');
}
if ($this->input->post('generation')) {
	$v .= "&generation=" . $this->input->post('generation');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
?>
<script>
	function translateGender(x){
		if(x == 'male') {
			return "<?= lang('male') ?>";
		} else {
			return "<?= lang('female') ?>";
		}
	}
    $(document).ready(function () {
        var oTable = $('#studentTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getAdmissions/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null") . '?v=1' . $v); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			'bStateSave': true,
			'fnStateSave': function (oSettings, oData) {
				localStorage.setItem('DataTables_' + window.location.pathname, JSON.stringify(oData));
			},
			'fnStateLoad': function (oSettings) {
				var data = localStorage.getItem('DataTables_' + window.location.pathname);
				return JSON.parse(data);
			},
			"search": {
				"caseInsensitive": false
			},
			'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				var oSettings = oTable.fnSettings();
				nRow.id       = aData[0]; 
				var action    = $('td:eq(17)', nRow);
				if(aData[16] == 'pending'){
					action.find('.unapproved_admission').remove();
				}else if(aData[16] == 'approved'){
					action.find('.approved_admission').remove();
					action.find('.edit_student').remove();
				}
				if(aData[16] == 'drop_out' || aData[16] == 'graduate'){
					action.find('.edit_student').remove();
				}
				if(aData[4] == 'new'){
					nRow.className = "student_admission_link sh_new";
				} else {
					nRow.className = "student_admission_link";
				}
				// if(aData[10] != 'active'){
				// 	var action_checkbox = $('td:eq(0)', nRow);
				// 	action_checkbox.find(".checkbox").attr("disabled", true);
				// 	action_checkbox.find(".checkbox").removeClass("multi-select");
				// 	nRow.className = nRow.className+" sh_"+aData[10];
				// }
				return nRow;
			},
            "aoColumns": [
            	{"bSortable": false, "mRender": checkbox}, 
				{"bSortable": false,"mRender": img_hl},
				{"sClass" : "center"},
				{"mRender": fld, "sClass" : "center"},
				{"sClass" : "center"}, 
				{"sClass" : "left"},
				{"sClass" : "left"},	
				{"sClass" : "left"},
				{"sClass" : "left","mRender" : translateGender},
				{"mRender": fd, "sClass" : "center"},
				null,null,null,null,null,null,
				{"mRender" : row_status, "sClass" : "center"},
				{"bVisible": false},
				{"bSearchable": false, "bSortable": false, "sClass" : "center"},
			]
        }).fnSetFilteringDelay().dtFilter([
        	{column_number: 2, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
        	{column_number: 3, filter_default_label: "[<?=lang('register_date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('admission_no');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('full_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('dob');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('telephone');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('city/province');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('skill');?>]", filter_type: "text", data: []},
			{column_number: 14, filter_default_label: "[<?=lang('timeshift');?>]", filter_type: "text", data: []},
			{column_number: 15, filter_default_label: "[<?=lang('scholarship');?>]", filter_type: "text", data: []},
			{column_number: 16, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 17, filter_default_label: "[<?=lang('type');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<div class="box">
    <div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('admissions').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year ? $this->schools_model->getSessionByID($academic_year)->session: ''); ?></h2>
		<div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?php echo admin_url('schools/add_student/'); ?>">
                                <i class="fa fa-plus"></i> <?= lang('add_student') ?>
                            </a>                           
                        </li>
						<li>
                            <a href="<?php echo admin_url('schools/import_student/'); ?>">
                                <i class="fa fa-plus"></i> <?= lang('import_student') ?>
                            </a>                           
                        </li>
						<li>
                            <a href="#" id="excel" data-action="export_excel">
                                <i class="fa fa-file-excel-o"></i> <?=lang('export_to_excel')?>
                            </a>
                        </li>
                        <li class="divider"></li>
						<li>
                            <a href="#" id="accepted_admission" data-action="accepted_admission">
                                <i class="fa fa-check"></i> <?=lang('accepted_admission')?>
                            </a>
                        </li>
						<li>
                            <a href="#" id="enroll_admission" data-action="enroll_admission">
                                <i class="fa fa-pencil-square-o"></i> <?=lang('enroll_admission')?>
                            </a>
                        </li>
						<li>
                            <a href="#" id="progress_admission" data-action="progress_admission">
                                <i class="fa fa-cog"></i> <?=lang('progress_admission')?>
                            </a>
                        </li>
						<li>
                            <a href="#" id="rejected_admission" data-action="rejected_admission">
                                <i class="fa fa-times"></i> <?=lang('rejected_admission')?>
                            </a>
                        </li>
						<li>
                            <a href="#" id="unapprove_admission" data-action="unapprove_admission">
                                <i class="fa fa-times"></i> <?=lang('unapproved_admission')?>
                            </a>
                        </li>
						<li class="divider"></li>
                        <li>
                            <a href="#" class="bpo"
								title="<b><?=lang("delete_students")?></b>"
								data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
								data-html="true" data-placement="left">
								<i class="fa fa-trash-o"></i> <?=lang('delete_students')?>
							</a>
						</li>
                    </ul>
                </li>
				<?php if (!empty($billers) && $this->config->item('one_biller') == false) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/admissions/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
							<li class="divider"></li>
							<?php
							foreach ($billers as $row) {
								echo '<li><a href="' . admin_url('schools/admissions/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
							} ?>
						</ul>
					</liv>
				<?php } if ($academic_years) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/admissions/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
							<li class="divider"></li>
							<?php
							foreach ($academic_years as $row) {
								echo '<li><a href="' . admin_url('schools/admissions/'.($biller ? $biller->id : 'null').'/'.$row->id) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->session.'</a></li>';
							} ?>
						</ul>
					</liv>
				<?php } ?>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/admissions"); ?>
					<div class="row">
						<?php if (($this->Owner || $this->Admin) || empty($count_billers)) { ?>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="biller"><?= lang("biller"); ?></label>
                                <?php
                                    $bl[""] = "";
                                    foreach ($billers as $biller) {
                                        $bl[$biller->id] = $biller->company != '-' ? $biller->company : $biller->name;
                                    }
                                    echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
                                ?>
                            </div>
                        </div>
                        <?php } elseif (!empty($billers) && count($count_billers) > 1) { ?>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="biller"><?= lang("biller"); ?></label>
                                <?php
                                    $bl[""] = "";
                                    $biller_id_ = $count_billers;
                                    foreach ($billers as $biller) {
                                        foreach ($biller_id_ as $key => $value) {
                                            if ($biller->id == $value) {
                                                $bl[$biller->id] = $biller->company != '-' ? $biller->company : $biller->name;
                                            }
                                        }
                                    }
                                    echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ''), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
                                ?>
                            </div>
                        </div>
                        <?php } ?>
						<div class="col-sm-3">
							<div class="form-group">
								<?= lang("academic_year", "academic_year"); ?>
		                      	<?php
		                      	$sessions = $this->site->getSessions();
		                      	$session_opt = array();
		                      	if($sessions){
		                      	    foreach ($sessions as $session) {
		                      	        $session_opt[$session->id] = $session->session; 
		                      	    }
		                      	}
		                      	echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST	['academic_year'] : $academic_year), 'id="academic_year" required class="form-control"');
		                      	?>
								<!-- <label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
								<php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $academic_year), 'class="form-control year" id="academic_year" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("academic_year") . '"'); ?> -->

							</div>
						</div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="admission_no"><?= lang("admission_no"); ?></label>
                                <?php echo form_input('admission_no', (isset($_POST['admission_no']) ? $_POST['admission_no'] : ""), 'class="form-control" id="admission_no" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("admission_no") . '"'); ?>
                            </div>
                        </div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="student_name"><?= lang("student_name"); ?></label>
                                <?php echo form_input('student_name', (isset($_POST['student_name']) ? $_POST['student_name'] : ""), 'class="form-control" id="student_name" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("student_name") . '"'); ?>
                            </div>
                        </div>
						<div class="col-sm-3">
							<div class="form-group">
								<?php echo lang('gender', 'gender'); ?>
								<?php 
									$gender['']       = lang('select') . ' ' . lang('gender');
									$gender['male']   = lang('male');
									$gender['female'] = lang('female');
								?>
								<?php echo form_dropdown('gender', $gender, (isset($_POST['gender']) ? $_POST['gender'] : ''), 'class="form-control" id="gender" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("gender") . '"'); ?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
								<?php echo lang('program', 'program'); ?>
								<?php
									$program_opt[''] = lang('select') . ' ' . lang('program');
									if($programs){
										foreach ($programs as $program) {
											$program_opt[$program->id] = $program->name; 
										}
									}
									echo form_dropdown('program', $program_opt, (isset($_POST['program']) ? $_POST['program'] : ""), 'id="program" class="form-control program"');
								?>
							</div>
						</div>
						<div class="col-sm-3">
							<div class="form-group">
							    <?php echo lang('skill', 'skill'); ?>
								<?php 
									$skill_opts[''] = lang('select') . ' ' . lang('skill');
									if($skills){
										foreach ($skills as $skill) {
											$skill_opts[$skill->id] = $skill->name;
										}
									} ?>
							    <?php echo form_dropdown('skill', $skill_opts, (isset($_POST['skill']) ? $_POST['skill'] : ""), 'id="skill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" '); ?>
							</div>        
						</div>          
						<div class="col-sm-3">
						    <div class="form-group">
						        <?php echo lang('timeshift', 'timeshift'); ?>
								<?php 
									$get_times = $this->site->getcustomfield('timeshift');
						            $time_opts ['']= lang('select') . ' ' . lang('timeshift');
						            if (!empty($get_times)) {
						                foreach ($get_times as $time) {
						                    $time_opts[$time->id] = $time->name;
						                }
						            }
								?>
						        <?= form_dropdown('timeshift', $time_opts,'', 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
						    </div>
						</div> 
						<div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ""), 'class="form-control date" id="start_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("start_date") . '" autocomplete="off" '); ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ""), 'class="form-control date" id="end_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("end_date") . '" autocomplete="off" '); ?>
                            </div>
                        </div>
                	</div>
	                <div class="form-group">
	                    <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
	                </div>
	                <?php echo form_close(); ?>
	            </div>
                <?php if ($Owner || $Admin || $GP['bulk_actions']) {
					echo admin_form_open('schools/admission_actions', 'id="action-form"');
				} ?>
				<input type="hidden" id="academic_year_action" name="academic_year_action" value="<?= $academic_year; ?>">
                <div class="table-responsive">
                    <table id="studentTable" cellpadding="0" cellspacing="0" border="0" class="scroll_table table table-condensed table-bordered table-hover table-striped dataTable">
                        <thead>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkth" type="checkbox" name="check"/>
								</th>
								<th style="width: 8px !important;"><?= lang('photo'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('academic_year'); ?></th>
								<th style="width: 10% !important; text-align: center !important;"><?= lang('register_date'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('admission_no'); ?></th>
								<th style="width: 15% !important;"><?= lang('student_id'); ?></th>
								<th style="width: 15% !important;"><?= lang('full_name_(khmer)'); ?></th>
								<th style="width: 15% !important;"><?= lang('full_name_(latin)'); ?></th>
								<th style="width: 8% !important;"><?= lang('gender'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('dob'); ?></th>
								<th style="width: 8% !important;"><?= lang('telephone'); ?></th>			
								<th style="width: 8% !important;"><?= lang('city/province'); ?></th>	
								<th style="width: 8% !important;"><?= lang('program'); ?></th>	
								<th style="width: 8% !important;"><?= lang('skill'); ?></th>	
								<th style="width: 8% !important;"><?= lang('time_shift'); ?></th>	
								<th style="width: 8% !important;"><?= lang('scholarship'); ?></th>	
								<th style="width: 5% !important; text-align: center !important;"><?= lang('status'); ?></th>
								<th><?= lang('type'); ?></th>
								<th><?= lang('actions'); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="16" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th style="width: 8px !important;"><?= lang('photo') ?></th>
								<th style="width: 8% !important; text-align: center !important;"></th>
								<th style="width: 10% !important;"></th>
								<th style="width: 8% !important; text-align: center !important;"></th>
								<th style="width: 15% !important;"></th>
								<th style="width: 15% !important;"></th>
								<th style="width: 15% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 15% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 8% !important;"></th>
								<th style="width: 5% !important; text-align: center !important;"></th>
								<th></th>
								<th style="width:85px;"><?= lang("actions"); ?></th>
							</tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<style type="text/css">
	#dtFilter-filter--studentTable-10, #dtFilter-filter--studentTable-4, #dtFilter-filter--studentTable-2 {
		text-align: center !important;
	}
</style>
<?php if ($Owner || $Admin || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
    <script language="javascript">
        $(document).ready(function () {
            $('#set_admin').click(function () {
                $('#usr-form-btn').trigger('click');
            });
        });
		$('#add_study_info').live('click',function(){
			var student_id = '';
			var intRegex = /^\d+$/;
			var i = 0;
			$('.input-xs').each(function(){
				if ($(this).is(':checked') && intRegex.test($(this).val())) {
					if(i==0){
						student_id += $(this).val();
						i=1;
					} else {
						student_id += "id"+$(this).val();
					}
				}
			});
			if(student_id==''){
				alert("<?= lang('no_student_selected') ?>")
				return false;
			} else {
				var link = '<?= anchor('schools/add_multi_study_info/#######', '<i class="fa fa-money"></i> ' . lang('add_study_info'), 'data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#myModal" class="add_study_info"')?>';
				var add_payment_link = link.replace("#######", student_id);
				$("#study_box").html(add_payment_link);
				$('.add_study_info').click();
				$("#study_box").html('<a href="javascript:void(0)" id="add_study_info" data-action="add_study_info"><i class="fa fa-money"></i> <?=lang('add_study_info')?></a>');		
				return false;
			}
		});
    </script>
<?php } ?>
<script>
	$(document).ready(function () {
		$('#form').hide();
        $('.toggle_down').click(function() {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function() {
            $("#form").slideUp();
            return false;
        });

		$('body').on('click', '#accepted_admission, #enroll_admission, #progress_admission, #rejected_admission, #unapprove_admission', function(e) {
			e.preventDefault();
			$('#form_action').val($(this).attr('data-action'));
			$('#action-form-submit').trigger('click');
		});
	});
</script>