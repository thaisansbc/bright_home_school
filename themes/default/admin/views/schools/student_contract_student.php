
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
    p,tr{
        line-height: 1.8;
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
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">កិច្ចសន្យាសិក្សា</span>​
                </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12">
                        <div style="text-indent: 5%;text-align: justify;">
                        <p>
                            ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ …………………………………….. ជាអក្សរឡាតាំង ………………..……….………….<br>
                            ភេទ…………. សញ្ជាតិ …………ទីកន្លែងកំណើតភូមិ ………………..…… ឃុំ/សង្កាត់…………….………………  ស្រុក/ខណ្ឌ ……………………………………….……. ខេត្ត/ក្រុង<br> ……………………………………………………...។<br>
                            ឪពុកឈ្មោះ ………………………………………… អាយុ……………មុខរបរ…………….....…ទូរស័ព្ទ………………<br>
                            ម្តាយឈ្មោះ ………………………………………… អាយុ……………មុខរបរ…………….....…ទូរស័ព្ទ………………<br>
                            ទីលំនៅបច្ចុប្បន្ន ភូមិ …………….. ឃុំ/សង្កាត់……………………….……ស្រុក/ខណ្ឌ ……………………………… ខេត្ត/ក្រុង<br> ………………………………………..ទូរស័ព្ទទំនាក់ទំនងសាមីខ្លួន……………………………………….។<br>
                            បច្ចុប្បន្នជានិស្សិតជំនាន់ទី ….ឆ្នាំទី …. ឆមាសទី …. ក្រុម … មហាវិទ្យាល័យ ……………..……………………. ជំនាញ………………………………………….បន្ទប់សិក្សា<br> …………………ម៉ោងសិក្សា ……………………………។

                        </p>
                        <p>ខ្ញុំបាទ/នាងខ្ញុំយល់ព្រមទទួលនូវកំហុសដែលខ្ញុំបាទ/នាងខ្ញុំបានអនុវត្តកន្លងមកដូចជាៈ <br>
                            ………………………………………………………………………………………………………………………………………………………………………………………………………………………<br> 
                            ………………………………………………………………………………………………………………………………………………………………………………………………………………………<br> 
                            ………………………………………………………………………………………………………………………………………………………………………………………………………………………
                        </p>
                    </div>
                </div>
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
	                <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ខ្ញុំបាទ/នាងខ្ញុំ សូមសន្យាជាឪឡារិកថាៈ</div>
            </div>
        </div>
         <div class="row">
            <div class="col-xs-12​" style="text-align: justify; margin-left: 55px;">
                <table>
                    <tr>
                        <td  style="width: 5%; ">១ </td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 90%; text-align: left;">ចាប់ពីថ្ងៃនេះតទៅខ្ញុំបាទ/នាងខ្ញុំឈប់ប្រព្រឹត្តនូវកំហុសនេះទៀតឡើយ។
                    </tr>
                    <tr>
                        <td  style="width: 5%; ">២</td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 90%; text-align: left;"> គោរពបទបញ្ជាផ្ទៃក្នុងនិស្សិតរបស់សាកលវិទ្យាល័យបញ្ញាជាតិ ដែលបានកំណត់ជាដាច់ ខាត។</td>
                    </tr>
                    <tr>
                        <td  style="width: 5%; ">៣</td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 90%; text-align: left;">ខិតខំសិក្សារៀនសូត្រ គោរពម៉ោងសិក្សា និងធ្វើកិច្ចការស្រាវជ្រាវ ដែលសាកលវិទ្យាល័យដាក់ឲ្យនិងយកចំណេះដឹងទៅបម្រើប្រទេសជាតិ។
                        </td>
                    </tr>
                     <tr>
                        <td  style="width: 5%; ">៤</td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 90%; text-align: left;">បើមានការប្រព្រឹត្តខុសច្បាប់ ដោយប្រការណាមួយខ្ញុំបាទ/នាងខ្ញុំ សូមទទួលខុសត្រូវ ចំពោះមុខច្បាប់ជាធរមាន។</td>
                    </tr>
                </table> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 ">

                <p style="text-indent: 5%;text-align: justify;">សូមលោកសាកលវិទ្យាធិការ មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>   
                
        </div>
        <div class="row">
        	<div class="col-xs-12 text-right" >
        		
        			<p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
        			<div style="float: right;">
        				<p class="text-center fonts" style="padding-right: 50px">ហត្ថលេខាសាមីខ្លួន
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


