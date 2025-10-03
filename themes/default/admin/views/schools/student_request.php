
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
   .table, .table tr th,.table tr, .table tr td {
        border: 1px solid black;
        border-collapse: collapse;
    }   
    .table tr td, .table tr th{
        line-height: 5px !important;
    }
     tr th{
        text-align: center;
    }
    p,tr{
        line-height: 1.5;
    }
    .fonts{
        font-family: KhmerOS_muollight !important;
        font-size:11px;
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
        <div class="text-center" >
            <div class="row" style="line-height: 1.5;">
                <div class="col-md-6" style="float: left;line-height: 1.5;">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts">សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                            <div><span class="fonts" style="font-size: 10px;">លេខៈ............................................... សបជ</span></div>
                           <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="col agr-space-txt " >
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts" style="font-size: 14px;">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold fonts">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                
            </div>
            
            <div class="rowagr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតស្នើសុំ</span>​
                </div>
               
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                              ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ………………………................……….....……ប័ណ្ណសម្គាល់បុគ្គលិក……………………………..ភេទ....................តួនាទីជា........................................................................…………………………………………….។    
                            </p>                  	
            </div>                
                <div class="col-xs-1"></div>
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
	                <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</div>
	                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
                    <div><span class="" style="font-family: KhmerOS_muollight !important; font-size: 12px;float: right; margin-right: 20px;"><em>ជាទីគោរពដ៏ខ្ពង់ខ្ពស់។</em></div>
            </div>
        </div>
         <div class="row">
            <div class="col-xs-12​">
                <table class="table_">
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; ">តាមរយៈ </td>   
                        <td style="width: 2%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">- លោកប្រធានការិយាល័យរដ្ឋបាល និងបណ្ណាល័យ</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; "></td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">- លោកប្រធានការិយាល័យគណនេយ្យ និងបុគ្គលិក។</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 60%; text-align: left;"> សំណើសុំសម្ភារៈដូចមានរាយនាមក្នុងតារាងខាងក្រោមៈ </td>
                    </tr>
                </table> 
            </div>
        <div class="row">
            <div class="col-xs-12 ">
                <table style="width:100%" class="table" >
                      <tr>
                        <th style="width: 50px;border: 1px solid #000000;">ល.រ</th>
                        <th style="border: 1px solid #000000">បញ្ជីសម្ភារៈ</th> 
                        <th style="border: 1px solid #000000">ចំនួន</th>
                        <th style="border: 1px solid #000000">មូលហេតុ</th>
                      </tr>
                      <tr>
                        <td>១</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>២</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៣</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៤</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                       <tr>
                        <td>៥</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៦</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៧</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៨</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td>៩</td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                 <p style="text-indent: 5%;text-align: justify;">សេចក្តីដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ មេត្តាពិនិត្យ និងសម្រេចដោយអនុគ្រោះបំផុត។</p>   
                 <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ ទទួលនូវការគោរពរាប់អានដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
        </div>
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
            <div class="col-xs-6 text-center" >
                
                    <p >    បានឃើញ និងបញ្ជូនមក <br>     
                    ប្រធានការិ.គណនេយ្យនិងបុគ្គលិក ដើម្បីពិនិត្យ។<br>
                        រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………

                    </p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.រដ្ឋបាល និងបណ្ណាល័យ  
                        </p>
                </div>
            </div>

            <div class="col-xs-12 text-center" > 
                <div class="col-xs-4 text-center" ></div>
                 <div class="col-xs-8 text-center" >
                    <p>     បានឃើញ និងបញ្ជួនមក <br>
                     ឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ ដើម្បីពិនិត្យ និងសម្រេច។<br>
                         រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………
                    </p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.គណនេយ្យ និងបុគ្គលិក</p></div>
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


