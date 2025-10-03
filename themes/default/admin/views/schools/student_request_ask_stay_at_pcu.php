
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
    .font-text{
        font-size: 14px;
    }
    p{
        line-height: 1.8;
    }
    .ul{
    	margin-top: 15px;
    }
    .st-top{
        line-height: 2;
    }
    .input-file{
        
        width: 100px;
        height: 120px;
       border: solid black 1px;
        
    }
    
    .pagebreak { page-break-before: always; }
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
             <div id="buttons" style="padding-top:10px; width: 150px; float: right;" class="no-print">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a onclick="window.print()"  aria-hidden="true" class="tip btn btn-success" title="<?= lang('print') ?>">
                            <i class="fa fa-print"></i>
                            <span class="hidden-sm hidden-xs"><?= lang('print') ?></span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a data-dismiss="modal" aria-hidden="true" class="tip btn btn-danger" title="<?= lang('close') ?>">
                            <i class="fa fa-close"></i>
                            <span class="hidden-sm hidden-xs"><?= lang('close') ?></span>
                        </a>
                    </div>  
                </div>
            </div>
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
          	<div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ពាក្យសុំចូលស្នាក់នៅបណ្តោះអាសន្នក្នុងអន្តេវាសិកដ្ឋាន</span></div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
            </div>
        	</div>
        	 <div class="row text-left font-text" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                               ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ ……………………………………… ជាអក្សរឡាតាំង …………………………………………… ភេទ ……… សញ្ជាតិ ………….. អត្តលេខ ……………………..ជានិស្សិតមហាវិទ្យាល័យ …………………………………… ជំនាញ …………………………………… ជំនាន់ទី …….. ឆ្នាំទី ……. ឆមាសទី …… ក្រុម ……………… កម្រិត…………….. ម៉ោងសិក្សា ………………………………………. ទូរស័ព្ទទំនាក់ទំនងលេខ …………………………………………………….។        
                            </p>                    
            </div> 
        </div>
        <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content" style="padding: 10px;">
                    <div><span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន</span></div>
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</span></div> 
                    <p class="text-right" style="margin-right: 70px;font-size: 8px;"><em>ជាទីគោរពដ៏ខ្ពង់ខ្ពស់។</em></p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12​ font-text" style="margin-left: 20px;">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">តាមរយៈ </td>  
                        <td style="width: 1%; text-align: left;"></td> 
                        <td class="p" style="width: 10%; text-align: left;">ប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 0%; ">កម្មវត្ថុៈ</td>
                        <td style="width: 1%; text-align: left;"></td> 
                        <td class="p" style="width: 85%; text-align: left;">សំណើសុំចូលស្នាក់នៅបណ្តោះអាសន្នក្នុងអន្តេវាសិកដ្ឋាន នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ</td>
                    </tr>
                    
                </table> 
            </div>
        </div>   
        <div class="row text-left" style="margin-left: 15px;">
            <div class="col-xs-12 font-text">
                <p style="text-indent: 5%; text-align: justify;"> រយៈពេលមួយឆ្នាំដោយគិតពីថ្ងៃទី …ខែ………ឆ្នាំ ២០……ដល់ ថ្ងៃទី ……ខែ ……..ឆ្នាំ ២០…..។</p>
                <p style="text-indent: 5%; text-align: justify;"> តបតាមកម្មវត្ថុខាងលើខ្ញុំបាទ/នាងខ្ញុំ សូមជម្រាបជូនឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ញាជាតិ មេត្តាជ្រាបថាៈ ដោយខ្ញុំបាទ/នាងខ្ញុំ ជានិស្សិតសាកលវិទ្យាល័យ បញ្ញាជាតិដែលមកពីខេត្តដាច់ស្រយាលពុំមានញាតិមិត្តអាចស្នាក់នៅជាមួយ ព្រមទាំងមានជីវភាពខ្វះខាត និងគ្មានលទ្ធភាពរកកន្លែងស្នាក់នៅដើម្បីបន្តការសិក្សាបាន។</p> 
                <p style="text-indent: 5%; text-align: justify;"> ខ្ញុំបាទ/នាងខ្ញុំ សូមសន្យាថា ក្រោយពីបានបញ្ចប់ការសិក្យាពីសាកលវិទ្យាល័យ បញ្ញាជាតិ និងអស់ជីវភាពជានិស្សិតខ្ញុំបាទ/នាងខ្ញុំ នឹងចាកចេញពីអន្តេវាសិកដ្ឋាននេះ ដោយមិនទាមទារលក្ខខណ្ឌអ្វីឡើយ។ ជាងនេះទៅទៀត ខ្ញុំបាទ/នាងខ្ញុំសូមសន្យាថា នឹងគោរពបទបញ្ជាផ្ទៃក្នុងរបស់អន្តេវាសិកដ្ឋាន និងការណែនាំរបស់ឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការទាំងស្រុង ដោយមិនបង្កឲ្យមានបញ្ហាលំបាកផ្សេងៗដល់សាកលវិទ្យាល័យឡើយ។ បើផ្ទុយពីសេចក្តីខាងលើខ្ញុំបាទ/នាងខ្ញុំសូមទទួលខុសត្រូវចំពោះមុខច្បាប់ជាធរមាន។</p>
                <p style="text-indent: 5%; text-align: justify;"> អាស្រ័យដូចបានគោរពជម្រាបជូន សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាពិនិត្យលទ្ធភាព និងអនុញ្ញាតឲ្យខ្ញុំបាទ/នាងខ្ញុំបានស្នាក់នៅដោយអនុគ្រោះបំផុត។</p>            
                <p style="text-indent: 5%; text-align: justify;"> សូមឯកឧត្តមបណ្ឌិតទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់បំផុតអំពីខ្ញុំបាទ/នាងខ្ញុំ។</p>
            </div>  
        </div>    
        <div class="row">
            <div class="col-xs-12 text-right" >
                        <div style="float: right;">
                        <p style="padding-right: 10px" class="font-text">រាជធានីភ្នំពេញ ថ្ងៃទី ……..ខែ…………..ឆ្នាំ ២០……</p>    
                        <p class="text-center fonts" >ហត្ថលេខា និងឈ្មោះសាមីខ្លួន</p>
                       
                </div>
            </div>
        </div>
        <div class="row text-left" style="margin-left: 15px; font-size: 10px;">
            <div class="col-xs-12 ">
                <p class="p" style="text-indent: 5%; text-align: justify;">សម្គាល់ៈ </p> 
                <p ><em>
                        -សូមភ្ជាប់មកជាមួយនូវលិខិតបញ្ជាក់ពីអាណាព្យាបាល ឬអង្គភាពសាមី<br>
                        -ពាក្យសុំនេះធ្វើមួយឆ្នាំម្តង។
                </em>
                </p>               
            </div>  
        </div> 
        <div class="pagebreak"></div>
        <div class="row ">
                <div class="col-xs-8 fonts " style="margin-left: 100px; margin-top: 50px;">ប្រវត្តិរូបសង្ខេប</div>
                <div class="col-xs-4 input-file" style="float: left;margin-top: 50px;"><p style="padding-top: 40px;">4x6</p></div>
        </div>
        <div class="row text-left font-text">
            <div class="col-xs-12 st-top">
                <div class="col-xs-1">១</div>
                <div class="col-xs-11"><strong>នាមត្រកូល និងនាមខ្លួនៈ</strong> …………………………………....អក្សរឡាតាំង……………………………………. </div>
            </div>
             <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-3">ភេទៈ…………… </div>
                <div class="col-xs-4">ជាតិៈ……………………. </div>
                <div class="col-xs-4">សញ្ជាតិៈ……………………………… </div>
            </div>
             <div class="col-xs-12 st-top">
                <div class="col-xs-1">២</div>
                <div class="col-xs-11"><strong>ថ្ងៃខែឆ្នាំកំណើតៈ</strong> …………………………………………………………………………………………………..…… </div>
            </div>
             <div class="col-xs-12 st-top">
                <div class="col-xs-1">៣</div>
                <div class="col-xs-11"><strong>ទីកន្លែងកំណើតៈ</strong>  ផ្ទះលេខ……… ផ្លូវ………… ភូមិ……………..……… ឃុំ/សង្កាត់…………..…………….. 
                ស្រុក/ខណ្ឌ……..…………………………………..………. ខេត្ត/ក្រុង…………………………………..……….។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1">៤</div>
                <div class="col-xs-11"><strong>អាសយដ្ឋានបច្ចុប្បន្នៈ</strong>  ផ្ទះលេខ……..…ផ្លូវ……….……ភូមិ………………… ឃុំ/សង្កាត់……..…………….. 
                    ស្រុក/ខណ្ឌ……..…………………………………..………. ខេត្ត/ក្រុង…………………………………..……….។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1">៥</div>
                <div class="col-xs-11"><strong>មុខរបរបច្ចុប្បន្នៈ</strong>  …………………………………………………………………………………………………………។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1">៦</div>
                <div class="col-xs-4"><strong>ស្ថានភាពគ្រួសារៈ</strong>   </div>
                <div class="col-xs-3">មានប្រពន្ធ <input type="checkbox" name="">  </div>
                <div class="col-xs-2">មានប្តី  <input type="checkbox" name="">  </div>
                  <div class="col-xs-2">នៅលីវ  <input type="checkbox" name=""> </div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-7">ក-ឪពុកឈ្មោះ…………………………………………….អាយុ……….ឆ្នាំ </div>
                <div class="col-xs-2">រស់<input type="checkbox" name=""> </div>
                <div class="col-xs-2">ស្លាប់<input type="checkbox" name=""> </div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">មុខរបរបច្ចុប្បន្នៈ…………………………………………………………………………………………………………………………។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ទីលំនៅបច្ចុប្បន្នៈ……………………………………………………………………………………………………………………………។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-7">ខ-ម្តាយឈ្មោះ…………………………………………….អាយុ……….ឆ្នាំ </div>
                <div class="col-xs-2">រស់<input type="checkbox" name=""> </div>
                <div class="col-xs-2">ស្លាប់<input type="checkbox" name=""> </div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">មុខរបរបច្ចុប្បន្នៈ……………………………………………………………………………………………………………………………។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ទីលំនៅបច្ចុប្បន្នៈ……………………………………………………………………………………………………………………………។</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1">៨</div>
                <div class="col-xs-11"><strong>អំពីបងប្អូនបង្កើតៈ</strong></div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ឈ្មោះ……………………………………………. ភេទ…….អាយុ…….ឆ្នាំ មុខរបរ……………………………….</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ឈ្មោះ……………………………………………. ភេទ…….អាយុ…….ឆ្នាំ មុខរបរ……………………………….</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ឈ្មោះ……………………………………………. ភេទ…….អាយុ…….ឆ្នាំ មុខរបរ……………………………….</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ឈ្មោះ……………………………………………. ភេទ…….អាយុ…….ឆ្នាំ មុខរបរ……………………………….</div>
            </div>
            <div class="col-xs-12 st-top">
                <div class="col-xs-1"></div>
                <div class="col-xs-11">ឈ្មោះ……………………………………………. ភេទ…….អាយុ…….ឆ្នាំ មុខរបរ……………………………….</div>
            </div>
             <div class="col-xs-12 st-top">
                <div class="col-xs-1">៩</div>
                <div class="col-xs-11"><strong>សេចក្តីបញ្ជាក់ៈ</strong> ប្រវត្តិរូបនេះពិតជាត្រឹមត្រូវពិតប្រាកដមែន បើខុសពីការពិតខ្ញុំបាទ/នាងខ្ញុំ សូមទទួលខុសត្រូវចំពោះមុខច្បាប់។</div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right st-top" >
                        <div style="float: right;">
                        <p style="padding-right: 10px" class="font-text">រាជធានីភ្នំពេញ ថ្ងៃទី ……..ខែ…………..ឆ្នាំ ២០……</p>    
                        <p class="text-center fonts" >ស្នាមមេដៃសាមីខ្លួន</p>
                       
                </div>
            </div>
        </div>
        <div class="pagebreak"></div>
        <div class="row text-center agr-space-txt agr-font-size">
            <div class="col​ agr-font-content" style="padding: 10px;">
                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important; font-size: 16px;">ព្រះរាជាណាចក្រកម្ពុជា</span></div> 
                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;font-size: 16px;">ជាតិ សាសនា ព្រះមហាក្សត្រ</span></div>
                <p><img style="width:150px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតធានាពីអាណាព្យាបាល</span></div>
            </div>
        </div>
        <div class="row text-left p" style="margin-left: 15px;">
                <div class="col-xs-12">
                    <div style="text-indent: 5%;text-align: justify;">
                        <p>ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ……………………………………….............ភេទ ……………សញ្ជាតិ…………………
                            ថ្ងៃខែឆ្នាំកំណើតៈ…………………………………………………..មុខរបរ………………………………………………….ទីលំនៅបច្ចុប្បន្នផ្ទះលេខ………..ផ្លូវ………………………..ភូមិ……………………ឃុំ/សង្កាត់………………………. ស្រុក/ខណ្ឌ……………………………………ខេត្ត/ក្រុង…………………………………………………………………។

                        </p>
                    </div>
                </div>
        </div>
        <div class="row text-center agr-space-txt agr-font-size">
            <div class="col​ agr-font-content" style="padding: 10px;">
                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">សូមគោរពជូន </span></div>
                <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ នៃសាកលវិទ្យាល័យ បញ្ជាជាតិ</span></div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12​">
                <table>
                    <tr>
                        <td class="txt-bold fonts" style="width: 1%; padding-left: 5px;">តាមរយៈ </td>  
                        <td style="width: 1%; text-align: left;">-</td> 
                        <td style="width: 1%; text-align: left;">ប្រធានការិយាល័យសិក្សា និងស្រាវជ្រាវ</td>
                    </tr>
                    <tr>
                        <td style="width: 1%; padding-left: 5px;"></td>
                        <td style="width: 1%; text-align: left;">-</td> 
                        <td style="width: 10%; text-align: left;"> សាកលវិទ្យាធិការរងវ</td>
                    </tr>
                    <tr>
                        <td class="txt-bold fonts" style="width: 1%; padding-left: 5px;">កម្មវត្ថុៈ </td>
                        <td></td> 
                        <td style="width: 5%; text-align: left;">សូមធានាចំពោះនិស្សិតឈ្មោះ ……………………………................... ភេទ……….។
                        </td>
                    </tr>
                </table> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                 <p style="text-indent: 5%;text-align: justify;">ដូចមានក្នុងកម្មវត្ថុខាងលើខ្ញុំបាទ/នាងខ្ញុំមានកិត្តិយស សូមគោរពជម្រាបជូនឯកឧត្តមបណ្ឌិត សាកលវិទ្យាធិការ មេត្តាជ្រាបថា<br> ខ្ញុំបាទ/នាងខ្ញុំត្រូវជា ………………របស់និស្សិតខាងលើពិតប្រាកដមែន។</p> 
                 <p style="text-indent: 5%;text-align: justify;">ក្នុងករណីដែលនិស្សិតរូបនេះ ប្រព្រឹត្តផ្ទុយពីបទបញ្ជាផ្ទៃក្នុងរបស់សាកលវិទ្យាល័យ ឬកិច្ចសន្យាអន្តេវាសិកដ្ឋានដែលបានកំណត់ក្នុងចំណុចណាមួយនោះ ខ្ញុំសូមឲ្យដាក់ពិន័យ ឬផ្តន្ទាទោសទៅតាមច្បាប់ និងសូមផ្តិតមេដៃជូនជាភ័ស្តុតាង។</p>
                  <p style="text-indent: 5%;text-align: justify;">អាស្រ័យដូចបានគោរពជម្រាបជូន សូមឯកឧត្តមបណ្ឌិត មេត្តាអនុញ្ញាតផ្តល់កន្លែងស្នាក់នៅតាមសំណើដោយអនុគ្រោះ។</p> 
                  <p style="text-indent: 5%;text-align: justify;">សូមឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ/នាងខ្ញុំ។</p> 
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                
                    <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 50px">ស្នាមមេដៃអាណាព្យាបាល
                            
                        </p>
                </div>
            </div>
            <div class="col-xs-6 text-center" >
                
                    <p >បានឃើញ និងបញ្ជូនមក <br>    
                        សាកលវិទ្យាធិការរង<br>
                        មេត្តាពិនិត្យដោយអនុគ្រោះ<br>
                        រាជធានីភ្នំពេញ ថ្ងៃទី …..…ខែ ………..ឆ្នាំ២០…… 

                    </p>
                    <div class="text-center fonts">
                        <p >ប្រធានការិ.សិក្សា និងស្រាវជ្រាវ  
                        </p>
                </div>
            </div>

            <div class="col-xs-12 text-center" > 
                <div class="col-xs-4 text-center" ></div>
                 <div class="col-xs-8 text-center" >
                    <p>បានឃើញ និងបញ្ជូនមក<br>
                         ឯកឧត្តមបណ្ឌិតសាកលវិទ្យាធិការ <br>   
                        មេត្តាពិនិត្យ និងសម្រេចដោយអនុគ្រោះ
                    </p>
                    <div class="text-center fonts">
                        <p >សាកលវិទ្យាធិការរង</p></div>
                </div>
            </div>
        </div>
        <div class="row text-left" style="margin-left: 15px; font-size: 12px;">
            <div class="col-xs-12 ">
                <p class="p" style="text-indent: 5%; text-align: justify;">សាកលវិទ្យាធិការរង </p> 
                <p >         
                    -កិច្ចសន្យាស្នាក់នៅ     ១ ច្បាប់ <br>   
                    -សៀវភៅគ្រួសារ ថតចម្លង   ១ ច្បាប់ <br>
                    -សំបុត្រកំណើត ថតចម្លង   ១ ច្បាប់ <br>
                    -លេខទូរស័ព្ទទំនាក់ទំនងបន្ទាន់……………………………………
                </p>
                 
            </div>  
        </div> 
        <div class="pagebreak"></div>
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
                    <div class="col agr-space-txt text-center ">
                        <div class="font-receiptsize">
                            <span class="txt-bold fonts" style="font-size: 14px;">ព្រះរាជាណាចក្រកម្ពុជា</span>
                            <div><span class="txt-bold fonts " style="font-size: 12px;">ជាតិសាសនាព្រះមហាក្សត្រ</span></div>
                        </div>
                        <p><img style="width:50px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt=""></p>
                    </div>
                </div>
                
            </div>
          <div class="row text-center agr-space-txt agr-font-size">
                <div class="col​ agr-font-content">
                    <div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">បទបញ្ជាផ្ទៃក្នុងសម្រាប់និស្សិត</span></div> 
					<div> <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">ស្នាក់នៅអន្តេវាសិកដ្ឋាន</span></div>
            </div>
        </div>
         <div class="row">
            <div class="col-xs-12">
                 <p style="text-indent: 5%;text-align: justify;">បទបញ្ជាផ្ទៃក្នុងនេះ ធ្វើឡើងសម្រាប់ប្រើប្រាស់នៅក្នុងអន្តេវាសិកដ្ឋាន នៃសាកលវិទ្យាល័យ បញ្ញាជាតិក្នុងគោលបំណងធានាឲ្យបាននូវរបៀបរៀបរយ សណ្តាប់ធ្នាប់ល្អ នៃការស្នាក់នៅដែលមានខ្លឹមសារដូចខាងក្រោម៖</p> 
         
            </div>
        </div>
         <div class="row">
            <div class="col-xs-12​" style="text-align: justify; margin-left: 20px;">
                <table>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ១ </td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">និស្សិតត្រូវប្រកាន់វិន័យថ្លៃថ្នូរ មានអាកប្បកិរិយាស្លូតបូត សុភាពរាបសា មានសាមគ្គីភាព សីលធម៌ល្អ គោរពប្រពៃណី  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold fonts " style="width:0%; "></td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">វប្បធម៌ អត្តសញ្ញាណជាតិ សក្តិសមជាបញ្ញវ័ន្តខ្មែរ។</td>
                    </tr>
                   	<tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ២ </td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">ហាមលេងល្បែងស៊ីសង សេពគ្រឿងញៀន ឬថ្នាំជក់ គ្រឿងស្រវឹង និងហាមប្រើប្រាស់អាវុធជាតិផ្ទុះជាដាច់ខាត។ </td>
                    </tr>
                   <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៣</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ហាមនាំអ្នកក្រៅមកចូលក្នុងអន្តេវាសិកដ្ឋាន ហាមបង្កបញ្ហាជម្លោះផ្សេងៗ និងអំពើហឹង្សាគ្រប់រូបភាព។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៤</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	រាល់ការចេញ-ចូលក្នុងអន្តេវាសិកដ្ឋាន អនុញ្ញាតចាប់ពីម៉ោង ៥ ព្រឹក ដល់ម៉ោង ៩ យប់។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៥</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	រាល់ការចេញ-ចូលក្នុងអន្តេវាសិកដ្ឋាន និស្សិត(នារី) ត្រូវសុំការអនុញ្ញាតពីអ្នកគ្រប់គ្រង មានអ្នកធានា ត្រឹមត្រូវ   </td>
                    </tr>
                     <tr class="st-top">
                        <td class="txt-bold fonts" style="width:0%; "></td>
                        <td style="width: 1%; text-align: left;"></td>
                        <td style="width: 10%; text-align: left;">ដោយកំណត់ម៉ោងច្បាស់លាស់។</td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៦</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ហាមប្រើប្រាស់សម្ភារៈទំនើប ត្រូវប្រើប្រាស់ថាមពលអគ្គសនី និងទឹកដោយសន្សំសំចៃបំផុត។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៧</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ត្រូវចូលរួមគ្រប់សកម្មភាពរបស់អន្តេវាសិកដ្ឋាន។ </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៨</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ហាមប្រព្រឹត្តអំពើចោរកម្ម ឬអំពើអាណាចារគ្រប់រូបភាពក្នុងអន្តេវាសិកដ្ឋាន។ </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ៩</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">		ហាមដាច់ខាតការធ្វើអាជីវកម្មក្នុងអន្តេវាសិកដ្ឋាន។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 7%; ">ប្រការ ១០</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ត្រូវចូលរួមបង់ប្រាក់វិភាគទានសម្រាប់ផ្គត់ផ្គង់ទឹក ភ្លើង ក្នុងអន្តេវាសិកដ្ឋានមួយខែម្តង។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ​​ ១១</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	រាល់អំពើដែលសាមីខ្លួនបានប្រព្រឹត្តផ្ទុយពីច្បាប់រដ្ឋ អន្តេវាសិកដ្ឋានមិនទទួលខុសត្រូវឡើយ។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ១២</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ត្រូវរក្សាភាពស្ងៀមស្ងាត់ មិនឡូឡា មិនប្រើឧបករណ៍បំពងសម្លេងរំខានដល់អ្នកដទៃ។  </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ១៣</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	ហាមប្រើសម្ភារៈដែលជាកម្មសិទ្ធិរបស់អ្នកដទៃ ដោយគ្មានការអនុញ្ញាត។ </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ១៤</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">	រូបីយវត្ថុ និងវត្ថុមានតម្លៃត្រូវទទួលខុសត្រូវដោយសាមីខ្លួនផ្ទាល់ លើការខូចខាត និងបាត់បង់។ </td>
                    </tr>
                    <tr class="st-top">
                        <td class="txt-bold " style="width: 5%; ">ប្រការ ១៥</td>   
                        <td style="width: 1%; text-align: left;">:</td>
                        <td style="width: 60%; text-align: left;">		និស្សិតត្រូវទទួលខុសត្រូវ និងសងរាល់ការខូចខាត ឧបករណ៍ សម្ភារៈ ដែលមាននៅក្នុងអន្តេវាសិកដ្ឋាន។</td>
                    </tr>
                </table> 
            </div>
             <div class="row">
            <div class="col-xs-12">
                 <p style="text-indent: 5%;text-align: justify;">ក្នុងករណីដែលនិស្សិតរូបណាមិនគោរពតាមបទបញ្ជាខាងលើនេះ និស្សិតរូបនោះនឹងត្រូវដកសិទ្ធិក្នុងការស្នាក់នៅក្នុងអន្តេវាសិកដ្ឋាន។</p> 
         
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                
                    <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center fonts" style="padding-right: 50px">សាកលវិទ្យាធិការ
                        </p>
                </div>
            </div>
        </div>
      
        </div>
        </div>
        </div>
    </div>
</div>
