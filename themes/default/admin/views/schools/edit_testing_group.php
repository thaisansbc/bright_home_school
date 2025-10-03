<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_testing_group'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_testing_group/".$id); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>		
            <div class="form-group">
                <?php echo lang('name', 'name'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->name ?>" name="name" />
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('academic_year', 'academic_year'); ?>
                <div class="controls">
                    <?php echo form_input('academic_year', $row->academic_year, 'class="form-control year" required="required" id="academic_year"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('testing_date', 'testing_date'); ?>
                <div class="controls">
                    <?php echo form_input('testing_date', $this->bpas->hrsd($row->testing_date), 'class="form-control date" required="required" id="testing_date"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('close_enrollment_date', 'close_enrollment_date'); ?>
                <div class="controls">
                    <?php echo form_input('close_enrollment_date', $this->bpas->hrsd($row->close_enrollment_date), 'class="form-control date" required="required" id="close_enrollment_date"'); ?>
                </div>
            </div>
			<div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <textarea name="description" class="form-control"><?= $this->bpas->decode_html($row->description) ?></textarea>
                </div>
            </div>
           
        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>