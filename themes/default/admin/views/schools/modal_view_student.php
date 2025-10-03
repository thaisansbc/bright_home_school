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
			<table class="main_table" style="width:100%">
				<tbody>
					<tr>
						<td>
							<table style="width:100%">	
								<tr>
									<td style="width:20%"></td>
									<td style="width:60%" class="text-center">
										<div style="font-size:16px; font-family: Khmer OS Muol Light !important">ប្រវត្តិរូបសង្ខេប</div>
									</td>
									<td style="width:20%" class="text-right">
										<?php if(!$student->photo){ ?>
											<img width="132.28px" height="170.08px" src="<?= base_url('assets/images/male.png') ?>">	                
										<?php }else{
											echo "<img width='132.28px' height='170.08px' src='".base_url('assets/uploads/'.$student->photo)."'/>";
										} ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ក. ព័ត៌មានផ្ទាល់ខ្លួនសិស្ស</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								សិស្សឈ្មោះ(Student’s Name)<span class="data"><?=$student->lastname.' '.$student->firstname ?></span>
								អក្សរឡាតាំង<span class="data"><?=$student->lastname_other.' '.$student->firstname_other ?></span>
								ភេទ(Sex)<span class="data"><?= ($student->gender == "male" ? "ប្រុស" : "ស្រី") ?></span>
								សញ្ជាតិ(Nationality)<span class="data"><?= ($student->nationality == "Cambodian" ? "ខ្មែរ" : $student->nationality) ?></span>
								អត្តលេខ(ID)<span class="data"><?=$student->number ?></span>
								ថ្ងៃខែឆ្នាំកំណើត(Date of Birth)<span class="data"><?= $this->bpas->convertKhmerDate($student->dob) ?></span>
								<?php
									$commune_name = "";
									$district_name = "";
									$city_name = "";
									if($student->city_id){
										$city = $this->site->getzoneByID($student->city_id);
										if(isset($city->zone_name) && $city->zone_name != "Other"){
											$city_name = (isset($city->zone_name) ? $city->zone_name : '');
										}
									}
									if($student->district_id){
										$district = $this->site->getzoneByID($student->district_id);
										$district_name = $district->zone_name;
									}
									if($student->commune_id){
										$commune = $this->site->getzoneByID($student->commune_id);
										$commune_name = $commune->zone_name;
									}
								?>
								ទីកន្លែងកំណើត(Place of Birth)<span class="data" style="margin-right:0px !important"><?= $student->address ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $commune_name ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $district_name ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $city_name ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ខ. ព័ត៌មានមាតាបិតា ឬអាណាព្យាបាល</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<?php $i = 1; if($father){ ?>
									<?= $this->bpas->numberToKhmer($i) ?>-ឪពុកឈ្មោះ(Father’s Name)<span class="data"><?= $father->full_name ?></span>ជនជាតិ(Ethnicity)<span class="data"><?= $father->ethnicity ?></span>សញ្ជាតិ(Nationality)<span class="data"><?= $father->nationality ?></span>
									កម្រិតវប្បធម៌(Education)<span class="data"><?= $father->highest_education ?></span>មុខរបរ(Occupation)<span class="data"><?= $father->occupation ?></span>លេខទូរស័ព្ទ(Phone Number)<span class="data"><?= $father->phone ?></span>  
									សារអេឡិចត្រូនិក(E-Mail)<span class="data"><?= $father->email ?></span>គណនីហ្វេសប៊ុក(Facebook)<span class="data"><?= $father->facebook ?></span>
									<br>
								<?php $i++; } if($mother){ ?>
									<?= $this->bpas->numberToKhmer($i) ?>-ម្តាយឈ្មោះ(Mather’s Name)<span class="data"><?= $mother->full_name ?></span>ជនជាតិ(Ethnicity)<span class="data"><?= $mother->ethnicity ?></span>សញ្ជាតិ(Nationality)<span class="data"><?= $mother->nationality ?></span>
									កម្រិតវប្បធម៌(Education)<span class="data"><?= $mother->highest_education ?></span>មុខរបរ(Occupation)<span class="data"><?= $mother->occupation ?></span>លេខទូរស័ព្ទ(Phone Number)<span class="data"><?= $mother->phone ?></span>  
									សារអេឡិចត្រូនិក(E-Mail)<span class="data"><?= $mother->email ?></span>គណនីហ្វេសប៊ុក(Facebook)<span class="data"><?= $mother->facebook ?></span>
									<br>
								<?php $i++; } if($guardian){ ?>
									<?= $this->bpas->numberToKhmer($i) ?>-អាណាព្យាបាលឈ្មោះ(Guardian’s Name)<span class="data"><?= $guardian->full_name ?></span>ជនជាតិ(Ethnicity)<span class="data"><?= $guardian->ethnicity ?></span>សញ្ជាតិ(Nationality)<span class="data"><?= $guardian->nationality ?></span>
									កម្រិតវប្បធម៌(Education)<span class="data"><?= $guardian->highest_education ?></span>មុខរបរ(Occupation)<span class="data"><?= $guardian->occupation ?></span>លេខទូរស័ព្ទ(Phone Number)<span class="data"><?= $guardian->phone ?></span>  
									សារអេឡិចត្រូនិក(E-Mail)<span class="data"><?= $guardian->email ?></span>គណនីហ្វេសប៊ុក(Facebook)<span class="data"><?= $guardian->facebook ?></span>
									<br>
								<?php $i++; } ?>
								
								<?php
									$city = false;
									$district = false;
									$commune = false;
									$address_name = "";
									if($father && $father->city_id){
										$address_name = $father->address;
										$city = $this->site->getAreaByID($father->city_id);
										$district = $this->site->getAreaByID($father->district_id);
										$commune = $this->site->getAreaByID($father->commune_id);
									}else if($mother && $mother->city_id){
										$address_name = $mother->address;
										$city = $this->site->getAreaByID($mother->city_id);
										$district = $this->site->getAreaByID($mother->district_id);
										$commune = $this->site->getAreaByID($mother->commune_id);
									}else if($guardian && $guardian->city_id){
										$address_name = $guardian->address;
										$city = $this->site->getAreaByID($guardian->city_id);
										$district = $this->site->getAreaByID($guardian->district_id);
										$commune = $this->site->getAreaByID($guardian->commune_id);
									}
									
									if($city && $city->name != "Other"){
										$city_name = $city->name;
									}
									$district_name = $district ? $district->name : '';
									$commune_name = $commune ? $commune->name : '';
								?>
								
								<?= $this->bpas->numberToKhmer($i) ?>-ទីលំនៅបច្ចុប្បន្ន(Current Address)<span class="data" style="margin-right:0px !important"><?= $address_name ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $commune_name ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $district_name ?></span>
								<span class="data" style="margin-left:0px !important; margin-right:0px !important"><?= $city_name ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">គ. ព័ត៌មានបងប្អូនបង្កើតដែលកំពុងសិក្សានៅសាលាអន្តរជាតិអាប៊ែនឌែនឡៃ</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<?php
									if($siblings && !empty($study_info)){
										foreach($siblings as $sibling){
											$sibling_study_info = $this->schools_model->getLastStudyInfo($sibling->id, $study_info->academic_year);
											if($sibling_study_info){
												echo "កូនទី".$this->bpas->numberToKhmer($sibling->child_no).". ឈ្មោះ <span class='data'>".$sibling->lastname." ".$sibling->firstname."</span>  
												ថ្នាក់ទី<span class='data'> ".$sibling_study_info->class_name."</span>
												សិក្សានៅអគារ<span class='data'> ".$sibling_study_info->biller_company."</span><br>";
											}
											
										}
									}
								?>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ឃ. ព័ត៌មានទំនាក់ទំនងនៅពេលមានអាសន្ន(បុគ្គលផ្សេងក្រៅពីមាតាបិតាសិស្ស)</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								ក្នុងករណីមានអាសន្ន សាលានឹងទំនាក់ទំនងទៅកាន់ឪពុកម្តាយ ឬអាណាព្យាបាលសិស្សមុនគេ។ សូមមេត្តាបំពេញ ឈ្មោះបុគ្គលដែលមានសិទ្ធិសម្រេចជំនួសឪពុកម្តាយ ឬអាណាព្យាបាលសិស្សបាន ក្នុងករណីឪពុកម្តាយ ឬអាណាព្យាបាលសិស្សមិនអាចទំនាក់ទំនងបាន។ 
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<?php
									$a = 0;
									if($emergencies){
										foreach($emergencies as $emergency){
											$a++;
											if($emergency->relationship == 'Grandfather'){
												$emergency->relationship = 'លោកតា';
											}else if($emergency->relationship == 'Grandmother'){
												$emergency->relationship = 'លោកយាយ';
											}else if($emergency->relationship == 'Uncle'){
												$emergency->relationship = 'លោកពូ';
											}else if($emergency->relationship == 'Aunty'){
												$emergency->relationship = 'អ្នកមី';
											}
											echo $this->bpas->numberToKhmer($a).". ឈ្មោះ <span class='data'>".$emergency->full_name."</span>  
												ត្រូវជា <span class='data'> ".$emergency->relationship."</span>
												លេខទូរស័ព្ទ<span class='data'> ".$emergency->phone."</span><br>";
										}
									}
								?>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title" style="float:left !important">បញ្ជាក់ៈ<span style="font-family:Khmer OS Siemreap !important; font-size:11px !important;"> បុគ្គលរាយនាមខាងលើនេះ មានសិទ្ធិសម្រេចដូចឪពុកម្តាយ ឬអាណាព្យាបាលរបស់សិស្សដែរ។</span></div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ង. លេខទូរស័ព្ទសម្រាប់ចុះក្នុងប្រព័ន្ធ “អ៊ែប” សាលា</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<?php
									$b = 0;
									if($app_contacts){
										foreach($app_contacts as $app_contact){
											$b++;
											if($app_contact->relationship=="Mother"){
												$app_contact->relationship = "ម្ដាយ";
											}else if($app_contact->relationship=="Father"){
												$app_contact->relationship = "ឪពុក";
											}else if($app_contact->relationship=="Guardian"){
												$app_contact->relationship = "អាណាព្យាបាល";
											}
											echo $this->bpas->numberToKhmer($b).". ឈ្មោះ <span class='data'>".$app_contact->full_name."</span>  
												ត្រូវជា <span class='data'> ".($app_contact->relationship ? $app_contact->relationship : $dot)."</span>
												លេខទូរស័ព្ទ<span class='data'> ".($app_contact->phone ? $app_contact->phone : $dot)."</span><br>";
										}
									}
								?>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ច. ព័ត៌មានគណនីធនាគាររបស់មាតាបិតា ឬអាណាព្យាបាលសិស្ស</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<?php
									$bank_belong_to = "";
									$bank_name = "";
									$account_name = "";
									$account_number = "";
									if(isset($banks[0])){
										if($banks[0]->belong_to=="Father"){
											$bank_belong_to = "ឪពុក";
										}else if($banks[0]->belong_to=="Mother"){
											$bank_belong_to = "ម្ដាយ";
										}else if($banks[0]->belong_to=="Father & Mother"){
											$bank_belong_to = "រួមគ្នាមាតាបិតា";
										}else if($banks[0]->belong_to=="Guardian"){
											$bank_belong_to = "អាណាព្យាបាល";
										}else if($banks[0]->belong_to=="Student"){
											$bank_belong_to = "សិស្ស";
										}else if($banks[0]->belong_to=="Other"){
											$bank_belong_to = "ផ្សេងៗ";
										}
										$bank_name = $banks[0]->bank_name;
										$account_name = $banks[0]->account_name;
										$account_number = $banks[0]->account_number;
									}
								?>
								ធនាគាររបស់<span class='data'><?= $bank_belong_to ?></span><br>
								ឈ្មោះធនាគារ<span class='data'><?= $bank_name ?></span><br>
								ឈ្មោះគណនី<span class='data'><?= $account_name ?></span><br>
								លេខគណនី<span class='data'><?= $account_number ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="title">ឆ. ប្រវត្តិនៃការសិក្សា </div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="main_div">
								<table style="width:100%">
									<tr>
										<td style="width:33%">ឆ្នាំសិក្សា</td>
										<td style="width:34%">កម្រិតថ្នាក់</td>
										<td style="width:33%">ឈ្មោះសាលា</td>
									</tr>
									<?php
										$study_info_td = "";
										if($study_infos){
											foreach($study_infos as $study_info){
												$study_info_td .="<tr>
																	<td><span class='data' style='margin : 0 !important'>".$study_info->academic_year." ~ ".($study_info->academic_year + 1)."</span></td>
																	<td><span class='data' style='margin : 0 !important'>".$study_info->class."</span></td>
																	<td><span class='data' style='margin : 0 !important'>".$study_info->description."</span></td>
																</tr>";
											}
										}
										echo $study_info_td;
									?>
								</table>
							</div>
						</td>
					</tr>
				</tbody>
			</table>
			<div id="buttons" style="padding-top:10px;" class="no-print">
				<hr>
				<div class="btn-group btn-group-justified">
					<div class="btn-group">
						<a data-dismiss="modal" aria-hidden="true" class="tip btn btn-danger" title="<?= lang('close') ?>">
							<i class="fa fa-close"></i>
							<span class="hidden-sm hidden-xs"><?= lang('close') ?></span>
						</a>
					</div>
					<div class="btn-group">
						<a onclick="window.print()"  aria-hidden="true" class="tip btn btn-success" title="<?= lang('print') ?>">
							<i class="fa fa-print"></i>
							<span class="hidden-sm hidden-xs"><?= lang('print') ?></span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


