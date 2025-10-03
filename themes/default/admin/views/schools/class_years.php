<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script>
    $(document).ready(function () {
        oTable = $('#classYearData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= admin_url('schools/getClassYears/?v=1' . $v); ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
			"aoColumns" : [
				null,
				null,
				null, 
				{"bSortable": false,"sClass":"center"} 
			],
        }).fnSetFilteringDelay().dtFilter([
			{column_number: 0, filter_default_label: "[<?=lang('academic_year');?>]", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "[<?=lang('room');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('teacher');?>]", filter_type: "text", data: []},

        ], "footer");

    });

</script>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-clock-o"></i><?= lang('class_years'); ?> (<?= $class->code.' - '.$class->name ?>)</h2> 
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div id="form">
                    <?php echo admin_form_open("schools/class_years/".$class_id); ?>
                    <div class="row">
					
						<div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("academic_year", "academic_year"); ?>
                                <?php echo form_input('academic_year', (isset($_POST['academic_year']) ? $_POST['academic_year'] : date("Y")), 'class="form-control year" id="exacademic_year"'); ?>
                            </div>
                        </div>

						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label" for="teacher"><?= lang("teacher"); ?></label>
								<?php 
									$teacher_opt[0] = lang('select_teacher');
									if($teachers){
										foreach($teachers as $teacher){
											$teacher_opt[$teacher->id] = $teacher->lastname.' '.$teacher->firstname;
										}
									}
									echo form_dropdown('teacher', $teacher_opt , '', 'class="form-control" id="teacher"'); 
								?>
							</div>
						</div>
						
						
						<div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="room"><?= lang("room"); ?></label>
								<?php
									$room_opt = array();
									if($rooms){
										foreach ($rooms as $room) {
											$room_opt[$room->id] = $room->code.' - '.$room->name;
										}
									}
									echo form_dropdown('room', $room_opt, '', 'class="form-control" id="room"');	
								?>
                            </div>
                        </div>
						


                    </div>
                    <div class="form-group">
                        <div
                            class="controls"> <?php echo form_submit('submit_report', $this->lang->line("add"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>
                <div class="table-responsive">
                    <table id="classYearData" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr class="active">
							<th class="col-xs-2"><?= lang("academic_year"); ?></th>
							<th class="col-xs-2"><?= lang("room"); ?></th>
							<th class="col-xs-2"><?= lang("teacher"); ?></th>
							<th class="col-xs-1"><?= lang("actions"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="4" class="dataTables_empty"><?= lang('loading_data_from_server'); ?></td>
                        </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                        <tr class="active">
							<th></th>
                            <th></th>
							<th></th>
							<th><?= lang('actions')?></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

</script>





