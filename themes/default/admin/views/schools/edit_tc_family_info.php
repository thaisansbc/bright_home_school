<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_family_info'); ?></h4>
		
        </div>
        <?=  admin_form_open_multipart("schools/edit_tc_family_info/".$id); ?>
        
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			
			<div class="row">
				
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('last_name', 'f_last_name'); ?>
						<div class="controls">
							<input type="text" id="f_last_name" required value="<?= $row->lastname ?>" name="f_last_name" class="form-control"/>
						</div>
					</div>
				</div>
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('first_name', 'f_first_name'); ?>
						<div class="controls">
							<input type="text" id="f_first_name" required value="<?= $row->firstname ?>" name="f_first_name" class="form-control"/>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('occupation', 'occupation'); ?>
						<div class="controls">
							<input type="text" id="f_occupation" value="<?= $row->occupation ?>" name="f_occupation" class="form-control"/>
						</div>
					</div>
				</div>
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('dob', 'dob'); ?>
						<div class="controls">
							<input type="text" id="f_dob" value="<?= $this->bpas->hrsd($row->dob) ?>" name="f_dob" class="form-control date"/>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('relationship', 'f_relationship'); ?>
						<div class="controls">
							<?php
								$relationships_= array();
								foreach ($relationships as $relationship) {
									$relationships_[$relationship->id] = $relationship->name; 
								}
								echo form_dropdown('f_relationship', $relationships_, $row->relationship, 'id="f_relationship" required class="form-control f_relationship"');
							?>
						</div>
					</div>
				</div>
				<div class="col-lg-6">	
					<div class="form-group">
						<?php echo lang('tel', 'tel'); ?>
						<div class="controls">
							<input type="text" id="f_tel" value="<?= $row->telephone ?>" name="f_tel" class="form-control"/>
						</div>
					</div>
				</div>
			</div>
			
			<div class="form-group">
				<?php echo lang('pob', 'pob'); ?>
				<div class="controls">
					<input type="text" id="f_pob" value="<?= $row->pob ?>" name="f_pob" class="form-control"/>
				</div>
			</div>
			
			<div class="form-group">
				<?php echo lang('address', 'address'); ?>
				<div class="controls">
					<input type="text" id="f_address" value="<?= $row->address ?>" name="f_address" class="form-control"/>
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