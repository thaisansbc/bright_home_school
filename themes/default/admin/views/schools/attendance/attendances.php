<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$v = "";
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('academic_year')) {
    $v .= "&academic_year=" . $this->input->post('academic_year');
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
if ($this->input->post('attendance_date')) {
    $v .= "&attendance_date=" . $this->input->post('attendance_date');
}
?>
<script>
    var oTable;
    $(document).ready(function () {
        oTable = $('#AttenData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getAttendances?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [
                {"mRender": checkbox}, 
                {"sClass" : "center"}, 
                {"mRender": fld}, 
                {"mRender": fd, "sClass" : "center"}, 
                null, null, null, null, null, 
                {"bSortable": false}
            ]
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('attendance_date');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('skill');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('year');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('semester');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('class');?>]", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "[<?=lang('subject');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<style type="text/css">
    #dtFilter-filter--AttenData-1, #dtFilter-filter--AttenData-3 {
        text-align: center !important;
    }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-barcode"></i><?= lang('student_attendances') . ' (' . ($biller ? $biller->name : lang('all_billers')).') '.$academic_year ?></h2>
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
                            <a href="<?php echo admin_url('schools/add_attendance_student'); ?>"  >
                                <i class="fa fa-plus"></i> <?= lang('add_attendance_student') ?>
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
                                title="<b><?=lang("delete_attendances")?></b>"
                                data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
                                data-html="true" data-placement="left">
                                <i class="fa fa-trash-o"></i> <?=lang('delete_attendances')?>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/attendances"); ?>
                    <div class="row">
                        <?php if (($this->Owner || $this->Admin) || empty($count_billers)) { ?>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="biller"><?= lang("biller"); ?></label>
                                <?php
                                    $bl[""] = lang('select') . ' ' . lang('biller');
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
                                <?= form_dropdown('timeshift', $time_opts, (isset($_POST['timeshift']) ? $_POST['timeshift'] : ""), 'id="timeshift" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("timeshift") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                            </div>
                        </div> 
                        <div class="col-sm-3">
                            <div class="form-group">
                                <?= lang("attendance_date", "attendance_date"); ?>
                                <?php echo form_input('attendance_date', (isset($_POST['attendance_date']) ? $_POST['attendance_date'] : ""), 'class="form-control date" id="attendance_date" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("attendance_date") . '"'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                <?php if ($Owner || $GP['bulk_actions']) {
                    echo admin_form_open('schools/attendance_actions', 'id="action-form"');
                } ?>
                <div class="table-responsive">
                    <table id="AttenData" class="table table-bordered table-condensed table-hover table-striped">
                        <thead>
                            <tr class="primary">
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkth" type="checkbox" name="check"/>
                                </th>
                                <th class="col-xs-1" style="text-align: center !important;"><?= lang("academic_year") ?></th>
                                <th class="col-xs-1"><?= lang("date") ?></th>
                                <th class="col-xs-1" style="text-align: center !important;"><?= lang("attendance_date") ?></th>
                                <th class="col-xs-2"><?= lang("skill") ?></th>
                                <th class="col-xs-1"><?= lang("year") ?></th>
                                <th class="col-xs-1"><?= lang("semester") ?></th>
                                <th class="col-xs-1"><?= lang("class") ?></th>
                                <th class="col-xs-3"><?= lang("subject") ?></th>
                                <th style="max-width: 35px; text-align:center;"><?= lang("actions") ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="11" class="dataTables_empty"><?= lang('loading_data_from_server'); ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                            <tr class="active">
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkft" type="checkbox" name="check"/>
                                </th>
                                <th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
                                <th style="width:35px; text-align:center;"><?= lang("actions") ?></th>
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