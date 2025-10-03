<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
    @media print{
       
        body {
            -webkit-print-color-adjust: exact !important;  
            color-adjust: exact !important;         
        }
        .print_only{
            display:table !important;
        }
        .margin_style_top{
            margin-top:-50px!important;
        }

        .breakpage {
             page-break-before: always !important;
        }
       
        .st_color{
            background-color:#F2F740 !important;
        }
        .st_padding{
            padding:5px !important;
        }
        
        .box-width{
            width:220px!important;
        }
        .date_style{
            margin-top:10px !important;
        }
         .input_border{
            background-color:white !important;
        }
        .input_border_page_2{
            background-color:white !important;
        }
        .box_image{
            height:110px !important;
            margin-top:-90px !important;
            width:105px !important;
            margin-left:10px !important;
        }
        .font_color{
        color:blue !important;
    }

    }
    .date_style{
            margin-top:5px;
    }
    .box_image{
        height:90px;
        margin-top:-70px;
        width:80px;
        margin-left:60px;
        }
    .ul_li ul{
        list-style-type: none;
        float:left;
    }
    .ul_li ul li{
        float:left;
    }
    .box{
        list-style-type: none;
    }
    .font_tret{
        font-family: metalchrieng !important;
        font-size:13px !important;
    }
    .font_color{
        color:blue !important;
    }
    .fonts{
        font-family: KhmerOS_muollight !important;
        font-size:32px;
    }
    .foot_fonts{
        font-family: KhmerOS_muollight !important;
        font-size:25px;
    }

    .title{
        font-family: KhmerOS_muollight !important;
        font-size:25px;
        font-weight: normal !important;
        line-height : 50px !important;
    }
    .kh_os_font{
        font-family:KhmerOS_muol !important;
    }
    .st_padding{
            padding:10px;
           
        }
    .top{
        margin-top:18px !important;
    }
    .font_bokor{
        font-family: Bokor !important;
        font-size:16px;
        font-weight: 500 !important;
    }
    .input_border_page_2{
        padding:1px !important;
        margin-top:-10px !important;
        border:1px solid black;
        background-color:white;
        margin-right:5px;
        height:25px !important;
    }
    .input_border{
        padding:6px !important;
        margin-top:-10px !important;
        border:1px solid black;
        background-color:white;
        margin-right:5px;
    }
    .foot_date{
        background-color:white !important;
        width:590px !important;
        height:130px !important;
        margin:auto !important;
        margin-top:30px !important;
        border-style: ridge!important;
        border-width: 7px!important;
        border-color: coral!important;
    }
    .font_ariblk{
        font-family: Ariblk !important;
        font-size:22px;
    }
    
        @font-face {
            font-family: 'Ariblk';
            src: url('<?= $assets ?>fonts/ariblk.ttf') format('truetype');
        }
        @font-face {
            font-family: 'Bokor';
            src: url('<?= $assets ?>fonts/Bokor-Regular.ttf') format('truetype');
        }
        @font-face {
            font-family: 'KhmerOS_muollight';
            src: url('<?= $assets ?>fonts/KhmerOS_muol.ttf') format('truetype');
        }
        @font-face {
            font-family: 'KhmerOS_muol';
            src: url('<?= $assets ?>fonts/KhmerOS_muollight.ttf') format('truetype');
        }
        @font-face {
            font-family: 'metalchrieng';
            src: url('<?= $assets ?>fonts/KhmerOS_metalchrieng.ttf') format('truetype');
        }
