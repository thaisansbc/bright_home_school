<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_lesson'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/edit_lesson/".$id); ?>
       
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
		
            <div class="form-group">
                <?php echo lang('name', 'name'); ?>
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
                <?php echo lang('course', 'course'); ?>
                <div class="controls">
                    <?php 
                        $course_opts[''] = 'Please select';
                        if($courses){
                            foreach ($courses as $course) {
                                $course_opts[$course->id] = $course->name;
                            }
                        }
                    ?>
                    <?= form_dropdown('course', $course_opts, $row->course_id, 'id="course" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("course") . '"  class="form-control select" style="width:100%;"'); ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo lang('video_url', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" name="video_url" value="<?= $row->url ?>" />
                </div>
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