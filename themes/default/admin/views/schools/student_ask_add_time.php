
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
    p{
        font-size: 10px;
        line-height: 2.5;
    }
    div{
        padding: 0px;
    }
    .p{
        font-size: 10px;
    }
    .fonts{
        font-family: KhmerOS_muollight !important;
        font-size:8px;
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
            <div class="row">
                <div class="col-xs-6">
                    <div class="row">
                    <div class="col-md-6 p" style="float: left; ">
                        <div class="arg-logo-img"><img class="" height="60" width="60" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                        <div class="col agr-space-txt">
                            <div class="fonts text-center">
                                <span class="txt-bold fonts" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                                <div><span class="fonts">លេខៈ............................................... សបជ</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col agr-space-txt text-center">
                            <div class="font-receiptsize ">
                                <span class="txt-bold fonts" style="font-size: 12px;">ព្រះរាជាណាចក្រកម្ពុជា</span>
                                <div><span class="txt-bold fonts " style="font-size: 12px;">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                            </div>
                            <p><img style="width:100px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                    
                </div>
                
               <div class="row sagr-font-size text-center p">
                    <div class="col agr-space-txt agr-font-content" >
                     ​ <span class="txt-bold " style="font-family: KhmerOS_muollight !important;">លិខិតសុំអនុញ្ញាតបង្រៀនបន្ថែមម៉ោង</span>​
                    </div>
                   
                </div>
                <div class="row text-left" style="margin-left: 15px;">
                    <div class="col-xs-12 ">
                                <p style="text-indent: 5%; text-align: justify;">
                             ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ <?php echo $addtime->fullname;?> ភេទ <?php echo $addtime->gender;?> បង្រៀននៅបន្ទប់ <?php echo $addtime->name_room;?> លើមុខវិជ្ជា <?php echo $addtime->nameskill;?> សម្រាប់ថ្នាក់<br> បរិញ្ញាបត្រជាន់ខ្ពស់ <input type="checkbox" name="">  បរិញ្ញាបត្រ <input type="checkbox" name="">   បរិញ្ញាបត្ររង <input type="checkbox" name=""> នៅឆ្នាំទី <?php echo $addtime->grade_name;?>  ឆមាសទី ......។<br> ខ្ញុំបាទ/នាងខ្ញុំ ជាធម្មតាបង្រៀននៅថ្ងៃ .....................................។    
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
                            <td style="width: 10%; text-align: left;">ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន។</td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>   
                            <td style="width: 1%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;">សំណើសុំបង្រៀនជំនួសពេលបង្រៀនរបស់សាស្ត្រាចារ្យ <?php echo $addtime->fullname;?> </td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 0%; "></td>
                            <td style="width: 0%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;"> នៅថ្ងៃទី <?php echo $this->bpas->fsdkh($addtime->cf_start_date); ?> ពីម៉ោង <?php echo $addtime->cf_start_time;?> ដល់ម៉ោង <?php echo $addtime->cf_end_time;?> ។  </td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 5%; ">មូលហេតុៈ</td>
                            <td style="width: 1%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;"> <?php echo $this->bpas->decode_html($addtime->description);?> 
                            </td>
                        </tr>
                    </table> 
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                     <p style="text-indent: 5%;text-align: justify;">តបតាមកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានបង្រៀនជំនួសដោយក្តីអនុគ្រោះបំផុត។</p>   
                     <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់បំផុត អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
            </div>
                </div>
            
            <div class="row">
                <div class="col-xs-12 text-right" >
                    
                        <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                        <div style="float: right;">
                            <p class="text-center txt-bold fonts" style="padding-right: 50px">សាស្រ្តាចារ្យ</p>
                    </div>
                </div>
                <div class="col-xs-6 text-center " >  
                        <p >        បានឃើញ និងបញ្ជូនមក <br>
                                 ឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ <br>
                                មេត្តាពិនិត្យ និងសម្រេចដោយអនុគ្រោះ<br>
                        រាជធានីភ្នំពេញ ថ្ងៃទី ....... ខែ ..........ឆ្នាំ ២០....
                        </p>
                        <div class="txt-bold fonts text-center">
                            <p >ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់  
                            </p>
                    </div>
                </div>
                </div>     
            </div>
            <div class="col-xs-6">
                    <div class="row">
                    <div class="col-md-6 p" style="float: left; ">
                        <div class="arg-logo-img"><img class="" height="60" width="60" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                        <div class="col agr-space-txt">
                            <div class="fonts text-center">
                                <span class="txt-bold fonts" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                                <div><span class="fonts">លេខៈ............................................... សបជ</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col agr-space-txt text-center">
                            <div class="font-receiptsize ">
                                <span class="txt-bold fonts" style="font-size: 12px;">ព្រះរាជាណាចក្រកម្ពុជា</span>
                                <div><span class="txt-bold fonts " style="font-size: 12px;">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                            </div>
                            <p><img style="width:100px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                    
                </div>
                
               <div class="row sagr-font-size text-center p">
                    <div class="col agr-space-txt agr-font-content" >
                     ​ <span class="txt-bold " style="font-family: KhmerOS_muollight !important;">លិខិតសុំអនុញ្ញាតបង្រៀនបន្ថែមម៉ោង</span>​
                    </div>
                   
                </div>
                <div class="row text-left" style="margin-left: 15px;">
                    <div class="col-xs-12 ">
                                <p style="text-indent: 5%; text-align: justify;">
                             ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ <?php echo $addtime->fullname;?> ភេទ <?php echo $addtime->gender;?> បង្រៀននៅបន្ទប់ <?php echo $addtime->name_room;?> លើមុខវិជ្ជា <?php echo $addtime->nameskill;?> សម្រាប់ថ្នាក់<br> បរិញ្ញាបត្រជាន់ខ្ពស់ <input type="checkbox" name="">  បរិញ្ញាបត្រ <input type="checkbox" name="">   បរិញ្ញាបត្ររង <input type="checkbox" name=""> នៅឆ្នាំទី <?php echo $addtime->grade_name;?>  ឆមាសទី ......។<br> ខ្ញុំបាទ/នាងខ្ញុំ ជាធម្មតាបង្រៀននៅថ្ងៃ .....................................។    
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
                            <td style="width: 10%; text-align: left;">ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន។</td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>   
                            <td style="width: 1%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;">សំណើសុំបង្រៀនជំនួសពេលបង្រៀនរបស់សាស្ត្រាចារ្យ <?php echo $addtime->fullname;?> </td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 0%; "></td>
                            <td style="width: 0%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;"> នៅថ្ងៃទី <?php echo $this->bpas->fsdkh($addtime->cf_start_date); ?> ពីម៉ោង <?php echo $addtime->cf_start_time;?> ដល់ម៉ោង <?php echo $addtime->cf_end_time;?> ។  </td>
                        </tr>
                        <tr>
                            <td class="txt-bold fonts" style="width: 5%; ">មូលហេតុៈ</td>
                            <td style="width: 1%; text-align: left;"></td>
                            <td style="width: 10%; text-align: left;"> <?php echo $this->bpas->decode_html($addtime->description);?> 
                            </td>
                        </tr>
                    </table> 
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                     <p style="text-indent: 5%;text-align: justify;">តបតាមកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានបង្រៀនជំនួសដោយក្តីអនុគ្រោះបំផុត។</p>   
                     <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់បំផុត អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
            </div>
                </div>
            
            <div class="row">
                <div class="col-xs-12 text-right" >
                    
                        <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                        <div style="float: right;">
                            <p class="text-center txt-bold fonts" style="padding-right: 50px">សាស្រ្តាចារ្យ</p>
                    </div>
                </div>
                <div class="col-xs-6 text-center " >  
                        <p >        បានឃើញ និងបញ្ជូនមក <br>
                                 ឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ <br>
                                មេត្តាពិនិត្យ និងសម្រេចដោយអនុគ្រោះ<br>
                        រាជធានីភ្នំពេញ ថ្ងៃទី ....... ខែ ..........ឆ្នាំ ២០....
                        </p>
                        <div class="txt-bold fonts text-center">
                            <p >ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់  
                            </p>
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


