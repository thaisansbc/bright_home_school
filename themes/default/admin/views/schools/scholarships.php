<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php 
    $v = "";
    if ($this->input->post('academic_year')) {
        $v .= "&academic_year=" . $this->input->post('academic_year');
    }
    if ($this->input->post('scholarship')) {
        $v .= "&scholarship=" . $this->input->post('scholarship');
    }
?>
<script>
    $(document).ready(function () {
        var oTable = $('#scholarshipTable').dataTable({
            "aaSorting": [],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getScholarships/' . '?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [
                {"bSortable": false, "mRender": checkbox},
			    null,
			    null,
			    {"mRender": decode_html},
                null,
			    {"bSortable": false, "sClass" : "center"}
            ],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
				var oSettings = oTable.fnSettings();
				nRow.id = aData[0];
				nRow.className = "";
				return nRow;
			},
			"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {}
		}).fnSetFilteringDelay().dtFilter([            
			{column_number: 1, filter_default_label: "[<?= lang("academic_year") ?>]", filter_type: "text", data: []},
			{column_number: 2, filter_default_label: "[<?= lang("scholarship") ?>]", filter_type: "text", data: []},
			{column_number: 3, filter_default_label: "[<?= lang("description") ?>]", filter_type: "text", data: []},				
			{column_number: 4, filter_default_label: "[<?= lang("price_group") ?>]", filter_type: "text", data: []},				
		], "footer");
    });
</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('scholarships') .' '. ($academic_year ? $this->schools_model->getSessionByID($academic_year)->session: '');  ?></h2>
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
                            <a href="<?php echo admin_url('schools/add_scholarship'); ?>" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#myModal">
                                <i class="fa fa-plus"></i> <?= lang('add_scholarship') ?>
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
								title="<b><?=lang("delete_scholarships")?></b>"
								data-content="<p><?=lang('r_u_sure')?></p><button type='button' class='btn btn-danger' id='delete' data-action='delete'><?=lang('i_m_sure')?></a> <button class='btn bpo-close'><?=lang('no')?></button>"
								data-html="true" data-placement="left">
								<i class="fa fa-trash-o"></i> <?=lang('delete_scholarships')?>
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
                    <?php echo admin_form_open("schools/scholarships"); ?>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="sh_academic_year"><?= lang("academic_year"); ?></label>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : $academic_year), 'class="form-control year" id="sh_academic_year"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="sh_scholarship"><?= lang("scholarship"); ?></label>
                                <?php echo form_input('scholarship', (isset($_POST['scholarship']) ? $_POST['scholarship'] : ""), 'class="form-control tip" id="sh_scholarship"'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                <?php if ($Owner || $GP['bulk_actions']) {
	                echo admin_form_open('schools/scholarship_actions', 'id="action-form"');
                } ?>
                <div class="table-responsive">
                    <table id="scholarshipTable" cellpadding="0" cellspacing="0" border="0" class="table table-condensed table-bordered table-hover table-striped dataTable">
                        <thead>
							<tr>
                                <th style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkth" type="checkbox" name="check"/>
                                </th>
								<th><?= lang("academic_year"); ?></th>
                                <th><?= lang("scholarship"); ?></th>
								<th><?= lang("description"); ?></th>
								<th><?= lang("price_group"); ?></th>
                                <th style="width: 100px; text-align: center !important;"><?= lang("actions"); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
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
								<th style="width: 100px; text-align: center;"><?= lang("actions"); ?></th>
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
            $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
            $('#set_admin').click(function () {
                $('#usr-form-btn').trigger('click');
            });
        });
    </script>
<?php } ?>