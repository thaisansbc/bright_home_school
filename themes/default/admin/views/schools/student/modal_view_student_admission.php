<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
	@media print{
		@page{
			margin: 5mm; 
		}
		body {
			-webkit-print-color-adjust: exact !important;  
			color-adjust: exact !important;         
		}
	}
	.title{
		font-family:Khmer OS Muol Light !important;
		margin-bottom:5px !important;
		margin-top:5px !important
	}
	table td{
		line-height: 20px !important
	}
	.main_div{
		font-family:Khmer OS Siemreap !important; 
		font-size:11px !important;
		padding-left:25px;
	}
	.data{ 
		display:inline !important;
		margin-left:5px !important;
		margin-right:5px !important;
		font-weight: bold !important; 
		font-size:12px !important;
		font-family: 'Ubuntu','Suwannaphum', sans-serif; 
	}
</style>
<div class="modal-dialog modal-lg main_content">
	<div class="modal-content">
		<div class="modal-body main_div">
			<div class="tab-content">
                <img class="img-responsive" style="height:120px;margin: 10px auto; margin-top: -10px;" src="<?php echo base_url() ?>assets/uploads/logos/<?php echo $Settings->logo; ?>">
                <img class="profile-user-img img-responsive" style="height:120px;margin-right: 5%; margin-top: -5%;" src="<?php
                if (!empty($student->photo)) {
                    echo base_url('assets/uploads/') . $student->photo;
                } else {
                    echo base_url() . "assets/uploads/no_image.png";
                }
                ?>" alt="User profile picture">

                <h3 style="font-family: 'Times New Roman'; font-weight: bold; color: #000080; margin-top: -15px;"><center>STUDENT APPLICATION FORM</center></h3>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 12%;"><span style="margin-right: 20px; vertical-align: top;"><?php echo $this->lang->line('applying_for') . ': '; ?></span></td>
                            <td style="width: 80%;">
                                <table>
                                <?php 
                                    if(!empty($curriculums)) {
                                        $i = 1;
                                        foreach ($curriculums as $key => $curriculum) { 
                                            if($i == 1) { echo "<tr>"; } ?>
                                                <td>
                                                    <div class="form-check" style="display: inline-block; margin: 0 20px;">
                                                        <input class="form-check-input" type="radio" name="flexRadioDefault_curriculum" id="flexRadioDefault<?= $key ?>" value="<?= $curriculum->id ?>" <?= $student->curriculum == $curriculum->id ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="flexRadioDefault_curriculum<?= $key ?>"><?= $curriculum->name ?></label>
                                                    </div>
                                                </td>
                                <?php       if($i == 3) { echo "</tr>"; $i = 0; }
                                            $i++;
                                        } ?>
                                            <td>
                                                <div class="form-check" style="display: inline-block; margin: 0 20px;">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault_curriculum" id="flexRadioDefault<?= count($curriculums) ?>" value="" <?= empty($student->curriculum) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="flexRadioDefault_curriculum<?= count($curriculums) ?>">Other ...........................</label>
                                                </div>
                                            </td>
                                    <?php
                                    } 
                                ?>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 12.5%;"><?php echo $this->lang->line('start_date') . ': '; ?></td>
                            <td style="width: 70%;"><?php echo $this->bpas->fld($student->created_at); ?></td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 500px;"><?php echo $this->lang->line('student_name') . ' (' . $this->lang->line('family_name') . ', ' . $this->lang->line('first_name_') . ')'; ?></td>
                            <td style="width: 400px;"><?php echo $this->lang->line('nick_name'); ?></td>
                            <td style="width: 400px;"><?php echo $this->lang->line('citizenship'); ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $student->lastname . ' ' . $student->firstname; ?></td>
                            <td style="width: 400px;"><?php echo $student->firstname_other ? $student->firstname_other : "&nbsp;"; ?></td>
                            <td style="width: 400px;"><?php echo $student->firstname_other ? $student->firstname_other : "&nbsp;"; ?></td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 15.2%;"></td>
                            <td style="width: 15%;"><?php echo $this->lang->line('age') . ': test'; ?></td>
                            <td style="width: 28%;">
                                <div>
                                    <div class="form-check" style="display: inline-block; margin: 0 5px;">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" <?= strtolower($student->gender) == 'male' || strtolower($student->gender) == 'm' ? 'checked' : ''?>>
                                        <label class="form-check-label" for="flexRadioDefault1"><?php echo $this->lang->line('male'); ?></label>
                                    </div>
                                    <div class="form-check" style="display: inline-block; margin: 0 5px;">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" <?= strtolower($student->gender) == 'female' || strtolower($student->gender) == 'f' ? 'checked' : ''?>>
                                        <label class="form-check-label" for="flexRadioDefault2"><?php echo $this->lang->line('female'); ?></label>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $this->lang->line('passport_number') . ': test'; ?></td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 25%;"><?php echo $this->lang->line('date_of_birth') . ' (DD/MM/YY)' . ': '; ?></td>
                            <td style="width: 60%;"><?php echo $this->bpas->fld($student->dob); ?></td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 12.5%;"><?php echo $this->lang->line('home_address') . ': '; ?></td>
                            <td style="width: 70%;">
                                <?php 
                                    $str = "";
                                    if(!empty($student->current_address)){
                                        $cur_address = explode('__', $student->current_address);
                                        foreach($cur_address as $address){
                                            if($address != "EMPTY")
                                            $str .= $address . ' ';
                                        }
                                    }
                                    echo $str;
                                ?>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 35%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 32%;"><?php echo $this->lang->line('email_address') . ': '; ?></td>
                                        <td style="width: 60%;"><?php echo $student->email; ?></td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 45%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 40%;"><?php echo $this->lang->line('languages_spoken_at_home') . ': '; ?></td>
                                        <td style="width: 50%;">khmer</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 30%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 42%;"><?php echo $this->lang->line('home_mobile') . ': '; ?></td>
                                        <td style="width: 50%;"><?php echo $student->phone; ?></td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 30%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 55%;"><?php echo $this->lang->line('emergency_telephone') . ': '; ?></td>
                                        <td style="width: 40%;"><?php echo $student->second_phone; ?></td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 30%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 35%;"><?php echo $this->lang->line('contact_name') . ': '; ?></td>
                                        <td style="width: 50%;"><?php echo $student->email; ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 50%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 50%;"><?php echo $this->lang->line('mother_name_x_nationality'); ?></td>
                                        <td style="width: 50%;"><?php echo $this->lang->line('father_name_x_nationality'); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;">hhh</td>
                                        <td style="width: 50%;">lll</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 50%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 50%;">Mother’s Place of Work (Include Address)</td>
                                        <td style="width: 50%;">Father’s Place of Work (Include Address)</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;"><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-right: 20px; margin-bottom: 5px;"/>'; ?></td>
                                        <td style="width: 50%;"><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-right: 20px; margin-bottom: 5px;"/>'; ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 50%;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 50%;">Position/Title (Include Phone#)</td>
                                        <td style="width: 50%;">Position/Title (Include Phone#)</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;"><?php echo $student->custom_field_5 . ' (' . ($student->custom_field_5 ? $student->custom_field_5 : '....................................') . ')'; ?></td>
                                        <td style="width: 50%;"><?php echo $student->custom_field_5 . ' (' . ($student->custom_field_5 ? $student->custom_field_5 : '....................................') . ')'; ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>Do you have a Family Doctor/Clinic you would prefer to use? If yes, please list Doctor’s/Clinic Name with address and telephone number.</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;" /><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;" />'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>How did you find out about Golden Gate American School?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;" /><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;" />'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>Why do you want your child(ren) to attend Golden Gate American School?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-bottom: 5px;" />'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback"> 
                    <table style="width: 100%;">
                        <tr><td>Previous School(s) attended:</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td style="width: 30%; line-height: 200%;">Sibling information: </td></tr>
                        <tr>
                            <table style="width: 100%; border-collapse: collapse; text-align: center; line-height: 200%;">
                                <thead>
                                    <tr>
                                        <th style="border: 1px solid black; text-align: center;">Nº</th>
                                        <th style="border: 1px solid black; text-align: center;">Name of Sibling(s)</th>
                                        <th style="border: 1px solid black; text-align: center;">Gender</th>
                                        <th style="border: 1px solid black; text-align: center;">Age</th>
                                        <th style="border: 1px solid black; text-align: center;">Current School</th>
                                        <th style="border: 1px solid black; text-align: center;">Grade</th>
                                    </tr>
                                </thead>
                                <!-- <?php if(!empty($siblings)) { ?>
                                    <tbody>
                                    <?php foreach($siblings as $key => $sibling) { ?>
                                        <tr>
                                            <td style="border: 1px solid black;"><?= $key+1 ?></td>
                                            <td style="border: 1px solid black;"><?php echo $sibling->lastname . ' ' . $sibling->firstname; ?></td>
                                            <td style="border: 1px solid black;"><?php echo ucwords($sibling->gender); ?></td>
                                            <td style="border: 1px solid black;"><?php echo $sibling->age; ?></td>
                                            <td style="border: 1px solid black;"><?php echo $sibling->branch; ?></td>
                                            <td style="border: 1px solid black;"><?php echo $sibling->class; ?></td>
                                        </tr>
                                    <?php } ?>                                                
                                    </tbody>
                                <?php } else { ?> -->
                                    <tbody>
                                        <tr><td style="border: 1px solid black;">1</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td></tr>
                                        <tr><td style="border: 1px solid black;">2</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td></tr>
                                        <tr><td style="border: 1px solid black;">3</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td></tr>
                                        <tr><td style="border: 1px solid black;">4</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td><td style="border: 1px solid black;">&nbsp;</td></tr>
                                    </tbody>
                                <!-- <?php } ?> -->
                            </table>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>Describe the relationship between you and your child.</td></tr>
                        <tr><td><div style="width: 5%; display: inline-block;">Father: </div><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                        <tr><td><div style="width: 5%; display: inline-block;">Mother: </div><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>What are your major expectations regarding your child attending GGAS?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>What are your major concerns regarding your child attending GGAS?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td>How does your child respond to your discipline? Give an example of what work best.</td></tr>
                        <tr><td><div style="width: 5%; display: inline-block;">Father: </div><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                        <tr><td><div style="width: 5%; display: inline-block;">Mother: </div><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td style="width: 30%;">What special gifts or abilities have you been seeking to develop in your child?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td style="width: 30%;">Are there extracurricular activities in which you would like your child to participate?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td style="width: 30%;">Are there activities in which you would NOT like your child to participate?</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td style="width: 30%;">In what ways can your child be an asset to the overall program of GGAS.</td></tr>
                        <tr><td><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td colspan="2" style="width: 100%; line-height: 30px;">Rate your child from 1 to 5 in the following areas (1 is low, 5 is high)</td></tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Self-discipline in academics</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Self-discipline in leisure time</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Respect for authority</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Organizational skills</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Decision making</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Leadership</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Academic promise</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Ease in relationships</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Respect accorded by peers</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Concern for others</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Patience</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">Flexibility</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-left: 20%; margin-bottom: 0;">Self-image</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td> 
                            <td style="width: 50%;">
                                <div style="width: 45%; display: inline-block; margin-bottom: 0;">World awareness</div>
                                <input style="width: 30px; text-align: center;" type="text" value="<?php echo $student->custom_field_5 ? $student->custom_field_5 : ''; ?>" >
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr><td colspan="5" style="width: 100%; line-height: 30px;">Please rate your child’s English abilities</td></tr>
                        <tr>
                            <td style="width: 18%;">Spoken:</td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 1 ? 'checked' : ''; ?>><span class="checkmark"></span>Fluent</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 2 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs some help</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 3 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs ESL instruction</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 0 ? 'checked' : ''; ?>><span class="checkmark"></span>Not sure</label></td>
                        </tr>
                        <tr>
                            <td style="width: 18%;">Written:</td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 1 ? 'checked' : ''; ?>><span class="checkmark"></span>Fluent</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 2 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs some help</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 3 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs ESL instruction</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 0 ? 'checked' : ''; ?>><span class="checkmark"></span>Not sure</label></td>
                        </tr>                                    
                        <tr>
                            <td style="width: 18%;">Comprehension:</td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 1 ? 'checked' : ''; ?>><span class="checkmark"></span>Fluent</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 2 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs some help</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 3 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs ESL instruction</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 0 ? 'checked' : ''; ?>><span class="checkmark"></span>Not sure</label></td>
                        </tr>                                    
                        <tr>
                            <td style="width: 18%;">Reading Ability:</td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 1 ? 'checked' : ''; ?>><span class="checkmark"></span>Above Average</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 2 ? 'checked' : ''; ?>><span class="checkmark"></span>Average</label></td>
                            <td style="width: ;"><label><input style="margin-right: 5px;" type="checkbox" <?php echo $student->custom_field_5 == 0 ? 'checked' : ''; ?>><span class="checkmark"></span>Needs some help</label></td>
                        </tr>
                        <tr><td colspan="5" style="width: 100%;">Comment on English abilities:</td></tr>
                        <tr><td colspan="5" style="width: 100%;"><?php echo $student->custom_field_5 ? $student->custom_field_5 : '<hr style="border-bottom: 1px dashed black;"/><hr style="border-bottom: 1px dashed black; margin-bottom: 5px;"/>'; ?></td></tr>
                    </table>
                </li>
                <li class="list-group-item listnoback">
                    <p>I/We the parents understand that absences will not be entitled to tuition discount. I/We agree to the annual tuition fee as set out in tuition fee schedule by the school and to make payments on due date set out by the school. <u>Over due</u> payment(s) are charged based on your due date payment policy. <b>I/We agree to pay the full annual tuition; or not be entitled a refund regardless of early leave or any other reason for early termination of the school year.</b></span></p>
                </li>
                <li class="list-group-item listnoback">
                    <p>I/We the parents understand the policies and standards laid out in the GGAS handbook for student and pledge our support to the school and of its administration. I/We give the authority to GGAS to use their discretion in the discipline of my/our child, as per the handbook guidelines. I/We further agree to give the school complete authority in determining the appropriate learning level of my/our child, regardless of age.</p>
                </li>
                <li class="list-group-item listnoback">
                    <p>I/We understand that my/our participation is needed in leading practical help support in a mutual effort to train the children. I/We acknowledge that the school reserves the right to suspend or dismiss any student/or all members of a family who has not made due payment on time or/and does not cooperate with the administration and the educational process of the school.</p>
                </li>
                <li class="list-group-item listnoback">
                    <p>I/We have read above and certify all information submitted is true to the best of my/our knowledge.</p>
                </li>
                <li class="list-group-item listnoback">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 50%; text-align: center;">Father’s Signature & Date<hr style="width: 40%; border-bottom: 1px dashed black; margin-top: 20%;"/></td>
                            <td style="width: 50%; text-align: center;">Mother’s Signature & Date<hr style="width: 40%; border-bottom: 1px dashed black; margin-top: 20%;"/></td>
                        </tr>
                    </table>
                </li>
            </div>
		</div>
	</div>
</div>


