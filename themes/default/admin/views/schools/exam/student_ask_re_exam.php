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
    .p{
        font-size: 7px;
        

    }
    p{
      line-height: 1.3;  
    }
    .fonts{
        font-family: KhmerOS_muollight !important;
        font-size:9px;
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
            <div class="row" style=" line-height: 0.8;">
                <div class="col-md-6" style="float: left;">
                    <div class="arg-logo-img"><img class="" height="30" width="30" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts">សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                            <div><span class="txt-bold fonts">ការិយាល័យសិក្សា និងស្រាវជ្រាវ</span></div>
                           <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="col agr-space-txt ">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold fonts">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                
            </div>
            
            <div class="row text-center agr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold fonts" >ពាក្យសុំសិទ្ធិចូលប្រឡងសង</span>​
                </div>
            </div>
            <div class="row text-left p" style="margin-left: 15px;">
                <div class="col-xs-12">
                        <div style="text-indent: 5%;text-align: justify;">
                        <p>
                            ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ .....................................................ជាអក្សឡាតាំង.............................................. ភេទ ..... អត្តលេខ ...................... មហាវិទ្យាល័យ ..................................... ជំនាញ..................................... ជំនាន់ទី ..........  ឆ្នាំទី ..... ឆមាសទី ....... កម្រិត.......................វេនសិក្សា............. ឆ្នាំសិក្សា ២០.....-២០....... 
                        </p>
                    </div>
                </div>
            </div>
            <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold fonts" >សូមគោរពជូន</div>
                    <div> <span class="txt-bold fonts">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ 
                            បញ្ញាជាតិ</span>
                    </div>                 
                </div>
        </div>
        
        <div class="row">
            <div class="col-xs-12​ p" style="margin-left: 40px">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 3%; ">តាមរយៈ </td>  
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td  style="width: 20%; text-align: left;">ប្រធានការិយាល័យសិក្សា/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">កម្មវត្ថុ</td>
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td  style="width: 60%; text-align: left;"> សំណើសុំសិទ្ធិប្រឡងសងលើមុខវិជ្ជាដែលខ្ញុំបាទ/នាងបានប្រឡងធ្លាក់ដូចខាងក្រោមៈ</td>
                    </tr>
                </table> 
            </div>
        </div>   
        <div class="row p" style="margin-left: 50px;">
            <div class="col-xs-6">
                <p>1    ……………………………………………………………………………………………</p>
                <p>2    ……………………………………………………………………………………………</p>
                <p>3    ……………………………………………………………………………………………</p>
                <p>4    ……………………………………………………………………………………………</p>
            </div>
            <div class="col-xs-6" style="float: left;"> 
                <p>5    ……………………………………………………………………………………………</p>
                <p>6    ……………………………………………………………………………………………</p>
                <p>7    ……………………………………………………………………………………………</p>
                <p>8    ……………………………………………………………………………………………</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 p">
                 <p style="text-indent: 5%;text-align: justify;">កាលបរិច្ឆេទប្រឡងសងថ្ងៃទី .........ខែ..............ឆ្នាំ ២០..... វេលាម៉ោង .......................។</p>
                 <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានប្រឡងសងសម្រាប់មុខវិជ្ជាខាងលើ ដោយក្តី អនុគ្រោះបំផុត។</p>
                <p style="text-indent: 5%;text-align: justify;"> សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ ទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                    
                   
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <p class="p">រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 30px">ហត្ថលេខាសាមីខ្លួន
                            
                        </p>
                </div>
            </div>
             <div class="col-xs-12 text-center" style="float: left;"> 
                    <p class="p"> បានឃើញ និងបញ្ជូនមក<br>
                        ឯ.ឧ.បណ្ឌិតសាកលវិទ្យាធិការមេត្តាពិនិត្យ និងសម្រេច។</p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់  </p>
                    </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12​ text-left" style="margin-left: 40px; margin-top: 35px;">
                <p>-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</p>
            </div>
        </div>
        <div class="row" style=" line-height: 0.8;">
                <div class="col-md-6" style="float: left;">
                    <div class="arg-logo-img"><img class="" height="30" width="30" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts">សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                            <div><span class="txt-bold fonts">ការិយាល័យសិក្សា និងស្រាវជ្រាវ</span></div>
                           <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="col agr-space-txt ">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold fonts">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                
            </div>
            
            <div class="row text-center agr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold fonts">ពាក្យសុំសិទ្ធិចូលប្រឡងសង</span>​
                </div>
            </div>
            <div class="row text-left p" style="margin-left: 15px;">
                <div class="col-xs-12">
                        <div style="text-indent: 5%;text-align: justify;">
                        <p>
                            ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ .....................................................ជាអក្សឡាតាំង.............................................. ភេទ ..... អត្តលេខ ...................... មហាវិទ្យាល័យ ..................................... ជំនាញ..................................... ជំនាន់ទី ..........  ឆ្នាំទី ..... ឆមាសទី ....... កម្រិត.......................វេនសិក្សា............. ឆ្នាំសិក្សា ២០.....-២០....... 
                        </p>
                    </div>
                </div>
            </div>
            <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold fonts" >សូមគោរពជូន</div>
                    <div> <span class="txt-bold fonts">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ 
                            បញ្ញាជាតិ</span>
                    </div>                 
                </div>
        </div>
        
        <div class="row">
            <div class="col-xs-12​ p" style="margin-left: 40px">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 3%; ">តាមរយៈ </td>  
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td  style="width: 20%; text-align: left;">ប្រធានការិយាល័យសិក្សា/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">កម្មវត្ថុ</td>
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td  style="width: 60%; text-align: left;"> សំណើសុំសិទ្ធិប្រឡងសងលើមុខវិជ្ជាដែលខ្ញុំបាទ/នាងបានប្រឡងធ្លាក់ដូចខាងក្រោមៈ</td>
                    </tr>
                </table> 
            </div>
        </div>   
        <div class="row p" style="margin-left: 50px;">
            <div class="col-xs-6">
                <p>1    ……………………………………………………………………………………………</p>
                <p>2    ……………………………………………………………………………………………</p>
                <p>3    ……………………………………………………………………………………………</p>
                <p>4    ……………………………………………………………………………………………</p>
            </div>
            <div class="col-xs-6" style="float: left;"> 
                <p>5    ……………………………………………………………………………………………</p>
                <p>6    ……………………………………………………………………………………………</p>
                <p>7    ……………………………………………………………………………………………</p>
                <p>8    ……………………………………………………………………………………………</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 p">
                 <p style="text-indent: 5%;text-align: justify;">កាលបរិច្ឆេទប្រឡងសងថ្ងៃទី .........ខែ..............ឆ្នាំ ២០..... វេលាម៉ោង .......................។</p>
                 <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានប្រឡងសងសម្រាប់មុខវិជ្ជាខាងលើ ដោយក្តី អនុគ្រោះបំផុត។</p>
                <p style="text-indent: 5%;text-align: justify;"> សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ ទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                    
                   
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <p class="p">រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 30px">ហត្ថលេខាសាមីខ្លួន
                            
                        </p>
                </div>
            </div>
             <div class="col-xs-12 text-center" style="float: left;"> 
                    <p class="p"> បានឃើញ និងបញ្ជូនមក<br>
                        ឯ.ឧ.បណ្ឌិតសាកលវិទ្យាធិការមេត្តាពិនិត្យ និងសម្រេច។</p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់  </p>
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


