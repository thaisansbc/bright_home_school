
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
   .table, .table tr th, .table tr td {
  border: 1px solid black;
  border-collapse: collapse;
    }
     tr th{
        text-align: center;
    }
    p ,div{
        line-height: 2.2;
    }
     .box_image{
        
        width: 110px;
        height: 160px;
       border: solid black 1px;
    }
    .fonts{
        font-family: KhmerOS_muollight !important;
        
    }
        @font-face {
            font-family: 'KhmerOS_muollight';
            src: url('<?= $assets ?>fonts/KhmerOS_muollight.ttf') format('truetype');
        }
    
</style>
<div class="modal-dialog modal-lg main_content">
    <div class="modal-content">
        <div class="modal-body main_div">
            <div class="box-content " style="color: #094790;">                
                    <div class="row">
                        <div class="col-md-3 box_image text-center" style="margin-top: 200px;margin-left: 50px; padding-top: 50px;">4x6</div>
                        <div class="col-md-9">
                            <h1 class="fonts">វិញ្ញាបនបត្របណ្តោះអាសន្នថ្នាក់បរិញ្ញាបត្ររង</h1>
                            <h2 class="fonts">វិញ្ញាបនបត្របណ្តោះអាសន្នថ្នាក់បរិញ្ញាបត្ររង</h2>
                            <div class="row">
                                <div class="col-md-3">និស្សិតឈ្មោះ</div>
                                <div class="col-md-9">: .......................................ជាអក្សរឡាតាំង...................................... </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">ភេទ</div>
                                <div class="col-md-9">: .......................................សញ្ជាតិ...................................................</div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">ថ្ងៃ ខែ ឆ្នាំកំណើត</div>
                                <div class="col-md-9">: .................................................................................................. </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">ទីកន្លែងកំណើត</div>
                                <div class="col-md-9">: .................................................................................................. </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">ឪពុកឈ្មោះ</div>
                                <div class="col-md-9">: ................................................................................................ </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">ម្តាយឈ្មោះ</div>
                                <div class="col-md-9">: ................................................................................................. </div>
                            </div>
                            <div class="row">                
                                <div class="col-md-12">បានបំពេញគ្រប់លក្ខខណ្ឌដោយជោគជ័យ ក្នុងការប្រលងបញ្ជប់ការសិក្សាថ្នាក់............................. </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">ឯកទេស</div>
                                <div class="col-md-9">: ................................................................................................ </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">សម័យប្រលងថ្ងៃទី</div>
                                <div class="col-md-9">: ................................................................................................. </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="fonts" style="text-indent: 15%;text-align: justify;">វិញ្ញបនបត្រនេះ ចេញឲ្យសាមីជន យកទៅប្រើប្រាស់តាមការដែលអាចប្រើបាន។</p>
                            <p style="text-indent: 5%;text-align: justify;"><span class="fonts">សម្គាល់:</span> វិញ្ញបនបត្រនេះមិនចេញជូនជាលើកទី២ទេ។</p>                                                        
                        </div>
                    </div>   
                    <div class="row">
                        <div class="col-xs-12 text-right" >
                            <p >រាជធានីភ្នំពេញ ថ្ងៃទី …… ខែ ……… ឆ្នាំ ………</p>
                             <div style="float: right;">
                                <p class="text-center fonts" style="padding-right: 50px">ហត្ថលេខាសាមីខ្លួន</p>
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


