<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
if ($this->input->post('student_id')) {
	$v .= "&student_id=" . $this->input->post('student_id');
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
if ($this->input->post('grade')) {
	$v .= "&grade=" . $this->input->post('grade');
}
if ($this->input->post('section')) {
	$v .= "&section=" . $this->input->post('section');
}
if ($this->input->post('class')) {
	$v .= "&class=" . $this->input->post('class');
}
if ($this->input->post('timeshift')) {
	$v .= "&timeshift=" . $this->input->post('timeshift');
}
if ($this->input->post('batch')) {
	$v .= "&batch=" . $this->input->post('batch');
}
if ($this->input->post('generation')) {
	$v .= "&generation=" . $this->input->post('generation');
}
if ($this->input->post('scholarship')) {
	$v .= "&scholarship=" . $this->input->post('scholarship');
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
		if (x == 'male') {
			return "<?= lang('male') ?>";
		} else {
			return "<?= lang('female') ?>";
		}
	}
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
        oTable = $('#CFuData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
			'sAjaxSource': '<?= admin_url('schools/getStudentStatuses/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null").'?v=1' . $v); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
				var action = $('td:eq(13)', nRow);
                nRow.id = aData[0];
                nRow.className = "sh_student_status_link";
				if(aData[15] != "reconfirm"){
					action.find('.view_review').remove();
					action.find('.set_review').remove();
				}
				
				if(aData[15] != "suspend" || aData[16] == "enrolled"){
					action.find('.add_reenrollment').remove();
				}
				
                return nRow;
            },
            "aoColumns": [
            	{"mRender": checkbox}, 
            	{"mRender": fld}, null, null, null, null, null,
            	{"sClass" : "left", "mRender" : translateGender},
            	null,null,null,null,null,null,null,
            	{"mRender": student_status},
            	{"mRender": row_status}, 
            	{"bSortable": false,"mRender": attachment}, {"bSortable": false}],
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 4, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
			{column_number: 5, filter_default_label: "[<?=lang('student_name');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('student_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('skill');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('shift');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('semester');?>]", filter_type: "text", data: []},
			{column_number: 13, filter_default_label: "[<?=lang('room');?>]", filter_type: "text", data: []},
			{column_number: 14, filter_default_label: "[<?=lang('scholarship');?>]", filter_type: "text", data: []},
			{column_number: 15, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
			{column_number: 16, filter_default_label: "[<?=lang('review_status');?>]", filter_type: "text", data: []},
        ], "footer");
        <?php if($this->session->userdata('remove_stls')) { ?>
			if (localStorage.getItem('stldate')) {
				localStorage.removeItem('stldate');
			}
			if (localStorage.getItem('stlbiller')) {
				localStorage.removeItem('stlbiller');
			}
			if (localStorage.getItem('stlnote')) {
				localStorage.removeItem('stlnote');
			}
			if (localStorage.getItem('stlitems')) {
				localStorage.removeItem('stlitems');
			}
			if (localStorage.getItem('stlacademic_year')) {
				localStorage.removeItem('stlacademic_year');
			}
			if (localStorage.getItem('stlprogram')) {
				localStorage.removeItem('stlprogram');
			}
			if (localStorage.getItem('stlgrade')) {
				localStorage.removeItem('stlgrade');
			}
			if (localStorage.getItem('stlstatus')) {
				localStorage.removeItem('stlstatus');
			}
			if (localStorage.getItem('stlstatus_date')) {
				localStorage.removeItem('stlstatus_date');
			}
			if (localStorage.getItem('stlfrom_date')) {
				localStorage.removeItem('stlfrom_date');
			}
			if (localStorage.getItem('stlto_date')) {
				localStorage.removeItem('stlto_date');
			}
        <?php $this->bpas->unset_data('remove_stls'); } ?>
    });
