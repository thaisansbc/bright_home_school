<script>
    function translateGender(x){
        if(x == 'male'){
            return "<?= lang('male') ?>";
        }else{
            return "<?= lang('female') ?>";
        }
    }

    $(document).ready(function () {
        'use strict';
        var oTable = $('#teacherTable').dataTable({
            "aaSorting": [[2, "asc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getTeachers/'.($biller ? $biller->id : '')); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.id = aData[0]; 
                nRow.className = "teacher_link";
                var action = $('td:eq(0)', nRow);
                return nRow;
            },
            "aoColumns": [{
                "bSortable": false,
                "mRender": checkbox
            }, 
            {"bSortable": false,"mRender": img_hl},
            {"sClass" : "center"}, 
            {"sClass" : "left"},
            {"sClass" : "left"},    
            {"sClass" : "left"},    
            {"sClass" : "left","mRender" : translateGender},
            {"sClass" : "left"},
            {"mRender" : row_status, "sClass" : "center"},
            {"bSortable": false, "sClass" : "center"}]
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 2, filter_default_label: "[<?=lang('code');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('lastname');?>]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[<?=lang('firstname');?>]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[<?=lang('bank_account');?>]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[<?=lang('gender');?>]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[<?=lang('phone');?>]", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>


<?php if ($Owner || $GP['bulk_actions']) {
        echo admin_form_open('schools/teacher_actions', 'id="action-form"');
    }
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('teachers').' ('.($biller ? $biller->name : lang('all_billers')).')'; ?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="<?php echo admin_url('schools/add_teacher/'); ?>">
                                <i class="fa fa-plus"></i> <?= lang('add_teacher') ?>
                            </a>                           
                        </li>
                        <li>
                            <a href="<?php echo admin_url('schools/import_teacher/'); ?>">
                                <i class="fa fa-plus"></i> <?= lang('import_teacher') ?>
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
                                title="<b><?=lang("delete_teachers")?></b>"
                                data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
                                data-html="true" data-placement="left">
                                <i class="fa fa-trash-o"></i> <?=lang('delete_teachers')?>
                            </a>
                            
                            
                            
                        </li>
                    </ul>
                </li>
                <?php if (!empty($billers) && $this->config->item('one_biller')==false) { ?>
                        <li class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-industry tip" data-placement="left" title="<?= lang("billers") ?>"></i></a>
                            <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                <li><a href="<?= admin_url('schools/teachers') ?>"><i class="fa fa-industry"></i> <?= lang('all_billers') ?></a></li>
                                <li class="divider"></li>
                                <?php
                                foreach ($billers as $biller) {
                                    echo '<li><a href="' . admin_url('schools/teachers/'.$biller->id) . '"><i class="fa fa-home"></i>' . $biller->name . '</a></li>';
                                }
                                ?>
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

                <div class="table-responsive">
                    <table id="teacherTable" cellpadding="0" cellspacing="0" border="0"
                           class="table table-condensed table-bordered table-hover table-striped dataTable">
                        <thead>
                            <tr>
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkth" type="checkbox" name="check"/>
                                </th>
                                <th><?php echo lang('photo'); ?></th>
                                <th><?php echo lang('code'); ?></th>
                                <th><?php echo lang('lastname'); ?></th>
                                <th><?php echo lang('firstname'); ?></th>
                                <th><?php echo lang('bank_account'); ?></th>
                                <th><?php echo lang('gender'); ?></th>
                                <th><?php echo lang('phone'); ?></th>                           
                                <th><?php echo lang('status'); ?></th>
                                <th><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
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
                            <th></th>
                            <th></th>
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
<?php if ($Owner || $GP['bulk_actions']) { ?>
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
    </script>
<?php } ?>