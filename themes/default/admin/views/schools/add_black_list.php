<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_black_list'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_black_list"); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="form-group">
                <?php echo lang('student_name', 'student_name'); ?>
                <div class="controls">
                    <input type="text" class="form-control" name="student_name" id="student_name" required/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('student_name_latin', 'student_name_latin'); ?>
                <div class="controls">
                    <input type="text" class="form-control" name="student_name_latin" />
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('father', 'father'); ?>
                <div class="controls">
                    <input type="text" class="form-control" id="father" name="father"/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('mother', 'mother'); ?>
                <div class="controls">
                    <input type="text" class="form-control" id="mother" name="mother"/>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('guardian', 'guardian'); ?>
                <div class="controls">
                    <input type="text" class="form-control" id="guardian" name="guardian"/>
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
            <?php echo form_submit('add_black_list', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>