</script>
<div class="box">
    <div class="box-header">
	  <h2 class="blue"><i class="fa-fw fa fa-heart-o"></i>
	  		<?= lang('student_statuses').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year? $this->schools_model->getSessionByID($academic_year)->session : '');?></h2>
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
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right" class="tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?= admin_url('schools/add_student_status') ?>"><i class="fa fa-plus-circle"></i> <?= lang('add_student_status') ?>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo" title="<b><?= $this->lang->line("delete_student_statuses") ?></b>" 
                                data-content="<p><?= lang('r_u_sure') ?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button>" 
                                data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> <?= lang('delete_student_statuses') ?>
                            </a>
                        </li>
                    </ul>
                </li>
				<?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/student_statuses/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
							<li class="divider"></li>
							<?php
							foreach ($billers as $row) {									
								echo '<li><a href="' . admin_url('schools/student_statuses/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
							} ?>
						</ul>
					</liv>
				<?php } if ($academic_years) { ?>
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
						<ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
							<li><a href="<?= admin_url('schools/student_statuses/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
							<li class="divider"></li>
							<?php
							foreach ($academic_years as $row) {
								echo '<li><a href="' . admin_url('schools/student_statuses/'.($biller ? $biller->id : 'null').'/'.$row->id) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->session.'</a></li>';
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
                    <?php echo admin_form_open("schools/student_statuses"); ?>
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
								<label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
								<?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $academic_year), 'class="form-control year" id="academic_year" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("academic_year") . '"'); ?>

							</div>
						</div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="student_id"><?= lang("student_id"); ?></label>
                                <?php echo form_input('student_id', (isset($_POST['student_id']) ? $_POST['student_id'] : ""), 'class="form-control" id="student_id" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("student_id") . '"'); ?>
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
									echo form_dropdown('program', $program_opt, (isset($_POST['program']) ? $_POST['program'] : ""), 'id="stlprogram" class="form-control program"');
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
							    <?php echo form_dropdown('skill', $skill_opts, (isset($_POST['skill']) ? $_POST['skill'] : ""), 'id="stlskill" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("skill") . '"  class="form-control input-tip select" '); ?>
							</div>        
						</div>  
						<div class="col-sm-3">
							<div class="form-group">
							    <?php echo lang('grade', 'grade'); ?>
								<?php 
									$grade_opts[''] = lang('select') . ' ' . lang('grade');
									if($grades){
										foreach ($grades as $grade) {
											$grade_opts[$grade->id] = $grade->name;
										}
									} ?>
							    <?php echo form_dropdown('grade', $grade_opts, (isset($_POST['grade']) ? $_POST['grade'] : ""), 'id="stlgrade" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" '); ?>
							</div>      
						</div>
						<div class="col-md-3">
				            <div class="form-group">
				                <?php echo lang('section', 'stlsection'); ?>
					            <div class="controls">
					                <?= form_dropdown('section', '', '', 'id="stlsection" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
					            </div>
					        </div>
					    </div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="class"><?= lang("class"); ?></label>
                                <?php echo form_input('class', (isset($_POST['class']) ? $_POST['class'] : ""), 'class="form-control" id="class" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("class") . '"'); ?>
                            </div>
                        </div> 
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="room"><?= lang("room"); ?></label>
								<?php
									$room_opt = array();
									if($rooms){
										$room_opt ['']= lang('select');
										foreach ($rooms as $room) {
											$room_opt[$room->id] = $room->code.' - '.$room->name;
										}
									}
									echo form_dropdown('room', $room_opt, '', 'class="form-control" id="room"');	
								?>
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
						        <?= form_dropdown('timeshift', $time_opts, (isset($_POST['timeshift']) ? $_POST['timeshift'] : ''), 'id="stltimeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
						    </div>
						</div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="batch"><?= lang("batch"); ?></label>
                                <?php echo form_input('batch', (isset($_POST['batch']) ? $_POST['batch'] : ""), 'class="form-control" id="batch" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("batch") . '"'); ?>
                            </div>
                        </div>  
						<div class="col-sm-3 hide">
                            <div class="form-group">
                                <label class="control-label" for="generation"><?= lang("generation"); ?></label>
                                <?php echo form_input('generation', (isset($_POST['generation']) ? $_POST['generation'] : ""), 'class="form-control" id="generation" placeholder="' . $this->lang->line("input") . " " . $this->lang->line("generation") . '"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
						    <div class="form-group">
						        <?php echo lang('scholarship', 'scholarship'); ?>
								<?php 
						            $sls [''] = lang('select') . ' ' . lang('scholarship');
						            if (!empty($scholarships)) {
						                foreach ($scholarships as $scholarship) {
						                    $sls[$scholarship->id] = $scholarship->name;
						                }
						            }
								?>
						        <?= form_dropdown('scholarship', $sls, (isset($_POST['scholarship']) ? $_POST['scholarship'] : ''), 'id="scholarship" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("scholarship") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
						    </div>
						</div>
						<div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ""), 'class="form-control date" id="start_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("start_date") . '"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ""), 'class="form-control date" id="end_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("end_date") . '"'); ?>
                            </div>
                        </div>  
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                <?php if ($Owner || $Admin || $GP['bulk_actions']) { echo admin_form_open('schools/student_status_actions', 'id="action-form"'); } ?>
                <div class="table-responsive">
                    <table id="CFuData" class="table table-bordered table-hover table-striped">
                        <thead>
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th><?= lang("date"); ?></th>
								<th><?= lang("biller"); ?></th>
								<th><?= lang("academic_year"); ?></th>      
								<th><?= lang("student_id"); ?></th>   
								<th><?= lang("student_name"); ?></th>   
								<th><?= lang("student_name_latin"); ?></th>   
								<th><?= lang("gender"); ?></th>
								<th><?= lang("program"); ?></th>
								<th><?= lang("skill"); ?></th>
								<th><?= lang("timeshift"); ?></th>
								<th><?= lang("grade"); ?></th>
								<th><?= lang("semester"); ?></th>
								<th><?= lang("room"); ?></th>
								<th><?= lang("scholarship"); ?></th>
								<th><?= lang("status"); ?></th>
								<th><?= lang("review_status"); ?></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="width:115px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="19" class="dataTables_empty"><?= lang("loading_data"); ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th></th><th></th><th></th><th></th>
								<th></th>
								<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
								<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
								<th style="width:115px; text-align:center;"><?= lang("actions"); ?></th>
							</tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($Owner || $Admin || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
<?php } ?>