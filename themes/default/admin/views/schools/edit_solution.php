<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_solution'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/edit_solution/".$solution->id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('date', 'date'); ?>
					<div class="controls">
						<?php
							echo form_input('date', $this->bpas->hrld($solution->date,true) , 'class="form-control date_time" id="date" required');
						?>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('solution', 'solution'); ?> *
					<div class="controls">
						<textarea name="solution" required class="form-control" style="height:200px"><?= $solution->solution ?></textarea>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('status', 'status'); ?>
					<div class="controls">
						<?php
							$status_opt["send"] = lang("send");
							$status_opt["save"] = lang("save");
							echo form_dropdown('status', $status_opt,$solution->status , 'class="form-control" id="status"');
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

			<div class="clearfix"></div>
			<div class="modal-footer">
				<?php echo form_submit('edit_solution', lang('submit'), 'class="btn btn-primary"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<?= $modal_js ?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>






