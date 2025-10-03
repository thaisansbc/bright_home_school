<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$v = "";
if ($this->input->post('academic_year')) {
    $v .= "&academic_year=" . $this->input->post('academic_year');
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
?>
<script>
    $(document).ready(function () {
        $('#CTData').dataTable({
            "aaSorting": [[0, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getFeesMaster/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [
                {"bSortable": false, "mRender": checkbox}, 
                null, null, null, null, null, 
                {"mRender": currencyFormat}, 
                {"bSortable": false}
            ]
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('academic');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('curriculum');?>]", filter_type: "text", data: []}, 
            {column_number: 4, filter_default_label: "[<?=lang('grade');?>]", filter_type: "text", data: []}, 
            {column_number: 5, filter_default_label: "[<?=lang('fee_type');?>]", filter_type: "text", data: []},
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
                        <a href="#" id="assign_fee" data-action="assign_fee">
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
            <div class="col-lg-12">
                <p class="introtext"><?= lang("list_results"); ?></p>
                <div id="form">
                    <?php echo admin_form_open("schools/fees_master"); ?>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="academic_year"><?= lang("academic_year"); ?></label>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $academic_year), 'class="form-control year" id="academic_year" placeholder="' . $this->lang->line("select") . " " . $this->lang->line("academic_year") . '"'); ?>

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
                        <div class="col-md-3">
                            <div class="form-group">
                                <?= lang('fee_type', 'fee_type'); ?>
                                <?php 
                                $fee_opts[''] = lang('select') . ' ' . lang('fee_type');
                                if($feestype){
                                    foreach ($feestype as $fee) {
                                        $fee_opts[$fee->id] = $fee->name;
                                    }
                                } 
                                echo form_dropdown('fee_type', $fee_opts, '', 'id="fee_type" class="form-control" required="required"');
                                ?>
                            </div>
                        </div>
                        <?php if($this->config->item("university")){ ?>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <?php echo lang('section', 'section'); ?>
                                <div class="controls">
                                    <?php 
                                        $get_fields = $this->site->getcustomfield('semester');
                                        if (!empty($get_fields)) {
                                            foreach ($get_fields as $field_id) {
                                                $seme_opts[$field_id->id] = $field_id->description;
                                            }
                                        }
                                    ?>
                                    <?= form_dropdown('section', '', (isset($_POST['section']) ? $_POST['section'] : ""), 'id="section" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("section") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
                                </div>
                            </div>
                        </div>
                        <?php }?>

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
                    <table id="CTData" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkth" type="checkbox" name="check"/>
                                </th>
                                <th><?= lang("biller"); ?></th>
                                <th style="width: 130px;"><?= lang("academic_year"); ?></th>
                                <th><?= lang("curriculum"); ?></th>
                                <th><?= lang("note"); ?></th>
                                
                                <th><?= lang("fee_type"); ?></th>
                                
                                <th style="text-align: right !important;"><?= lang("price"); ?></th>
                                <th style="width:100px;"><?= lang("actions"); ?></th>
                            </tr>                       
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                            <tr class="active">
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkft" type="checkbox" name="check"/>
                                </th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                          
                                <th style="text-align: right;"><?= lang("price"); ?></th>
                                <th><?= lang("actions"); ?></th>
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