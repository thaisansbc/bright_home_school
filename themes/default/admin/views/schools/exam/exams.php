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
if ($this->input->post('program')) {
    $v .= "&program=" . $this->input->post('program');
}
if ($this->input->post('reference_no')) {
    $v .= "&reference_no=" . $this->input->post('reference_no');
}
if ($this->input->post('title')) {
    $v .= "&title=" . $this->input->post('title');
}
if ($this->input->post('program')) {
    $v .= "&program=" . $this->input->post('program');
}
if ($this->input->post('semester')) {
    $v .= "&semester=" . $this->input->post('semester');
}
if ($this->input->post('type')) {
    $v .= "&type=" . $this->input->post('type');
}
if ($this->input->post('note')) {
    $v .= "&note=" . $this->input->post('note');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
?>
<script>
    var oTable;
    $(document).ready(function () {
        oTable = $('#ExamTB').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getExams/'.($biller ? $biller->id : "null").'/'.($academic_year ? $academic_year : "null") . '?v=1' . $v); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.id = aData[0]; nRow.className = "count_link"; return nRow;
            },
            "aoColumns": [
                {"mRender": checkbox}, null, 
                {"mRender": fld}, null, null,
                null, null, null, null, null,
                {"bSortable": false, "mRender": attachment},
                {"bSortable": false}
            ]
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('title');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('program');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('semester');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('duration');?>]", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "[<?=lang('type');?>]", filter_type: "text", data: []},
			{column_number: 9, filter_default_label: "[<?=lang('note');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<style type="text/css">
    #ExamTB td:nth-child(2) { text-align: center !important; }
    #dtFilter-filter--ExamTB-1 { text-align: center !important; }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('examinations').' ('.($biller ? $biller->name : lang('all_billers')).') '.($academic_year ? $this->schools_model->getSessionByID($academic_year)->session: '');  ?></h2>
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
                            <a href="<?php echo admin_url('schools/add_exam'); ?>"  >
                                <i class="fa fa-plus"></i> <?= lang('add_examination') ?>
                            </a>                           
                        </li>
                      
						<li>
                            <a href="#" id="excel" data-action="export_excel">
                                <i class="fa fa-file-excel-o"></i> <?=lang('export_to_excel')?>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#" class="bpo"
								title="<b><?=lang("delete_examinations")?></b>"
								data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
								data-html="true" data-placement="left">
								<i class="fa fa-trash-o"></i> <?=lang('delete_examinations')?>
							</a>
						</li>
                    </ul>
                </li>
                <?php if (!empty($billers) && $this->config->item('one_biller') == false) { ?>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="<?= admin_url('schools/exams/null/'.($academic_year ? $academic_year : 'null')) ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
                            <li class="divider"></li>
                            <?php
                            foreach ($billers as $row) {
                                echo '<li><a href="' . admin_url('schools/exams/'.$row->id.'/'.($academic_year ? $academic_year : 'null')) . '"><i class="fa fa-home"></i>' . $row->name . '</a></li>';
                            } ?>
                        </ul>
                    </liv>
                <?php } if ($academic_years) { ?>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-calendar tip" data-placement="left" title="<?= lang("all") ?>"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="<?= admin_url('schools/exams/'.($biller ? $biller->id : 'null')) ?>"><i class="fa fa-calendar-o"></i> <?= lang('all') ?></a></li>
                            <li class="divider"></li>
                            <?php
                            foreach ($academic_years as $row) {
                                echo '<li><a href="' . admin_url('schools/exams/'.($biller ? $biller->id : 'null').'/'.$row->id) . '"><i class="fa fa-calendar-plus-o"></i>'.$row->session.'</a></li>';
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
                    <?php echo admin_form_open("schools/exams"); ?>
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
                                <?php
                                $sessions = $this->site->getSessions();
                                $session_opt = array();
                                if($sessions){
                                    foreach ($sessions as $session) {
                                        $session_opt[$session->id] = $session->session; 
                                    }
                                }
                                echo form_dropdown('academic_year', $session_opt, (isset($_POST['academic_year']) ? $_POST['academic_year'] : $this->Settings->current_session), 'id="academic_year" required class="form-control"');
                                ?>

                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("reference_no", "reference_no"); ?>
                                <?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : ""), 'class="form-control" id="reference_no" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("reference_no") . '"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("title", "title"); ?>
                                <?php echo form_input('title', (isset($_POST['title']) ? $_POST['title'] : ""), 'class="form-control" id="title" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("title") . '"'); ?>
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
                                <?php echo lang('semester', 'semester'); ?>
                                <?php
                                    $semester_opt[''] = lang('select') . ' ' . lang('semester');
                                    $semester_opt['1'] = lang('semester') . ' I';
                                    $semester_opt['2'] = lang('semester') . ' II';
                                    echo form_dropdown('semester', $semester_opt, (isset($_POST['semester']) ? $_POST['semester'] : ""), 'id="semester" class="form-control semester"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?php echo lang('type', 'type'); ?>
                                <?php
                                    $type_opt['']        = lang('select') . ' ' . lang('type');
                                    $type_opt['final']   = lang('final');
                                    $type_opt['re-exam'] = lang('re-exam');
                                    echo form_dropdown('type', $type_opt, (isset($_POST['type']) ? $_POST['type'] : ""), 'id="type" class="form-control type"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("note", "note"); ?>
                                <?php echo form_input('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="note" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("note") . '"'); ?>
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
                    echo admin_form_open('schools/exam_actions', 'id="action-form"');
                } ?>
                <div class="table-responsive">
                    <table id="ExamTB" class="table table-bordered table-condensed table-hover table-striped">
                        <thead>
                            <tr class="primary">
                                <th style="min-width: 10px; width: 10px; text-align: center !important;">
                                    <input class="checkbox checkth" type="checkbox" name="check"/>
                                </th>
                                <th class="col-xs-1" style="text-align: center !important;"><?= lang("academic_year") ?></th>
                                <th class="col-xs-1"><?= lang("date") ?></th>
                                <th class="col-xs-1"><?= lang("reference_no") ?></th>
                                <th class="col-xs-2"><?= lang("title") ?></th>
                                <th class="col-xs-1"><?= lang("program") ?></th>
                                <th class="col-xs-1"><?= lang("semester") ?></th>
                                <th class="col-xs-2"><?= lang("duration") ?></th>
                                <th class="col-xs-1"><?= lang("type") ?></th>
                                <th class="col-xs-2"><?= lang("note") ?></th>
                                <th style="max-width: 30px; text-align: center;"><i class="fa fa-file"></i></th>
                                <th style="max-width: 65px; text-align: center;"><?= lang("actions") ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="12" class="dataTables_empty"><?= lang('loading_data_from_server'); ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                            <tr class="active">
                                <th style="min-width: 10px; width: 10px; text-align: center !important;">
                                    <input class="checkbox checkft" type="checkbox" name="check"/>
                                </th>
                                <th></th>             
                                <th></th>             
                                <th></th>             
                                <th></th>                        
                                <th></th>             
                                <th></th>             
                                <th></th>             
                                <th></th>             
                                <th></th>   
                                <th style="max-width: 30px; text-align: center;"><i class="fa fa-file"></i></th>          
                                <th style="width: 65px; text-align: center;"><?= lang("actions") ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($Owner || $GP['bulk_actions']) { ?>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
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
    });
</script>