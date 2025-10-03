<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_document'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_document/".$id); ?>
			<div class="modal-body">
				<p><?= lang('enter_info'); ?></p>
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<?php echo lang('title', 'd_name'); ?>
							<div class="controls">
								<input type="text" id="d_name" value="<?= $row->name ?>" required name="d_name" class="form-control"/>
							</div>
						</div>
						<div class="form-group">
							<?= lang("document", "d_document") ?>
							<input id="d_document" type="file" data-browse-label="<?= lang('browse'); ?>" name="d_document" data-show-upload="false" data-show-preview="false" class="form-control file">
						</div>
						<div class="form-group">
							<?php echo lang('description', 'd_description'); ?>
							<div class="controls">
								<textarea id="d_description" name="d_description" class="form-control"><?= $row->description ?></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
			</div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>