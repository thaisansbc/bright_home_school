<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_follow_up'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/add_follow_up/".$waiting->id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('date', 'date'); ?>
					<div class="controls">
						<?php
							echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : "") , 'class="form-control date_time" id="date" required');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('phone', 'phone'); ?>
					<div class="controls">
						<?php
							echo form_input('phone', (isset($_POST['phone']) ? $_POST['phone'] : $waiting->phone) , 'class="form-control" id="phone" required');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('customer_comment', 'customer_comment'); ?>
					<div class="controls">
						<textarea name="customer_comment" class="form-control" style="height:200px"></textarea>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('note', 'note'); ?>
					<div class="controls">
						<textarea name="note" class="form-control" style="height:200px"></textarea>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?= lang("document", "document") ?>
					<input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false" data-show-preview="false" class="form-control file">
				</div>
			</div>

			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('add_follow_up', lang('submit'), 'class="btn btn-primary"'); ?>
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