</style>
<div class="modal-dialog main_content" style="width:800px !important;">
    <div class="modal-content st_padding">
        <div class="box-content st_color st_padding " style="background-color:#F2F740;">
            <div  class="st_padding text-center">
                <div class="row">
                    <div class="col-md-2" style="float:left;">
                        <div class="arg-logo-img">
                            <img class="" height="100" width="100" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>">
                            <p style="font-family:Impact;color:red !important;font-size:26px !important;"> PUC </p>
                        </div>
                    </div>

                    <div class="col-md-10">                        
                        <div class="col agr-space-txt">
                            <div class="font-receiptsize">
                                <span class="txt-bold font_color fonts">សាកលវិទ្យាល័យបញ្ញាជាតិ</span>
                                <p class="font_color font_ariblk">PANHA CHIET UNIVERSITY</p>
                                <p>
                                    <img style="width:100px;" src="<?= base_url() . 'assets/uploads/font_img.png'; ?>" alt="">
                                </p>
                                <p style="float:right;margin-top:-30px;width:220px;height:25px;border:1px solid white;background-color:white !important;border-radius:5px;padding-bottom:35px;box-shadow: 7px -5px 5px 0px rgba(0,0,0,0.50)!important;">
                                    <span style="font-family: KhmerOS_muollight;font-size:8px;">បញ្ជីទទួលពាក្យលេខៈ.............,,,,..........គ.ន/សបជ</span>
                                </p>
                                
                            </div>
                        </div>
                    </div>
                </div>
              
            
                <div class="row text-center">
                    <div class="col agr-space-txt">
                    ​ <span class="title font_color">ពាក្យសុំចុះឈ្មោះប្រឡង<br>ជ្រើសរើសអាហារូបករណ៍ថ្នាក់បរិញ្ញាបត្រ</span>​
                    </div>
                </div>
                <br>

                <div class="row text-left">

                    <div class="col-md-5 font_color font_bokor" style="float:left;">នាមត្រកូល នាមខ្លួន៖ អក្សរខ្មែរ និងអក្សរឡាតាំង</div>
                    <div class="col-md-3" style="float:left;margin-top:-29px;">
                        <div class="box-width" style="border:1px solid black;padding:5px 0;width:180px;background-color:white!important;">&nbsp;</div>
                        <div class="box-width" style="border:1px solid black;padding:5px 0;width:180px;background-color:white!important;">&nbsp;</div>
                    </div>
                    <div class="col-md-2" style="float:left;">
                        <span style="float:left;margin-right:10px;"class="font_color font_bokor">ភេទ</span>
                        <span style="float:left;border:1px solid black;padding:15px 0;width:40px;height:30px;margin-top:-10px;background-color:white!important;"></span>
                    </div>
                    <div class="col-md-2" style="float:left;">
                        <span style="float:left;margin-right:5px;"class="font_color font_bokor">សញ្ជជាតិ</span>
                        <span style="float:left;border:1px solid black;padding:15px 0;width:40px;height:30px;margin-top:-10px;background-color:white!important;"></span>
                    </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">ថ្ងៃ ខែ ឆ្នាំកំណើត</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="input_border" style="width:50px;">&nbsp;</li>
                            <li class="input_border" style="width:100px;">&nbsp;</li>
                            <li class="input_border" style="width:100px;">&nbsp;</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">ទីកន្លែងកំណើត</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="font_color font_bokor" style="width:30px;">ភូមិ</li>
                            <li class="input_border" style="width:210px;">&nbsp;</li>
                            <li class="input_border" style="width:210px;float:right;">&nbsp;</li>
                            <li class="font_color font_bokor" style="width:70px;float:right;">ឃុំ/សង្កាត់</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">&nbsp;</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">&nbsp;</li>
                            <li class="font_color font_bokor" style="width:100px;">ស្រុក/ខណ្ឌ/ក្រុង</li>
                            <li class="input_border" style="width:190px;">&nbsp;</li>
                            <li class="input_border" style="width:160px;float:right;">&nbsp;</li>
                            <li class="font_color font_bokor" style="width:90px;float:right;">ខេត្ត/រាជធានី</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">មកពីវិទ្យាល័យ</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="input_border" style="width:559px;float:right;">&nbsp;</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">លេខទូរស័ព្ទផ្ទាល់ខ្លួន</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="input_border" style="width:210px;">&nbsp;</li>
                            <li class="input_border" style="width:190px;float:right;">&nbsp;</li>
                            <li class="font_color font_bokor" style="width:150px;float:right;">លេខទូរស័ព្ទអាណាព្យាបាល</li>
                        </ul>
                   </div>
                </div>


                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:190px;">លេខទូរស័ព្ទនាយកសាលាបើស្គាល់</li>
                            <li class="input_border" style="width:509px;float:right;">&nbsp;</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">ជ្រើសរើសជំនាញ</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="input_border" style="width:210px;">&nbsp;</li>
                            <li class="input_border" style="width:210px;float:right;">&nbsp;</li>
                            <li class="font_color font_bokor" style="width:100px;float:right;">នៃមហាវិទ្យាល័យ</li>
                        </ul>
                   </div>
                </div>

                <div class="row text-left top">
                    <div class="col-md-12 ul_li">
                        <ul>
                            <li class="font_color font_bokor" style="width:120px;">សម័យប្រឡង</li>
                            <li style="width:50px;text-align:center;" class="font_color font_bokor">៖</li>
                            <li class="input_border" style="width:359px;"><span class="font_color font_bokor">ថ្ងៃទី..............ខែ......................ឆ្នាំ២០..........</span> </li>
                        </ul>
                   </div>
                </div>
        
                <div class="row text-center foot_date">
                     <h3 class="font_color foot_fonts" style="margin-top:20px;">ឆ្នាំសិក្សា ៖ ២០......... - ២០.........</h3>
                </div>

            </div>
            
            <div class="breakpage"></div><br><br>

            <div  class="st_padding text-center">
                <div class="row">
                    <div class="col-md-4" style="text-align:center;float:left;">
                        <div class="arg-logo-img" style="margin-top:-35px !important;">
                            <img class=""  width="50" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>">
                            <p style="font-family:Impact;color:red !important;font-size:12px !important;"> PUC </p>
                            <p class="font_color kh_os_font" style="font-size:17px !important;margin-top:-5px !important;">សាកលវិទ្យាល័យបញ្ញាជាតិ</p>
                        </div>
                    </div>

                    <div class="col-md-4" style="float:left;">                        
                        <div class="col agr-space-txt">
                            <div class="font-receiptsize">
                                <p class="font_color kh_os_font" style="font-size:17px !important;margin-top:35px;">សាលាកបត្រឯកត្តជន</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4"style="float:left;font-size:12px;line-height:8px !important;">
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខបញ្ជី</li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខបន្ទប់ </li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខតុ</li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="row text-center ul_li">
                    <ul style="margin-top:-10px !important;">
                        <li   class="kh_os_font font_color" style="font-size:17px !important;text-align:right;width:620px !important;margin-top:-8px !important;">ប្រឡងអាហារូបករណ៍ថ្នាក់បរិញ្ញាបត្រឆ្នាំទី.........ផែ្នក............................</li>
                        <li class="box_image" style="border:1px solid black !important;"></li>
                        <li style="border:2px solid blue!important;width:400px!important;margin-top:-3px !important;margin-left:170px !important;"></li>
                    </ul>
                </div>

                 <div class="row text-left top font_tret font_color" >
                    <div style="float:left !important;width:300px !important;">បាទ/នាងខ្ញុំឈ្មោះ “ អក្សរខ្មែរ និងអក្សរឡាតាំង “</div>
                    <div style="float:left !important;width:200px !important; margin-top:5px !important;">
                        <ul class="box" style="line-height : 10px !important;">
                            <li class="input_border_page_2" style="margin-top:-27px !important;padding:16px 0 !important;">&nbsp;</li>
                            <li class="input_border_page_2">&nbsp;</li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:100px !important;" class="ul_li">
                        <ul>
                            <li style="margin:0 5px !important;">ភេទ</li>
                            <li style="width:30px !important;height:30px !important;border:1px solid black;margin-top:-15px !important;background-color:white !important;"></li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:140px !important;" class="ul_li">
                        <ul>
                            <li style="margin:0 5px !important;">សញ្ជជាតិ</li>
                            <li style="width:30px !important;height:30px !important;border:1px solid black;margin-top:-15px !important;background-color:white !important;"></li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left  font_tret font_color date_style">
                    <div style="float:left !important;width:150px !important;">ថ្ងៃ ខែ ឆ្នាំកំណើត</div>
                    <div class="ul_li" style="float:left !important;width:200px !important;margin-top:5px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li class="input_border_page_2" style="width:70px !important;">&nbsp;</li>
                            <li class="input_border_page_2" style="width:70px !important;">&nbsp;</li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:400px !important;">
                        នៅភូមិ........................ឃុំ/សង្កាត់.................................................. 
                    </div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-bottom:16px !important;">
                    <div style="float:left !important;width:760px !important;margin-top:-7px !important;">ស្រុក/ខណ្ឌ/ក្រុង...........................ខេត្ត/រាជធានី................................................។ បច្ចុប្បន្នជា...................................................</div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-top:5px !important;">
                    <div style="float:left !important;width:150px !important;margin-top:-7px !important;">កំរិតវប្បធម៌ៈ សញ្ញាបត្រ</div>
                    <div class="ul_li" style="float:left !important;width:600px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:600px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                
                <div class="row text-left font_tret font_color" style="margin-top:7px !important;">
                    <div style="float:left !important;width:100px !important;margin-top:-8px !important;">មុខរបរសព្វថ្ងៃ</div>
                    <div class="ul_li" style="float:left !important;width:660px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:650px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-top:7px !important;">
                    <div style="float:left !important;width:90px !important;margin-top:-8px !important;">ឪពុកឈ្មោះ</div>
                    <div class="ul_li" style="float:left !important;width:665px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:150px !important;">&nbsp;</li>
                            <li style="width:40px !important;height:30px !important;margin-top:-8px !important;">អាយុ</li>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li style="width:55px !important;height:30px !important;margin-top:-8px !important;">មុខរបរ</li>
                            <li class="input_border_page_2" style="width:375px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color" >
                    <div style="float:left !important;width:90px !important;margin-top:-8px !important;">ម្តាយឈ្មោះ</div>
                    <div class="ul_li" style="float:left !important;width:665px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:150px !important;">&nbsp;</li>
                            <li style="width:40px !important;height:30px !important;margin-top:-8px !important;">អាយុ</li>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li style="width:55px !important;height:30px !important;margin-top:-8px !important;">មុខរបរ</li>
                            <li class="input_border_page_2" style="width:375px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color">
                    <div style="float:left !important;width:180px !important;margin-top:-8px !important;">បេក្ខជនមកពី (វិទ្យាល័យ)</div>
                    <div class="ul_li" style="float:left !important;width:575px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:570px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row font_color font_tret" style="line-height:9px !important;margin-top:-6px !important;">
                    <div style="width:50%;float:left;" class="text-left">
                        <p style="font-weight:bold !important;">អាសយដ្ឋានពិតប្រាកដសម្រាប់ទាក់ទងនៅភ្នំពេញ</p>
                        <p>ឈ្មោះ..................................ភេទ.........ផ្ទះលេខ.......... </p>
                        <p>ក្រុមទី.........ផ្លូវលេខ............ឃុំសង្កាត់.............................</p>
                        <p>ស្រុក/ខណ្ឌ/ក្រុង....................ខេត្ត/រាជធានី......................</p>
                        <p>លេខទូរស័ព្ទ.....................................................................</p>
                    </div>
                    <div class="" style="width:50%;float:left;" class="text-right">
                        <p>ធ្វើនៅ..............., ថ្ងៃទី.........ខែ..............ឆ្នាំ២០........</p>
                        <p style="font-weight:bold !important;">ហត្ថលេខា និងឈ្មោះសាមីខ្លួន</p>
                    </div>
                </div>

                <div class="row" style="margin-top:-20px !important;padding:18px 0 !important;">
                     <hr style="border:1px solid black !important;border-style: dashed !important;">
                </div>

                
                
                <!-- <div id="buttons" style="padding-top:10px;" class="no-print">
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
                </div> -->
            </div>
            <div  class="st_padding text-center">
                <div class="row">
                    <div class="col-md-4" style="text-align:center;float:left;">
                        <div class="arg-logo-img" style="margin-top:-35px !important;">
                            <img class=""  width="50" src="<?= base_url() . 'assets/uploads/logos/' . $biller->logo; ?>" alt="<?= $biller->company != '-' ? $biller->company : $biller->name; ?>">
                            <p style="font-family:Impact;color:red !important;font-size:12px !important;"> PUC </p>
                            <p class="font_color kh_os_font" style="font-size:17px !important;margin-top:-5px !important;">សាកលវិទ្យាល័យបញ្ញាជាតិ</p>
                        </div>
                    </div>

                    <div class="col-md-4" style="float:left;">                        
                        <div class="col agr-space-txt">
                            <div class="font-receiptsize">
                                <p class="font_color kh_os_font" style="font-size:17px !important;margin-top:35px;">សាលាកបត្រឯកត្តជន</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4"style="float:left;font-size:12px;line-height:8px !important;">
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខបញ្ជី</li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខបន្ទប់ </li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                        <div class="ul_li">
                            <ul>
                                <li style="width:70px!important;">លេខតុ</li>
                                <li>៖</li>
                                <li>......................</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="row text-center ul_li">
                    <ul style="margin-top:-10px !important;">
                        <li   class="kh_os_font font_color" style="font-size:17px !important;text-align:right;width:620px !important;margin-top:-8px !important;">ប្រឡងអាហារូបករណ៍ថ្នាក់បរិញ្ញាបត្រឆ្នាំទី.........ផែ្នក............................</li>
                        <li class="box_image" style="border:1px solid black !important;"></li>
                        <li style="border:2px solid blue!important;width:400px!important;margin-top:-3px !important;margin-left:170px !important;"></li>
                    </ul>
                </div>

                 <div class="row text-left top font_tret font_color" >
                    <div style="float:left !important;width:300px !important;">បាទ/នាងខ្ញុំឈ្មោះ “ អក្សរខ្មែរ និងអក្សរឡាតាំង “</div>
                    <div style="float:left !important;width:200px !important; margin-top:5px !important;">
                        <ul class="box" style="line-height : 10px !important;">
                            <li class="input_border_page_2" style="margin-top:-27px !important;padding:16px 0 !important;">&nbsp;</li>
                            <li class="input_border_page_2">&nbsp;</li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:100px !important;" class="ul_li">
                        <ul>
                            <li style="margin:0 5px !important;">ភេទ</li>
                            <li style="width:30px !important;height:30px !important;border:1px solid black;margin-top:-15px !important;background-color:white !important;"></li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:140px !important;" class="ul_li">
                        <ul>
                            <li style="margin:0 5px !important;">សញ្ជជាតិ</li>
                            <li style="width:30px !important;height:30px !important;border:1px solid black;margin-top:-15px !important;background-color:white !important;"></li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left  font_tret font_color date_style">
                    <div style="float:left !important;width:150px !important;">ថ្ងៃ ខែ ឆ្នាំកំណើត</div>
                    <div class="ul_li" style="float:left !important;width:200px !important;margin-top:5px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li class="input_border_page_2" style="width:70px !important;">&nbsp;</li>
                            <li class="input_border_page_2" style="width:70px !important;">&nbsp;</li>
                        </ul>
                    </div>
                    <div style="float:left !important;width:400px !important;">
                        នៅភូមិ........................ឃុំ/សង្កាត់.................................................. 
                    </div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-bottom:16px !important;">
                    <div style="float:left !important;width:760px !important;margin-top:-7px !important;">ស្រុក/ខណ្ឌ/ក្រុង...........................ខេត្ត/រាជធានី................................................។ បច្ចុប្បន្នជា...................................................</div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-top:5px !important;">
                    <div style="float:left !important;width:150px !important;margin-top:-7px !important;">កំរិតវប្បធម៌ៈ សញ្ញាបត្រ</div>
                    <div class="ul_li" style="float:left !important;width:600px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:600px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                
                <div class="row text-left font_tret font_color" style="margin-top:7px !important;">
                    <div style="float:left !important;width:100px !important;margin-top:-8px !important;">មុខរបរសព្វថ្ងៃ</div>
                    <div class="ul_li" style="float:left !important;width:660px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:650px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color" style="margin-top:7px !important;">
                    <div style="float:left !important;width:90px !important;margin-top:-8px !important;">ឪពុកឈ្មោះ</div>
                    <div class="ul_li" style="float:left !important;width:665px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:150px !important;">&nbsp;</li>
                            <li style="width:40px !important;height:30px !important;margin-top:-8px !important;">អាយុ</li>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li style="width:55px !important;height:30px !important;margin-top:-8px !important;">មុខរបរ</li>
                            <li class="input_border_page_2" style="width:375px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color" >
                    <div style="float:left !important;width:90px !important;margin-top:-8px !important;">ម្តាយឈ្មោះ</div>
                    <div class="ul_li" style="float:left !important;width:665px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:150px !important;">&nbsp;</li>
                            <li style="width:40px !important;height:30px !important;margin-top:-8px !important;">អាយុ</li>
                            <li class="input_border_page_2" style="width:30px !important;">&nbsp;</li>
                            <li style="width:55px !important;height:30px !important;margin-top:-8px !important;">មុខរបរ</li>
                            <li class="input_border_page_2" style="width:375px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row text-left font_tret font_color">
                    <div style="float:left !important;width:180px !important;margin-top:-8px !important;">បេក្ខជនមកពី (វិទ្យាល័យ)</div>
                    <div class="ul_li" style="float:left !important;width:575px !important;margin-top:-2px !important;">
                        <ul>
                            <li class="input_border_page_2" style="width:570px !important;">&nbsp;</li>
                        </ul>
                    </div>
                </div>

                <div class="row font_color font_tret" style="line-height:9px !important;margin-top:-6px !important;">
                    <div style="width:50%;float:left;" class="text-left">
                        <p style="font-weight:bold !important;">អាសយដ្ឋានពិតប្រាកដសម្រាប់ទាក់ទងនៅភ្នំពេញ</p>
                        <p>ឈ្មោះ..................................ភេទ.........ផ្ទះលេខ.......... </p>
                        <p>ក្រុមទី.........ផ្លូវលេខ............ឃុំសង្កាត់.............................</p>
                        <p>ស្រុក/ខណ្ឌ/ក្រុង....................ខេត្ត/រាជធានី......................</p>
                        <p>លេខទូរស័ព្ទ.....................................................................</p>
                    </div>
                    <div class="" style="width:50%;float:left;" class="text-right">
                        <p>ធ្វើនៅ..............., ថ្ងៃទី.........ខែ..............ឆ្នាំ២០........</p>
                        <p style="font-weight:bold !important;">ហត្ថលេខា និងឈ្មោះសាមីខ្លួន</p>
                    </div>
                </div>

                <!-- <div class="row" style="margin-top:-20px !important;">
                     <hr style="border:1px solid black !important;border-style: dashed !important;">
                </div> -->

                
                
                <div id="buttons" style="padding-top:10px;" class="no-print">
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
</div>


