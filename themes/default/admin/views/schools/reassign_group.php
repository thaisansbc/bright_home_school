<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('reassign_group'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/reassign_group/".$testing->id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<table class="table items table-striped table-bordered table-condensed table-hover sortable_table">
					<tr>
						<th colspan="5" class="text-center"><?= lang("student_information") ?></th>
					</tr>
					<tr>
						<th class="text-left"><?= lang("full_name") ?></th>
						<td colspan="2" class="text-left"><?= $testing->stname ?></td>
						<th class="text-left"><?= lang("full_name_latin") ?></th>
						<td class="text-left"><?= $testing->stname_latin ?></td>
					</tr>
					<tr>
						<th class="text-left"><?= lang("dob") ?></th>
						<td colspan="2" class="text-left"><?= $this->bpas->hrsd($testing->stdob) ?></td>
						<th class="text-left"><?= lang("gender") ?></th>
						<td class="text-left"><?= lang($testing->stgender) ?></td>
					</tr>
					<?php
						$old_info_td = "";
						$new_info_td = "";
						$i = 1;
						if($testing_items){
							foreach($testing_items as $testing_item){
								$old_info_td .= "<tr>
													<td class='text-left'>".$testing_item->program_name."</td>
													<td class='text-left'>".$testing_item->grade_name."</td>
													<td class='text-left'>".$this->bpas->numberToKhmer($testing_item->o_academic_year)." - ".$this->bpas->numberToKhmer($testing_item->o_academic_year+1)."</td>
													<td class='text-left'>".$testing_item->o_school."</td>
												</tr>";
								if($i == 1){
									$new_biller = "<td colspan='2' rowspan='".(count($testing_items))."'><span class='data'>".$biller->company."</div></td>";	
								}else{
									$new_biller = "";	
								}			
											
								$new_info_td .= "<tr>
													<td class='text-left'>".$testing_item->program_name."</td>
													<td class='text-left'>".$testing_item->new_grade_name."</td>
													".$new_biller."
												</tr>";	
								$i++;
							}
						}
					?>
					<tr>
						<th class="text-left" rowspan="<?= $i ?>"><?= lang("study_history") ?></th>
						<th class="text-center"><?= lang("program") ?></th>
						<th class="text-center"><?= lang("grade") ?></th>
						<th class="text-center"><?= lang("academic_year") ?></th>
						<th class="text-center"><?= lang("old_school") ?></th>
					</tr>
					<?= $old_info_td ?>
					<tr>
						<th class="text-left" rowspan="<?= $i ?>"><?= lang("plan_to_study") ?></th>
						<th class="text-center"><?= lang("program") ?></th>
						<th class="text-center"><?= lang("grade") ?></th>
						<th colspan="2" class="text-center"><?= lang("academic_year") ?></th>
					</tr>
					<?= $new_info_td ?>
					<tr>
						<th class="text-left"><?= lang("group") ?></th>
						<td colspan="2" class="text-left"><?= $testing->group_name ?></td>
						<th class="text-left"><?= lang("testing_date") ?></th>
						<td class="text-left"><?= $this->bpas->hrsd($testing->testing_date) ?></td>
					</tr>
				</table>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('regroup', 'regroup'); ?>
					<div class="controls">
						<?php
							$group_opt[""] = lang("select")." ".lang("regroup"); 
							if($groups){
								foreach($groups as $group){
									$group_opt[$group->id] = $group->name.' - ['.$this->bpas->hrsd($group->testing_date).']';
								}
							}
							echo form_dropdown('regroup_id', $group_opt, $testing->regroup_id, 'class="form-control" id="regroup_id" required');
						?>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('reassign_group', lang('submit'), 'class="btn btn-primary"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
        $.fn.datetimepicker.dates['bms'] = <?=$dp_lang?>;
        $("#date").datetimepicker({
			format: site.dateFormats.js_ldate,
            fontAwesome: true,
            language: 'bms',
            weekStart: 1,
            todayBtn: 1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0
        }).datetimepicker('update', new Date());
    });
</script>





