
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
        .pagebreak { page-break-before: always; }
    }
   .table, .table tr th, .table tr td {
  border: 1px solid black;
  border-collapse: collapse;
    }
     tr th{
        text-align: center;
    }
    input{
        margin-left: : 50px;
    }
    p ,hr{
        font-size: 11px;
        line-height: 1.8;
    }
    div{
        padding: 0px;
    }
    .p{
        font-size: 9px;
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
                <div class="row" >
                    <div class="col-xs-6" >
                        <div class="row" style=" line-height: 0.8;">
                            <div class="col-md-6 text-center" style="float: left; ">
                                <div class="arg-logo-img"><img class="" height="50" width="50" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                                <p  class="fonts"style="color: red; padding: 0;">PCU</p>
                                <div class="col agr-space-txt">
                                    <div class="fonts">
                                        <span class="txt-bold fonts" style="margin-bottom: 20px;" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="col agr-space-txt text-center">
                                    <div class="font-receiptsize">
                                        <span class="txt-bold fonts" >ព្រះរាជាណាចក្រកម្ពុជា</span>
                                        <div><span class="txt-bold fonts " >ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                                    </div>
                                    <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                                </div>
                            </div>
                        </div>
                       <div class="row sagr-font-size text-center p">
                            <div class="col agr-space-txt agr-font-content" >
                             ​ <span class="txt-bold " style="font-family: KhmerOS_muollight !important;">លិខិតសុំអនុញ្ញាត្តច្បាប់</span>​
                            </div>
                           
                        </div>
                        <div class="row text-left" style="margin-left: 15px;">
                            <div class="col-xs-12 ">
                                        <p >
                                     ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ ………………..……………….     អក្សរឡាតាំង…………………………… 
                                    ភេទ………ជនជាតិ ….…….សញ្ជាតិ ………   ទូរស័ព្ទទំនាក់ទំនង ……………..……….….

                                        </p>                    
                        </div>                
                            <div class="col-xs-1"></div>
                        </div>
                      <div class="row text-center agr-space-txt agr-font-size">
                            <div class="col​ agr-font-content" style="padding: 10px;">
                                <div><span class="txt-bold p" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</div>
                                <div> <span class="txt-bold p" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div>         
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-xs-12​ p">
                            <table>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; ">តាមរយៈ </td>   
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 10%; text-align: left;">សាកលវិទ្យាធិការរង។</td>
                                </tr>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>   
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 80%; text-align: left;">សំណើសុំអនុញ្ញត្តច្បាប់បង្រៀនរយៈពេល <input type="checkbox" name=""> ១ពេល <input type="checkbox" name=""> ២ពេល <input type="checkbox" name=""> …….ពេល</td>
                                </tr>
                            </table> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>   
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12​ p">
                            <table>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 10%; ">មូលហេតុៈ</td>
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 20%; text-align: left;">………………………………………………………………………………………………………………………………
                                    </td>
                                </tr>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; "></td>
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 50%; text-align: left;">
                                    ………………………………………………………………(សូមភ្ជាប់ជាមួយឯកសារយោង)។
                                    </td>
                                </tr>
                            </table> 
                        </div>
                    </div>
                    
                     <div class="row">
                        <div class="col-xs-12">
                             <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានគោរពជម្រាបជូនក្នុងកម្មវត្ថុខាងលើ សូម<span class="fonts">លោកជំទាវឧកញ៉ាសាកលវិទ្យាធិការ</span> <br>មេត្តាអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំដោយក្តីអនុគ្រោះ។</p>   
                             <p style="text-indent: 5%;text-align: justify;">សូម<span class="fonts">លោកជំទាវឧកញ៉ា</span> មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                    </div>
                        </div>
                    <div class="row">
                        <div class="col-xs-12 text-right" >
                            
                                <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ20 ………</p>
                                <div style="float: right;">
                                    <p class="text-center txt-bold fonts" style="padding-right: 50px">ហត្ថលេខា និងឈ្មោះ</p>
                            </div>
                        </div>
                        <div class="col-xs-6 text-center " >  
                                <p > បានឃើញ និងជូន <br>
                                លោកជំទាវឧកញ៉ា ពិនិត្យ និងសម្រេច។
                                </p>
                                <div class="txt-bold fonts text-center">
                                    <p >សាកលវិទ្យាធិការរង  
                                    </p>
                            </div>
                        </div>
                        </div>     
                    </div>
                    <div class="col-xs-6">
                             <div class="row" style=" line-height: 0.8;">
                            <div class="col-md-6 text-center" style="float: left; ">
                                <div class="arg-logo-img"><img class="" height="50" width="50" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                                <p  class="fonts"style="color: red; padding: 0;">PCU</p>
                                <div class="col agr-space-txt">
                                    <div class="fonts">
                                        <span class="txt-bold fonts" style="margin-bottom: 20px;" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="col agr-space-txt text-center">
                                    <div class="font-receiptsize">
                                        <span class="txt-bold fonts" >ព្រះរាជាណាចក្រកម្ពុជា</span>
                                        <div><span class="txt-bold fonts " >ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                                    </div>
                                    <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                                </div>
                            </div>
                        </div>
                        
                       <div class="row sagr-font-size text-center p">
                            <div class="col agr-space-txt agr-font-content" >
                             ​ <span class="txt-bold " style="font-family: KhmerOS_muollight !important;">លិខិតសុំអនុញ្ញាត្តច្បាប់</span>​
                            </div>
                           
                        </div>
                        <div class="row text-left" style="margin-left: 15px;">
                            <div class="col-xs-12 ">
                                        <p >
                                     ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ ………………..……………….     អក្សរឡាតាំង…………………………… 
                                    ភេទ………ជនជាតិ ….…….សញ្ជាតិ ………   ទូរស័ព្ទទំនាក់ទំនង ……………..……….….

                                        </p>                    
                        </div>                
                            <div class="col-xs-1"></div>
                        </div>
                      <div class="row text-center agr-space-txt agr-font-size">
                            <div class="col​ agr-font-content" style="padding: 10px;">
                                <div><span class="txt-bold p" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</div>
                                <div> <span class="txt-bold p" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div>         
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-xs-12​ p">
                            <table>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; ">តាមរយៈ </td>   
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 10%; text-align: left;">សាកលវិទ្យាធិការរង។</td>
                                </tr>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>   
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 80%; text-align: left;">សំណើសុំអនុញ្ញត្តច្បាប់បង្រៀនរយៈពេល <input type="checkbox" name=""> ១ពេល <input type="checkbox" name=""> ២ពេល <input type="checkbox" name=""> …….ពេល</td>
                                </tr>
                            </table> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>   
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>
                            <p style="text-indent: 6%;text-align: justify;">មុខវិជ្ជា ………………………………វេន …….បន្ទប់…………………ថ្ងៃទី …………………………………………</p>  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12​ p">
                            <table>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 10%; ">មូលហេតុៈ</td>
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 20%; text-align: left;">………………………………………………………………………………………………………………………………
                                    </td>
                                </tr>
                                <tr>
                                    <td class="txt-bold fonts" style="width: 5%; "></td>
                                    <td style="width: 1%; text-align: left;"></td>
                                    <td style="width: 50%; text-align: left;">
                                    ………………………………………………………………(សូមភ្ជាប់ជាមួយឯកសារយោង)។
                                    </td>
                                </tr>
                            </table> 
                        </div>
                    </div>
                    
                     <div class="row">
                        <div class="col-xs-12">
                             <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានគោរពជម្រាបជូនក្នុងកម្មវត្ថុខាងលើ សូម<span class="fonts">លោកជំទាវឧកញ៉ាសាកលវិទ្យាធិការ</span> <br>មេត្តាអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំដោយក្តីអនុគ្រោះ។</p>   
                             <p style="text-indent: 5%;text-align: justify;">សូម<span class="fonts">លោកជំទាវឧកញ៉ា</span> មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-right" >
                            
                                <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ20 ………</p>
                                <div style="float: right;">
                                    <p class="text-center txt-bold fonts" style="padding-right: 50px">ហត្ថលេខា និងឈ្មោះ</p>
                            </div>
                        </div>
                        <div class="col-xs-6 text-center " >  
                                <p > បានឃើញ និងជូន <br>
                                លោកជំទាវឧកញ៉ា ពិនិត្យ និងសម្រេច។
                                </p>
                                <div class="txt-bold fonts text-center">
                                    <p >សាកលវិទ្យាធិការរង  
                                    </p>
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


