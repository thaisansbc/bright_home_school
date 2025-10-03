<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_skill'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_skill/".$id); ?>
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>	
            <div class="form-group">
                <?php echo lang('college', 'college'); ?> *
                <div class="controls">
                    <?php 
                    $cg[''] = lang('select_college');
                    if (!empty($colleges)) {
                        foreach ($colleges as $college) {
                            $cg[$college->id] = $college->name;
                        }
                    }
                    echo form_dropdown('college', $cg, $row->college_id, 'id="college" class="form-control college"'); ?>
                </div>
            </div>	
            <div class="form-group">
                <?php echo lang('code', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->code ?>" id="code" name="code" placeholder="Please Input Code" required="required"/>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('skill', 'name'); ?>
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