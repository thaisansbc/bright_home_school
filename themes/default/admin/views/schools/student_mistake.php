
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
    .pagebreak { page-break-before: always; }
    .font-text{
        font-size: 12px;
    }
    p{
        line-height: 1.5;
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
            
            <div class="row ">
                <div class="col-xs-12">
                 ​   <div class="col-xs-6 fonts">លេខ……………..………………..ស.ប.ជ</div>
                    <div class="col-xs-6">រាជធានីភ្នំពេញ ថ្ងៃទី ……. ខែ …………ឆ្នាំ ២០…</div>
                </div>
               
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតណែនាំ</span></div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ក្រុមប្រឹក្សាវិន័យ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 font-text"  >
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញអនុក្រឹត្យលេខ ១៧៦ អនក្រ.បក ចុះថ្ងៃទី ១៤ ខែ តុលា ឆ្នាំ ២០០៩ របស់រាជរដ្ឋាភិបាលកម្ពុជា ស្តីពីការទទួលស្គាល់ គ្រឹះស្ថានឧត្តមសិក្សាឯកជន សាកលវិទ្យាល័យ បញ្ញាជាតិ។</p>   
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញសេចក្តីសម្រេចលេខ…………… ចុះថ្ងៃទី .......ខែ ......ឆ្នាំ ២០..... របស់ក្រុមប្រឹក្សាភិបាល ស្តីពីការបង្កើត ក្រុមប្រឹក្សាវិន័យនៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</p>
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញកំណត់ហេតុអង្គប្រជុំវិសាមញ្ញរបស់ក្រុមប្រឹក្សាវិន័យ នៅថ្ងៃទី ……ខែ………. ឆ្នាំ ២០...... វេលាម៉ោង……..។</p>
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញបទបញ្ជាផ្ទៃក្នុងលេខ ០៦០/០៩ ចុះថ្ងៃទី ១១ ខែ វិច្ឆិកា ឆ្នាំ ២០០៩ របស់សាកលវិទ្យាល័យបញ្ញាជាតិ។ </p>
            </div>
        </div>
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមណែនាំ</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">
                    និស្សិតឈ្មោះ ………………………………………….……. ភេទ …………………….. អត្តលេខ ………….…………………………<br>
                    កើតថ្ងៃទី ………………………ខែ ………………………. ឆ្នាំ ២០…………………….ជានិស្សិតមហាវិទ្យាល័យ………………………..………ជំនាញ……………………<br>
                    ជំនាន់ ………………………….. ឆ្នាំទី …………………… ឆមាសទី ……………ទូរស័ព្ទទំនាក់ទំនង …………………………………………       
                    </p>                                
            </div>  
        </div>  
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ការណែនាំ</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">១.  ........................................................................................................................................................</p> 
                <p style="text-indent: 5%; text-align: justify;">២.  ........................................................................................................................................................</p>                                
                <p style="text-indent: 5%; text-align: justify;">៣.  ........................................................................................................................................................</p> 
                <p style="text-indent: 5%; text-align: justify;">៤.  ........................................................................................................................................................</p> 
            </div>  
        </div>  
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ការសន្យារបស់សាមីជន</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">
                ……………………………………………………………………………………………………………………………………………………………………………………………………<br>
                ………………………………………………………………………………………………………………………………………………………………………………………………………………<br>………………………………………………………………………………………………………………………………………………………………………………………………………………។</p> 
                <p style="text-indent: 20%; text-align: justify;">ហត្ថលេខា និងឈ្មោះសាមីជន</p>
                 
            </div>  
        </div>  
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <div style="float: right;">
                        <p class="text-center fonts" >ប្រធានក្រុមប្រឹក្សាវិន័យ</p>
                        <p style="padding-right: 50px" class="font-text">ហត្ថលេខា</p>
                </div>
            </div>
        </div>
        <div class="row text-left" style="margin-left: 15px; font-size: 12px;">
            <div class="col-xs-12 ">
                <p class="p" style="text-indent: 5%; text-align: justify;">ចម្លងជូនៈ</p> 
                <p >
                    -ក្រុមប្រឹក្សាភិបាល “ដើម្បីជ្រាប”<br>
                    -គ្រប់ផ្នែករបស់សាកលវិទ្យាល័យបញ្ញជាតិ “ដើម្បីជ្រាប”<br>
                    -សាមីជន “ដើម្បីអនុវត្ថុ”<br>
                    -ឯកសារ-កាលប្បវត្តិ<br> 
                </p>
                 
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
        <div class="pagebreak"></div>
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
            
            <div class="row ">
                <div class="col-xs-12">
                 ​   <div class="col-xs-6 fonts">លេខ……………..………………..ស.ប.ជ</div>
                    <div class="col-xs-6">រាជធានីភ្នំពេញ ថ្ងៃទី ……. ខែ …………ឆ្នាំ ២០…</div>
                </div>
               
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតណែនាំ</span></div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ក្រុមប្រឹក្សាវិន័យ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 font-text"  >
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញអនុក្រឹត្យលេខ ១៧៦ អនក្រ.បក ចុះថ្ងៃទី ១៤ ខែ តុលា ឆ្នាំ ២០០៩ របស់រាជរដ្ឋាភិបាលកម្ពុជា ស្តីពីការទទួលស្គាល់ គ្រឹះស្ថានឧត្តមសិក្សាឯកជន សាកលវិទ្យាល័យ បញ្ញាជាតិ។</p>   
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញសេចក្តីសម្រេចលេខ…………… ចុះថ្ងៃទី .......ខែ ......ឆ្នាំ ២០..... របស់ក្រុមប្រឹក្សាភិបាល ស្តីពីការបង្កើត ក្រុមប្រឹក្សាវិន័យនៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</p>
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញកំណត់ហេតុអង្គប្រជុំវិសាមញ្ញរបស់ក្រុមប្រឹក្សាវិន័យ នៅថ្ងៃទី ……ខែ………. ឆ្នាំ ២០...... វេលាម៉ោង……..។</p>
                <p style="text-indent: 5%;text-align: justify;">-   បានឃើញបទបញ្ជាផ្ទៃក្នុងលេខ ០៦០/០៩ ចុះថ្ងៃទី ១១ ខែ វិច្ឆិកា ឆ្នាំ ២០០៩ របស់សាកលវិទ្យាល័យបញ្ញាជាតិ។ </p>
            </div>
        </div>
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមព្រមានជាលើកទី ………………..</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">
                    និស្សិតឈ្មោះ ………………………………………….……. ភេទ …………………….. អត្តលេខ ………….…………………………<br>
                    កើតថ្ងៃទី ………………………ខែ ………………………. ឆ្នាំ ២០…………………….ជានិស្សិតមហាវិទ្យាល័យ………………………..………ជំនាញ……………………<br>
                    ជំនាន់ ………………………….. ឆ្នាំទី …………………… ឆមាសទី ……………ទូរស័ព្ទទំនាក់ទំនង …………………………………………       
                    </p>                                
            </div>  
        </div>  
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ទោសកំហុស</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">១.  ........................................................................................................................................................</p> 
                <p style="text-indent: 5%; text-align: justify;">២.  ........................................................................................................................................................</p>                                
                <p style="text-indent: 5%; text-align: justify;">៣.  ........................................................................................................................................................</p> 
                <p style="text-indent: 5%; text-align: justify;">៤.  ........................................................................................................................................................</p> 
            </div>  
        </div>  
        <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ការសន្យារបស់សាមីជន</span>​
                </div>               
        </div>
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;">
                ……………………………………………………………………………………………………………………………………………………………………………………………………<br>
                ………………………………………………………………………………………………………………………………………………………………………………………………………………<br>………………………………………………………………………………………………………………………………………………………………………………………………………………។</p> 
                <p style="text-indent: 20%; text-align: justify;">ហត្ថលេខា និងឈ្មោះសាមីជន</p>
                 
            </div>  
        </div>  
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <div style="float: right;">
                        <p class="text-center fonts" >ប្រធានក្រុមប្រឹក្សាវិន័យ</p>
                        <p style="padding-right: 50px" class="font-text">ហត្ថលេខា</p>
                </div>
            </div>
        </div>
        <div class="row text-left" style="margin-left: 15px; font-size: 12px;">
            <div class="col-xs-12 ">
                <p class="p" style="text-indent: 5%; text-align: justify;">ចម្លងជូនៈ</p> 
                <p >
                    -ក្រុមប្រឹក្សាភិបាល “ដើម្បីជ្រាប”<br>
                    -គ្រប់ផ្នែករបស់សាកលវិទ្យាល័យបញ្ញជាតិ “ដើម្បីជ្រាប”<br>
                    -សាមីជន “ដើម្បីអនុវត្ថុ”<br>
                    -ឯកសារ-កាលប្បវត្តិ<br> 
                </p>
                 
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
</div>
