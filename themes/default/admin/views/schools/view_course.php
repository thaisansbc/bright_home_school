<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i><?= $course->name; ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                  	<div class="col-sm-4">
                  		<?php 
                        if($course->image){
                        echo '<img width="500" src="'.base_url().'assets/uploads/' . $course->image.'" >';
                        }?>
                  		<h4 style="font-size:16px; font-weight:bold;"><?= lang("title") ?></h4>
                  		<div>
                  			<p><?= $course->name; ?></p>
                  		</div>
                  		<h4 style="font-size:16px; font-weight:bold;"><?= lang("class") ?></h4>
                  		<div>
                  			<p><?= $classs->name; ?></p>
                  		</div>
                  		<h4 style="font-size:16px; font-weight:bold;"><?= lang("teacher") ?></h4>
                  		<div>
                  			<p><?= $teachers->firstname . ' ' . $teachers->lastname; ?></p>
                  		</div>
                  		<h4 style="font-size:16px; font-weight:bold;"><?= lang("description") ?></h4>
                  		<div>
                  			<p><?= $this->bpas->decode_html($course->description); ?></p>
                  		</div>
                  		<h4 style="font-size:16px; font-weight:bold;"><?= lang("created_by") ?></h4>
                  		<div>
                  			<p><?= $created_by->first_name . ' ' . $created_by->last_name; ?></p>
                  		</div>
                  	</div>
     				<div class="col-sm-8">
                  		<?php 
                  		if($lessons){
                  		foreach($lessons as $lesson){
                  		?>
                  		<div class="small-box padding1010">
                            <span style="font-size:15px; font-weight:bold;"><?= $lesson->name ?></span>
                            <div class="row">
                  				<div class="col-sm-5">
                  					<?php 
                  					if($lesson->url){
									   $width = 420;
									   $height = 325;
									   $full =1;$high=1;$auto=1;
									   $id = $lesson->url;

									   $fs = ($full == 1 ) ? 'allowfullscreen' : '';
									   $hd = ($high == 1 ) ? '?hd=1' : '';
									   $as = ($hd   == '') ? '?' : '&';
									   $ap = ($auto == 1 ) ? "$as" . 'autoplay=1' : '';
									 
								   		echo "<iframe class='youtube-player' type='text/html' width='$width' height='$height' src='http://www.youtube.com/embed/$id$hd$ap' $fs></iframe>";

                  					?>
									<?php }?>
                  				</div>
                  				<div class="col-sm-7">
                  					<?= $this->bpas->remove_tag($lesson->description) ?>
                  				</div>
                            	
                            </div>
                        </div>
                  		<?php
                  		}
                  		}
                  		?>
                  	</div>
                </div>
            </div>
        </div>
    </div>
</div>



