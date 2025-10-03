<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('set_student_status_review'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/set_student_status_review/".$student_status->id, $attrib); 
			echo form_hidden('student_id', $student_status->student_id);
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<table class="table items table-striped table-bordered table-condensed table-hover sortable_table">
					<tr>
						<th colspan="2" class="text-center"><?= lang("student_information") ?></th>
					</tr>
					<tr>
						<th><?= lang("student_id") ?></th>
						<th><?= $student_status->number ?></th>
					</tr>
					<tr>
						<th><?= lang("student_name") ?></th>
						<th><?= $student_status->lastname." ".$student_status->firstname ?></th>
					</tr>
					<tr>
						<th><?= lang("student_name_latin") ?></th>
						<th><?= $student_status->lastname_other." ".$student_status->firstname_other ?></th>
					</tr>
					<tr>
						<th><?= lang("academic_year") ?></th>
						<th><?= $student_status->academic_year." - ".($student_status->academic_year + 1) ?></th>
					</tr>
					<tr>
						<th><?= lang("status") ?></th>
						<th><?= lang($student_status->status) ?></th>
					</tr>
				</table>
			</div>

			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('review_status', 'review_status'); ?>
					<div class="controls">
						<?php
							$status_opt["pending"] = lang("pending"); 
							$status_opt["black_list"] = lang("black_list"); 
							$status_opt["accepted"] = lang("accepted"); 
							echo form_dropdown('review_status', $status_opt, $student_status->review_status, 'class="form-control" id="review_status" required');
						?>
					</div>
				</div>
			</div>

			<div class="col-md-12">	
				<div class="form-group">
					<?= lang("document", "document") ?>
					<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
				</div>
			</div>
			
			<div class="col-md-12">	
				<div class="form-group">
					<?= lang("note", "note") ?>
					<?php echo form_textarea('review_note', $this->bpas->decode_html($student_status->review_note), 'class="form-control" id="review_note" style="margin-top: 10px; height: 100px;"'); ?>
				</div>
			</div>

			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('set_student_status_review', lang('submit'), 'class="btn btn-primary"'); ?>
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





