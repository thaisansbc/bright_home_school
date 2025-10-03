<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_emergency'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/edit_emergency/".$id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('relationship', 'e_relationship'); ?> *
					<div class="controls">
						<input value="<?= $row->relationship ?>" list="e_relationships" name="e_relationship" id="e_relationship" required class="form-control">
						<datalist id="e_relationships">
							<option value="<?= lang("grandfather") ?>">
							<option value="<?= lang("grandmother") ?>">
							<option value="<?= lang("uncle") ?>">
							<option value="<?= lang("aunty") ?>">
						</datalist>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('full_name', 'e_full_name'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->full_name ?>" id="e_full_name" name="e_full_name" required class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('phone', 'e_phone'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->phone ?>" id="e_phone" name="e_phone" required class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('facebook', 'e_facebook'); ?>
					<div class="controls">
						<input type="text" value="<?= $row->facebook ?>"  id="e_facebook" name="e_facebook" class="form-control"/>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<?php echo form_submit('edit_emergency', lang('submit'), 'class="btn btn-primary" id="edit_emergency"'); ?>
			</div>
		</div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$("select").select2();
	});
</script>