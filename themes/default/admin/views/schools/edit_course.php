<div class="modal-dialog  modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_grade'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_course/".$id); ?>
       
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			<div class="form-group">
                <?php echo lang('code', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->code ?>" name="code" />
                </div>
            </div>		
            <div class="form-group">
                <?php echo lang('title', 'name'); ?>
                <div class="controls">
                    <input type="text" class="form-control" value="<?= $row->name ?>" name="name" />
                </div>
            </div>
			
	        <div class="form-group">
                <?= lang("document", "document") ?>
                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
                       data-show-preview="true" class="form-control file">
            </div>
            <div class="form-group">
                <?= lang("class", "stlclass"); ?>
                <?php 
                $class_opts = array('select');
                if($classes){
                    foreach ($classes as $class) {
                        $class_opts[$class->id] = $class->name;
                    }
                } ?>
                <?= form_dropdown('class_id', $class_opts, $row->class_id, 'id="stlclass" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("class") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
            </div>
            <div class="form-group">
                <?= lang("assign_teacher", "teacher"); ?>
                <?php 
                $teacher_opts = array('select');
                if($teachers){
                    foreach ($teachers as $teacher) {
                        $teacher_opts[$teacher->id] = $teacher->lastname.' '.$teacher->firstname;
                    }
                } ?>
                <?= form_dropdown('teacher_id', $teacher_opts, $row->teacher_id, 'id="stteacher" required data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("teacher") . '"  class="form-control input-tip select" style="width:100%;"'); ?>
            </div>
			
			<div class="form-group">
                <?php echo lang('description', 'description'); ?>
                <div class="controls">
                    <?= form_textarea('description', $this->bpas->decode_html($row->description), 'class="form-control" id="description"'); ?>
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