<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_fault'); ?></h4>
		
        </div>
        <?=  admin_form_open_multipart("schools/edit_fault/".$id); ?>
			<div class="modal-body">
				<p><?= lang('enter_info'); ?></p>
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<?php echo lang('date', 'date'); ?>
							<div class="controls">
								<?php
									echo form_input('f_date', $this->bpas->hrsd($row->date) , 'class="form-control date" required id="date"');
								?>
							</div>
						</div>
						<div class="form-group">
							<?php echo lang('class', 'class'); ?>
							<div class="controls">
								<?php
									$class_ops= array();
									if($study_infos){
										foreach ($study_infos as $study_info) {
											$class_ops[$study_info->class_id.'#'.$study_info->academic_year] = $study_info->class.' - '.$study_info->academic_year; 
										}
									}
									echo form_dropdown('f_class', $class_ops, $row->class_id.'#'.$row->academic_year, 'id="class" required class="form-control class"');
								?>
							</div>
						</div>
						<div class="form-group">
							<?php echo lang('blacklist', 'blacklist'); ?>
							<div class="controls">
								<?php
									$blac_opt[0]= lang('no');
									$blac_opt[1]= lang('yes');
									echo form_dropdown('f_blacklist', $blac_opt, $row->blacklist, 'id="blacklist" class="form-control blacklist"');
								?>
							</div>
						</div>
						<div class="form-group">
							<?= lang("document", "f_document") ?>
							<input id="f_document" type="file" data-browse-label="<?= lang('browse'); ?>" name="f_document" data-show-upload="false" data-show-preview="false" class="form-control file">
						</div>
						<div class="form-group">
							<?php echo lang('description', 'description'); ?>
							<div class="controls">
								<textarea id="description" name="f_description" required class="form-control"><?= $this->bpas->decode_html($row->description) ?></textarea>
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