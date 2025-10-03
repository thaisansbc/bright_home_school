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
        font-size: 10px;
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
                <div class="col-md-6" style="float: left;">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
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
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ពាក្យសុំសិទ្ធិចូលប្រឡង</span>​
                </div>
            </div>
            <div class="row text-left p" style="margin-left: 15px;">
                <div class="col-xs-12">
                        <div style="text-indent: 5%;text-align: justify;">
                        <p>
                            ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ ........................................................ ភេទ ........ អត្តលេខ ...................................... មហាវិទ្យាល័យ .......................................................ជំនាញ.............................................<br>  ឆ្នាំទី ..... ឆមាសទី ....... ឆ្នាំសិក្សា ២០.....-២០....... សម័យប្រឡង………………………….បន្ទប់ប្រឡង…………………លេខតុ……………………។
                        </p>
                    </div>
                </div>
            </div>
            <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ 
                            បញ្ញាជាតិ</span>
                    </div>                 
                </div>
        </div>
        
        <div class="row">
            <div class="col-xs-12​">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">តាមរយៈ </td>  
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td class="p" style="width: 20%; text-align: left;">ប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">កម្មវត្ថុ</td>
                        <td style="width: 1%; text-align: left;">:</td> 
                        <td class="p" style="width: 50%; text-align: left;"> សំណើសុំចូលប្រឡងថ្ងៃទី ..........ខែ.............ឆ្នាំ ២០.........លើមុខវិជ្ជា ……………………………………។</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 10%; ">មូលហេតុ</td>
                        <td></td> 
                        <td class="p" style="width: 15%; text-align: left;">………………………………………………………………………………………………………………………………………………………………………………………………
                            ………………………………………………………………………………………………………………………………..។
                        </td>
                    </tr>
                </table> 
            </div>
        </div>   
        <div class="row">
            <div class="col-xs-12 p">
                 <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ       សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានចូលរួមការប្រឡងដោយក្តីអនុគ្រោះ។</p>
                 <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ ទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                    
                   
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <p class="p">រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 30px">ហត្ថលេខា និងឈ្មោះ
                         
                        </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12​ text-left" style="margin-left: 40px; margin-top: 40px;">
                <p>-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</p>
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
         <div class="box-content">
        <div class="text-center">
            <div class="row">
                <div class="col-md-6" style="float: left;">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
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
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">អនុញ្ញាតឲ្យសិទ្ទិចូលប្រឡង</span>​
                </div>
            </div>
            <div class="row text-left p" style="margin-left: 15px;">
                <div class="col-xs-12">
                        <div style="text-indent: 5%;text-align: justify;">
                        <p>
                            សាកលវិទ្យាធិការនៃសាកលវិទ្យាល័យ បញ្ញាជាតិ អនុញ្ញាតឲ្យនិស្សិតឈ្មោះ .......................................... ភេទ ........ អត្តលេខ ........................... មហាវិទ្យាល័យ ........................................ជំនាញ......................................  ឆ្នាំទី ..... ឆមាសទី .......ឆ្នាំសិក្សា ២០.....-២០.......ឲ្យចូលប្រឡងនៅថ្ងៃទី ......... ខែ ............ឆ្នាំ ២០......បន្ទប់ ……..លេខតុ…………..<br> មុខវិជ្ជា …………………………………………………………………………………………………………។
                        </p>
                    </div>
                </div>
            </div>
        
        <div class="row">
            <div class="col-xs-12​">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 10%; ">មូលហេតុ</td> 
                        <td class="p" style="width: 15%; text-align: left;">និស្សិតរូបនេះ………………………………………………………………………………………………………………………………………………………………………………
                        </td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 10%; "></td> 
                        <td class="p" style="width: 25%; text-align: left;">
                            ………………………………………………………………………………………………………………………………..។
                        </td>
                    </tr>
                </table> 
            </div>
        </div>   
        <div class="row">
            <div class="col-xs-12 p">
                 <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចមូលហេតុខាងលើ សូមអនុរក្សអនុញ្ញាតឲ្យនិស្សិតរូបនេះបានចូលប្រឡងដោយអនុគ្រោះ។។</p>   
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                    <p class="p">រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 20px">
                          ត.ប. សាកលវិទ្យាធិការ<br>
                                 ប្រធានការិ.សិក្សា និងស្រាវជ្រាវ
                           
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


