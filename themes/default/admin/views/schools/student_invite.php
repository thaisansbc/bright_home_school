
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
        line-height: 1.6;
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
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតអញ្ជើញ</span>​
                </div>
               
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                               និស្សិតឈ្មោះ …………………………… …… …… ……………………… ភេទ ……………………… និស្សិតរៀននៅបន្ទប់……………………… ។        
                            </p> 
                            <p> <span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">ដើម្បីៈ</span>    ................................................................................................................................... .. </p>  
                            <p style="text-indent: 5%; text-align: justify;">.....................................................................................................................................។</p>      
                            <p><span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">កាលបរិច្ឆេទ  </span>  ................................................................................................................................... .. </p>
                            <p><span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">ទីកន្លែង </span>   សាកលវិទ្យាល័យបញ្ញាជាតិ ការិយាល័យរដ្ឋបាល និងគណនេយ្យ។   </p>           
            </div>                
                <div class="col-xs-1"></div>
            </div>
        <div class="row">
            <div class="col-xs-12 text-right" style="margin-bottom: 100px;">
                
                    <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center txt-bold fonts" style="padding-right: 20px;font-family: KhmerOS_muollight !important;">ប្រធានការិ.រដ្ឋបាល និងគណនេយ្យ  
                        </p>
                    </div>
            </div>
            
       <div class="row">
                <div class="col-md-6 " style="float: left; ">
                    <div class="arg-logo-img"><img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>"></div>
                    <div class="col agr-space-txt">
                        <div class="fonts">
                            <span class="txt-bold fonts" style="margin-bottom: 20px;" >សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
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
            
            <div class="row agr-font-size">
                <div class="col agr-space-txt agr-font-content">
                 ​ <span class="txt-bold" style="font-family: KhmerOS_muollight !important;">លិខិតអញ្ជើញ</span>​
                </div>
               
            </div>
            <div class="row text-left" style="margin-left: 15px;">
                <div class="col-xs-12 ">
                            <p style="text-indent: 5%; text-align: justify;">
                               និស្សិតឈ្មោះ …………………………… …… …… ……………………… ភេទ ……………………… និស្សិតរៀននៅបន្ទប់……………………… ។        
                            </p> 
                            <p> <span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">ដើម្បីៈ</span>    ................................................................................................................................... .. </p>  
                            <p style="text-indent: 5%; text-align: justify;">.....................................................................................................................................។</p>      
                            <p><span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">កាលបរិច្ឆេទ  </span>  ................................................................................................................................... .. </p>
                            <p><span class="txt-bold fonts" style="font-family: KhmerOS_muollight !important;">ទីកន្លែង </span>   សាកលវិទ្យាល័យបញ្ញាជាតិ ការិយាល័យរដ្ឋបាល និងគណនេយ្យ។   </p>           
            </div>                
                <div class="col-xs-1"></div>
            </div>
        <div class="row">
            <div class="col-xs-12 text-right" >
                
                    <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                    <div style="float: right;">
                        <p class="text-center txt-bold fonts" style="padding-right: 20px;font-family: KhmerOS_muollight !important;">ប្រធានការិ.រដ្ឋបាល និងគណនេយ្យ  
                        </p>
                    </div>
            </div>
            <div class="col-xs-6 text-center" >
            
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



