<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_testing_result'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_testing_result"); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            
			<div class="form-group">
                <?php echo lang('type', 'type'); ?>
                <div class="controls">
					<?php
						$type_opt["accepted"] = lang("accepted");
						$type_opt["rejected"] = lang("rejected");
					?>
					<?= form_dropdown('type', $type_opt ,'', 'class="form-control tip" id="type" required="required"'); ?>
                </div>
            </div>
			
			<div class="form-group">
                <?php echo lang('code', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" id="code" name="code" required="required"/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('name', 'name'); ?>
                <div class="controls">
                    <input type="text" class="form-control" id="name" name="name" required="required"/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea name="description" class="form-control"></textarea>
                </div>
            </div>
           
        </div>
        <div class="modal-footer">
            <?php echo form_submit('add_testing_result', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>