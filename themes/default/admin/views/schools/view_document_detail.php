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
    
</style>
<div class="box">
    <div class="box-content">
        <div class="text-center">
            <div class="row">
                <div class="col-md-6" style="float: left;">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="font-receiptsize">
                            <span class="txt-bold">សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                            <div><span class="txt-bold">ការិយាល័យសិក្សា និងស្រាវជ្រាវ</span></div>
                           <p><img style="width:150px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="col agr-space-txt ">
                        <div class="font-receiptsize">
                            <span class="txt-bold">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:150px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                
            </div>
            
            <div class="row text-center agr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold">ពាក្យសុំច្បាប់</span>​
                </div>
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-1"></div>
                <div class="col-xs-12">
                    <div class="agr-font-size"
                        <div class="agr-space-txt"><p><span>
                             ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ ……………………………………… ជាអក្សរឡាតាំង …………………………………………… ភេទ ……… សញ្ជាតិ ………….. អត្តលេខ ……………………..ជានិស្សិតមហាវិទ្យាល័យ …………………………………… ជំនាញ …………………………………… ជំនាន់ទី …….. ឆ្នាំទី ……. ឆមាសទី …… ក្រុម ……………… កម្រិត…………….. ម៉ោងសិក្សា ………………………………………. ទូរស័ព្ទទំនាក់ទំនងលេខ …………………………………………………….។
                        </span></p></div>
                    </div>
                </div>
                <div class="col-xs-1"></div>
            </div>
            <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                <div><span class="txt-bold">សូមគោរពជូន</div>
                <div> <span class="txt-bold">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div>  
                
            </div>
        </div>
        
      <!--   <div class="row">
            <div class="agr-font-size">
                <div class="">
                    <div class="arg-left-marg">     
                        <div>
                            <div class="row">
                                <div class="col-md-3">
                                   <span class="txt-bold">តាមរយៈ </span> 
                                </div>
                                <div class="col-md-9">        
                                    លោកប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                   <span class="txt-bold">កម្មវត្ថុៈ </span> 
                                </div>
                                <div class="col-md-10">        
                                    សំណើសុំច្បាប់រយៈពេល  …………………………………………។
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                   <span class="txt-bold">មូលហេតុៈ </span> 
                                </div>
                                <div class="col-md-10">        
                                    …………………………………………………………………………………………………………………………………
                                    ………………………………………………………………………………………………………………………………។
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                   <span class="txt-bold">លិខិតភ្ជាប់ៈ  </span> 
                                </div>
                                <div class="col-md-10">        
                                   លិខិតបញ្ជាក់ពីអាណាព្យាបាល /អង្គភាពសាមី/ឬលិខិតដែលពាក់ព័ន្ធ។
                                </div>
                            </div>
                          
                        </div>          
                    </div>
                </div>
            </div>
        </div> -->
        <table>
            <tbody>
                <tr>
                    <td>
                        <span class="txt-bold">តាមរយៈ </span>
                            លោកប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ/ប្រធានដេប៉ាតឺម៉ង់ថ្នាក់ឆ្នាំសិក្សាមូលដ្ឋាន 
                    </td> 
                </tr>
                <tr>
                    <td>
                        <span class="txt-bold">កម្មវត្ថុៈ </span>
                            សំណើសុំច្បាប់រយៈពេល  ………………………………………………………………………………………………។
                    </td>
                        
                </tr>
                <tr>
                    <td>
                        <span class="txt-bold">មូលហេតុៈ </span>
                            ……………………………………………………………………………………………………………………………………………………………………………………
                            …………………………………………………………………………………………………………………………………………………………………………។  
                    </td>
                        
                </tr>
                <tr>
                    <td>
                        <span class="txt-bold">លិខិតភ្ជាប់ៈ </span>
                            លិខិតបញ្ជាក់ពីអាណាព្យាបាល /អង្គភាពសាមី/ឬលិខិតដែលពាក់ព័ន្ធ។
                    </td>
                       
                </tr>
                    
               
            </tbody>
            
        </table> 
                <div class="row">
                <div class="col-xs-12">
                    <div class="agr-font-size"
                        <div class="agr-space-txt"><p><span>
                             សេចក្តីដូចបានជម្រាបជូនក្នុងកម្មវត្ថុ និងមូលហេតុខាងលើ សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ មេត្តាពិនិត្យ និងអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំសម្រាកចាប់ពីថ្ងៃទី ………..ខែ ……………ឆ្នាំ ២០………..…រហូតដល់ ថ្ងៃទី ……… ខែ …….. ឆ្នាំ ២០ …… ដោយអនុគ្រោះបំផុត។​ <br>
                             សូមឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ ទទួលនូវការគោរពរាប់អានដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។
                        </span></p></div>
                    </div>
                </div>
        
        <div class="row" style="float:right;">
            <div class="col-md-12">រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</div>
            <div class="col-md-12"><span class="txt-bold">ហត្ថលេខាសាមីខ្លួន </span> </div>
        </div>
        <div class="row text-center">
            <div class="col-md-12">បានឃើញ និងបញ្ជូនមក <br>
                ឯ.ឧ.បណ្ឌិត សាកលវិទ្យាធិការមេត្តាពិនិត្យ និងសម្រេច។
            </div>
            <div class="col-md-12"><span class="txt-bold">ប្រធានការិ.សិក្សា / ប្រធានដេប៉ាតឺម៉ង់ </span> </div>
        </div>
        <div class="row ">
            <div class="col-md-12">បានឃើញ និងអនុញ្ញាត</div>
            <div class="col-md-12"><span class="txt-bold">សាកលវិទ្យាធិការ </span> </div>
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
 