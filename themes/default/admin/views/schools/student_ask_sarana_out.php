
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
        .print_only{
            display:table !important;
        }
    }
    p{
        line-height: 1.6;
    }

    .fonts{
        font-family: KhmerOS_muollight !important;
        font-size:12px;
    }
        @font-face {
            font-family: 'KhmerOS_muollight';
            src: url('<?= $assets ?>fonts/KhmerOS_muollight.ttf') format('truetype');
        }
    
</style>
<div class="modal-dialog modal-lg main_content">
    <div class="modal-content">
        <div class="modal-body main_div">
    <div class="box-content">
        <div class="text-center">
            <div class="row">
                <div class="col-md-6 " style="float: left; ">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="fonts">
                            <span class="txt-bold fonts" style="margin-bottom: 20px;" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                            <div><span class="txt-bold fonts">ការិយាល័យសិក្សា និងស្រាវជ្រាវ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="col agr-space-txt text-center">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts" style="font-size: 14px;">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold fonts " style="font-size: 12px;">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div> 
            </div>
            
            <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ពាក្យចុះកម្មសិក្សា</span>​
                </div>
               
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                                ខ្ញុំបាទ/នាងខ្ញុំជានិស្សិតថ្នាក់បរិញ្ញាបត្រ មហាវិទ្យាល័យ …………………………………… ជំនាញ ………………….… ជំនាន់ទី ……..
                                <br> ឆ្នាំទី ……. ឆមាសទី …… ដូចមានរាយនាមខាងក្រោមៈ          
                            </p>   
                	<table>
                		<tr>
                			<td style="width: 3%;">ឈ្មោះខ្មែរ</td>
                			<td style="width: 3%;">(អក្សរឡាតាំង)</td>
                			<td style="width: 3%;">ភេទ</td>
                			<td style="width: 3%;">អត្តលេខ</td>
                			<td style="width: 3%;">ទូស័ព្ទ</td>
                		</tr>
                		<tr>
                			<td>១. …………………………………</td>
                			<td>…………………………………</td>
                			<td>………………</td>
                			<td>…………………………………</td>
                			<td>…………………………………</td>
                		</tr>
                		<tr>
                			<td>២. …………………………………</td>
                			<td>…………………………………</td>
                			<td>………………</td>
                			<td>…………………………………</td>
                			<td>…………………………………</td>
                		</tr>
                		<tr>
                			<td>៣. …………………………………</td>
                			<td>…………………………………</td>
                			<td>………………</td>
                			<td>…………………………………</td>
                			<td>…………………………………</td>
                		</tr>
                		<tr>
                			<td>៤.​ …………………………………</td>
                			<td>…………………………………</td>
                			<td>………………</td>
                			<td>…………………………………</td>
                			<td>…………………………………</td>
                		</tr>
                	</table>
            </div>
                    
                
                <div class="col-xs-1"></div>
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
	                <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</div>
	                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div>  
                
            </div>
        </div>
        <div class="row">
        	<div class="col-xs-12​ " style="margin-bottom: 10px;">
        		<table>
	                <tr>
	                    <td class="txt-bold fonts" style="width: 1%; padding-left: 5px;">តាមរយៈ </td>  
	                    <td style="width: 20%; text-align: left;">លោកប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ</td>
	                </tr>
	                <tr>
	                    <td class="txt-bold fonts" style="width: 1%; padding-left: 5px;">កម្មវត្ថុៈ </td>
	                    <td style="width: 5%; text-align: left;">
	                    </td>
	                </tr>
            	</table> 
        	</div>
        </div>
        <div class="row">
        	<div class="col-xs-12">
        		<p style="text-indent: 5%;text-align: justify;">លិខិតចុះកម្មសិក្សានៅអង្គភាព…………………………………………………………………………………………….……
                …………………………………….………………………………………………….……</p>
	            <p style="text-indent: 5%;text-align: justify;">លិខិតនេះគោរពជូនលោក/ឯកឧត្តម<br>
                 ………………………………………………………..…………………………………………….…………………………………...……</p>
	            <p style="text-indent: 5%;text-align: justify;">មានតួនាទីជា<br>
                 ……………………………………………………………….…………………………………..………………………………….…………………………………...… </p>
	            <p style="text-indent: 5%;text-align: justify;">
                    លើប្រធានបទ………………….…………………………………..………………………………….………………………………….…………………
                    </p>
	            <p style="text-indent: 5%;text-align: justify;">យើងខ្ញុំសុំចុះពីថ្ងៃទី  ……    ខែ ……………ឆ្នាំ ……..រហូតដល់ ថ្ងៃទី………… ខែ ……………. ឆ្នាំ ……….</p>
        	    <p style="text-indent: 5%;text-align: justify;">សេចក្តីដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ មេត្តាពិនិត្យ និងអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំដោយអនុគ្រោះបំផុត។</p>
                <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ ទទួលនូវការគោរពរាប់អានដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។ </p>
            </div>
        </div>
        <div class="row">
        	<div class="col-xs-12 text-right" >
        		
        			<p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
        			<div style="float: right;">
        				<p class="text-center fonts" style="padding-right: 50px">ហត្ថលេខាសាមីខ្លួន
						</p>
				</div>
        	</div>
        	<div class="col-xs-10 text-center" >
        		
        			<p > បានឃើញ និងបញ្ជូនមក<br>
                        ឯ.ឧ.បណ្ឌិត សាកលវិទ្យាធិការមេត្តាពិនិត្យ និងសម្រេច។
                    </p>
        			<div class="text-center fonts">
        				<p >ប្រធានការិ.សិក្សា  
						</p>
				</div>
        	</div>
        </div>
        <div class="row">
            <div class="col-xs-12​ agr-font-size">
                <div class="col-xs-12">
                    <div class="arg-left-marg">

                    </div>
                </div>
            </div>
        </div>       

    </div>
    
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


