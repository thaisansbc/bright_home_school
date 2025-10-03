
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
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ពាក្យសុំព្យួរការសិក្សា</span>​
                </div>
               
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                               ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ <?php echo $delaystudy->fullname;?> ជាអក្សរឡាតាំង <?php echo $delaystudy->latang;?> ភេទ <?php echo $delaystudy->gender;?> សញ្ជាតិ <?php echo $delaystudy->nationality?>  អត្តលេខ ……………………..ជានិស្សិតមហាវិទ្យាល័យ <?php echo $delaystudy->college_name;?> ជំនាញ <?php echo $delaystudy->nameskill;?>  ជំនាន់ទី  ឆ្នាំទី <?php echo $delaystudy->grade;?> ឆមាសទី <?php echo $delaystudy->section_name;?> ក្រុម <?php echo $delaystudy->batch;?> កម្រិត…………….. ម៉ោងសិក្សា ………………………………………. ទូរស័ព្ទទំនាក់ទំនងលេខ  <?php echo $delaystudy->phone;?> ។        
                            </p>                    
            </div>                
                <div class="col-xs-1"></div>
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</span></div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
            </div>
        </div>
         <div class="row">
            <div class="col-xs-12​">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; ">តាមរយៈ </td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">លោកប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន។
                            </td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; "></td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">លោកប្រធានការិយាល័យរដ្ឋបាល និងបណ្តាល័យ</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; ">កម្មវត្ថុៈ</td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;"> សំណើសុំព្យួរការសិក្សារយៈពេល មួយឆ្នាំ <input type="checkbox" name="">    មួយឆមាស 
                            <input type="checkbox" name=""> ចាប់ពីថ្ងៃទី  <?php echo $this->bpas->fsdkh($delaystudy->cf_start_date); ?>
                            
                         </td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; "></td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">រហូតដល់ថ្ងៃទី  <?php echo $this->bpas->fsdkh($delaystudy->cf_end_date); ?>។</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 5%; ">មូលហេតុៈ</td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 60%; text-align: left;"><?php echo $this->bpas->decode_html($delaystudy->description); ?> </td>
                    </tr>
                     <tr>
                        <td class="txt-bold fonts" style="width: 5%; "></td>   
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;"></td>
                    </tr>
                </table> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានជម្រាបជូនខាងលើ សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានព្យួរការសិក្សាដោយអនុគ្រោះ។</p>   
                <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ ទទួលនូវការគោរពរាប់អានដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
                <p><span class=" fonts" style="float: left; ">បញ្ជាក់ៈ </span> <span style="float: left; margin-left: 5px">សូមភ្ជាប់មកជាមួយនូវលិខិតបញ្ជាក់ពីអាណាព្យាបាល/អង្គភាពសាមី/ឬលិខិតដែលពាក់ព័ន្ធ។</span> </p>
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
                
                    <p > បានឃើញ និងបញ្ជូនមក<br>
                        ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់ពិនិត្យ និងសម្រេច។
                    </p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.រដ្ឋបាល 
                        </p>
                </div>
            </div>

            <div class="col-xs-12 text-center" > 
                <div class="col-xs-4 text-center" ></div>
                 <div class="col-xs-8 text-center" >
                    <p> បានឃើញ និងបញ្ជូនមក<br>
                        ឯ.ឧ.បណ្ឌិតសាកលវិទ្យាធិការមេត្តាពិនិត្យ និងសម្រេច។</p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.សិក្សា/ប្រធានដេប៉ាតឺម៉ង់  </p></div>
                </div>
            </div>
            <div class="col-xs-12 text-left" >
                <div class="col-xs-4 text-center">
                    <p >បានឃើញ និងអនុញ្ញាត</p>
                    <p class="fonts">សាកលវិទ្យាធិការ</p>
                </div>
                <div class="col-xs-4"></div>
                    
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


