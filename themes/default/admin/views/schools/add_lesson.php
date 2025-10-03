<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('add_lesson'); ?></h4>
        </div>
        <?=  admin_form_open_multipart("schools/add_lesson"); ?>
        
		<div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
			
            <div class="form-group">
                <?php echo lang('title', 'title'); ?> *
                <div class="controls">
                    <input type="text" class="form-control" name="name" required="required"/>
                </div>
            </div>
            <div class="form-group">
                <?= lang("document", "document") ?>
                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
                       data-show-preview="true" class="form-control file">
            </div>

            <div class="form-group <?=$course_id? 'hide':''?>">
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
                    <?= form_dropdown('course', $course_opts, ($course_id? $course_id:''), 'id="course" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("course") . '"  class="form-control select" style="width:100%;"'); ?>
                </div>
            </div>

            <div class="form-group">
                <?php echo lang('video_url', 'code'); ?>
                <div class="controls">
                    <input type="text" class="form-control" name="video_url"/>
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
            <?php echo form_submit('submit', lang('submit'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<?= $modal_js ?>