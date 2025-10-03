<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_bank'); ?></h4>
        </div>
		<?php
			$attrib = array('data-toggle' => 'validator', 'role' => 'form');
			echo admin_form_open_multipart("schools/edit_bank/".$id, $attrib); 
		?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('belong_to', 'b_belong_to'); ?> *
					<div class="controls">
						<input value="<?= $row->belong_to ?>" list="b_belong_tos" name="b_belong_to" id="b_belong_to" required class="form-control">
						<datalist id="b_belong_tos">
							<option value="<?= lang("father") ?>">
							<option value="<?= lang("mother") ?>">
							<option value="<?= lang("father_mother") ?>">
							<option value="<?= lang("guardian") ?>">
							<option value="<?= lang("student") ?>">
						</datalist>
						
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('bank_name', 'b_bank_name'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->bank_name ?>" id="b_bank_name" name="b_bank_name" required class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('account_name', 'b_account_name'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->account_name ?>" id="b_account_name" name="b_account_name" required class="form-control"/>
					</div>
				</div>
			</div>
			<div class="col-md-12">	
				<div class="form-group">
					<?php echo lang('account_number', 'b_account_number'); ?> *
					<div class="controls">
						<input type="text" value="<?= $row->account_number ?>" id="b_account_number" name="b_account_number" required class="form-control"/>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<?php echo form_submit('edit_bank', lang('submit'), 'class="btn btn-primary" id="edit_bank"'); ?>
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