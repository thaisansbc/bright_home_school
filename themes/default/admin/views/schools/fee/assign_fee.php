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
// var_dump($v);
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
        var oTable = $('#studentTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getStudentsAssignFee/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null") . '?v=1' . $v); ?>',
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
				// nRow.id = aData[0]; 
				// nRow.className = "student_link ";
				// return nRow;
			},
            "aoColumns": [
				{"bSortable": false, "mRender": checkbox}, 
				{"bSortable": false, "mRender": img_hl},
				{"sClass" : "center"},
				{"sClass" : "left"}, 
				{"sClass" : "left"},
				{"sClass" : "left"},
				{"sClass" : "left", "mRender" : translateGender},
				{"sClass" : "left"},
				{"sClass" : "left"},
				{"sClass" : "left"},
				{"sClass" : "left"},
				{"sClass" : "left"},
				{"sClass" : "center"},
			]
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 2, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?=lang('student_id');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('full_name');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('full_name_latin');?>]", filter_type: "text", data: []},
			{column_number: 6, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
			{column_number: 7, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
			{column_number: 8, filter_default_label: "[<?=lang('skill');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []},
			{column_number: 10, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
			{column_number: 11, filter_default_label: "[<?=lang('timeshift');?>]", filter_type: "text", data: []},
			{column_number: 12, filter_default_label: "[<?=lang('batch');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<div class="breadcrumb-header">
    <h2 class="blue"><i class="fa-fw fa fa-building"></i><?= $page_title .' '.($academic_year ? $this->schools_model->getSessionByID($academic_year)->session: '');  ?></h2>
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
                        <a href="<?php echo admin_url('schools/add_grade_fee'); ?>" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#myModal">
                            <i class="fa fa-plus"></i> <?= lang('add_grade_fee') ?>
                        </a>
                    </li>
                     <li>
                        <a href="#" id="assign_fee" data-action="final_assign_fee" data-action-1="<?= $id; ?>">
                            <i class="fa fa-dollar"></i> <?= lang('assign_fee') ?>
                        </a>
                    </li>
                    <li>
                        <a href="#" id="excel" data-action="export_excel">
                            <i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?>
                        </a>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="#" class="bpo" title="<b><?= $this->lang->line('delete_grade_fee') ?></b>"
                            data-content="<p><?= lang('r_u_sure') ?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?= lang('i_m_sure') ?></a> <button class='btn bpo-close'><?= lang('no') ?></button>"
                            data-html="true" data-placement="left">
                            <i class="fa fa-trash-o"></i> <?= lang('delete_grade_fee') ?>
                         </a>
                     </li>
                </ul>
            </li>
        </ul>
    </div>
</div>
<div class="box">

    <div class="box-content">
        <div class="row">
              <div class="col-md-4">
                <p class="introtext"><?= lang("list_results"); ?></p> 
                <div class="table-responsive">
                    <table id="MFData" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="width: 130px;"><?= lang("academic_year"); ?></th>
                                <th><?= lang("curriculum"); ?></th>
                                <th><?= lang("fee_type"); ?></th>
                                <th style="text-align: right !important;"><?= lang("price"); ?></th>
                            </tr>                       
                        </thead>
                        <tbody>
                            <?php   
                            foreach($masterfeelist as $mfee){ 
                                echo '<tr>';
                                echo '<td>'.$mfee->session.'</td>';
                                echo '<td>'.$mfee->curriculum.'</td>';
                                echo '<td>'.$mfee->fee_type.'</td>';
                                echo '<td style="text-align: right !important;">'.$mfee->price.'</td>';
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                        <tfoot class="dtFilter">
                            <tr class="active"> 
                                <th></th>
                                <th></th>
                                <th></th>
                                <th style="text-align: right;"><?= lang("price"); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="col-md-8">
                <p class="introtext"><?= lang("list_results"); ?></p>
            	<div id="form">
                    <?php echo admin_form_open("schools/assign_fee/". $id); ?>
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
								<!-- <php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $academic_year), 'class="form-control year" id="academic_year" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("academic_year") . '"'); ?> -->
                                <?php
                                    $sessions = $this->site->getSessions();
                                    $session_opt = array();
                                    if($sessions){
                                        foreach ($sessions as $session) {
                                            $session_opt[$session->id] = $session->session; 
                                        }
                                    }
                                    echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] :  $academic_year), 'id="academic_year" required class="form-control"');
                                ?>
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
									$gender[""]       = lang("select") . " " . lang("gender");
									$gender["male"]   = lang("male");
									$gender["female"] = lang("female");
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
							    <?php echo lang('grade', 'grade'); ?>
								<?php 
									$grade_opts[''] = lang('select') . ' ' . lang('grade');
									if($grades){
										foreach ($grades as $grade) {
											$grade_opts[$grade->id] = $grade->name;
										}
									} ?>
							        <?php echo form_dropdown('grade', $grade_opts, (isset($_POST['grade']) ? $_POST['grade'] : ""), 'id="grade" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("grade") . '"  class="form-control input-tip select" '); ?>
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
						        <?= form_dropdown('timeshift', $time_opts, (isset($_POST['timeshift']) ? $_POST['timeshift'] : ''), 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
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
                <?php if ($Owner || $Admin || $GP['bulk_actions']) {
                    echo admin_form_open('schools/fees_master_actions', 'id="action-form"');
                } ?>
               <div class="table-responsive">
                    <table id="studentTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
                        <thead>
							<tr>
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkth" type="checkbox" name="check"/>
								</th>
								<th style="width: 3% !important;"><?= lang('photo'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('academic_year'); ?></th>
								<th style="width: 10% !important;"><?= lang('student_id'); ?></th>
								<th style="width: 12% !important;"><?= lang('full_name'); ?></th>
								<th style="width: 12% !important;"><?= lang('full_name_latin'); ?></th>
								<th style="width: 8% !important;"><?= lang('gender'); ?></th>
								<th style="width: 10% !important;"><?= lang('program'); ?></th>	
								<th style="width: 12% !important;"><?= lang('level'); ?></th>	
								<th style="width: 8% !important;"><?= lang('grade'); ?></th>	
								<th style="width: 8% !important;"><?= lang('class'); ?></th>
								<th style="width: 8% !important;"><?= lang('timeshift'); ?></th>
								<th style="width: 8% !important; text-align: center !important;"><?= lang('batch'); ?></th>
							</tr>
                        </thead>
                        <tbody>
							<tr>
								<td colspan="13" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
							</tr>
                        </tbody>
                        <tfoot class="dtFilter">
							<tr class="active">
								<th style="min-width:30px; width: 30px; text-align: center;">
									<input class="checkbox checkft" type="checkbox" name="check"/>
								</th>
								<th><?= lang('photo'); ?></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
							</tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="display: none;">
    <input type="hidden" name="form_action" value="" id="form_action"/>
    <input type="hidden" name="form_action_1" value="" id="form_action_1"/>
    <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
</div>
<?= form_close() ?>
<script language="javascript">
    $(document).ready(function () {
        $('#delete').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });
        $('#excel').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });
    });
</script>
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
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var academic_year = $("#academic_year").val();
        var program       = $('#program').val();
        var skill         = $('#skill').val();
        var grade         = $('#grade').val();
        var section       = '<?= $section; ?>';

        setSections(program, skill, grade, section);

        $(document).on('change', '#academic_year, #program, #skill, #grade', function(e) {
            var program = $('#program').val();
            var skill   = $('#skill').val();
            var grade   = $('#grade').val();
            setSections(program, skill, grade, null);
        });    
    });

    function setSections(program, skill, grade, section) {
        if (program != null && skill != null && grade != null && program != '' && skill != '' && grade != '') {
            $.ajax({
                type: 'GET',
                url: site.base_url + 'schools/getSectionsBy_program_skill_grade',
                data: { program_id: program, skill_id: skill, grade_id: grade },
                dataType: 'json',
                success: function (data) {
                    $('#section').find('option').remove().end();
                    $('#section').append('<option value="" selected="selected">Please select section</option>');
                    if (data) {
                        $(data).each(function (element, value){
                            $('#section').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                    $("#section").select2('val', section);
                }, 
            });
        }
    }
</script>