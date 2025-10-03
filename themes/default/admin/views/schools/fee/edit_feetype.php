<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_feetype'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_feetype/".$id); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>	
            <div class="form-group">
                <?php echo lang('fee_category', 'fee_category'); ?>
                <div class="controls">
                    <?php 
                        $get_fields = $this->site->getcustomfield('FeesCategory');
                        if (!empty($get_fields)) {
                            foreach ($get_fields as $field_id) {
                                $seme_opts[$field_id->id] = $field_id->name;
                            }
                        }
                    ?>
                    <?= form_dropdown('fee_category', $seme_opts, $row->fee_category_id, 'id="fee_category" class="form-control" style="width:100%;" required="required"'); ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('code', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->code ?>" id="code" name="code" placeholder="Please Input Code" required="required"/>
                </div>
            </div>

            <div class="form-group">
                <?php echo lang('name', 'name'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->name ?>" id="name" name="name" placeholder="Please Input Skill" required="required"/>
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