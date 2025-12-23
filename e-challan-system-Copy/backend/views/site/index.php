<?php

/* @var $this yii\web\View */

use backend\modules\master\models\HeadOffices;
use backend\modules\master\models\ChallanList;
use common\models\User;

$this->title = 'E-Challan System';

$user_sum = User::find()->count();
$sum = HeadOffices::find()->count();
$challan_approved_sum = ChallanList::find()->where(['status' => 1])->count();
$challan_rejected_sum = ChallanList::find()->where(['status' => 2])->count();
$paid_sum = ChallanList::find()->where(['status' => 1])->andWhere(['payment_status' => 1])->all();
// print_r($paid_sum);
// die();
$unpaid_sum = ChallanList::find()->where(['status' => 1])->andWhere(['payment_status' => 0])->all();
$total_sum = ChallanList::find()->where(['status' => 1])->all();
$rejected_sum = ChallanList::find()->where(['status' => 2])->all();
$challan_sum = ChallanList::find()->count();

$paid_amt = 0;
$unpaid_amt = 0;
$total_amt = 0;
$rejected_amt = 0;

// foreach ($paid_sum as $key => $value) {
//     $paid_amt = $paid_amt + $value->price;    // code...
// }
// foreach ($unpaid_sum as $key => $val) {
//     $unpaid_amt = $unpaid_amt + $val->price;
// }
// foreach ($total_sum as $key => $total) {
//     $total_amt = $total_amt + $total->price;
//     // code...
// }
// foreach ($rejected_sum as $key => $i) {
//     $rejected_amt = $rejected_amt + $i->price;
//     // code...
// }


foreach ($paid_sum as $key => $value) {

    $s_array = 0;
    if($value!=''){ 
    $verified_payment= explode(',',$value->price);
    foreach($verified_payment as $s)
    { 
        $s_array = $s_array + $s;
    }
}

    $paid_amt = $paid_amt + $s_array;    // code...
}
foreach ($unpaid_sum as $key => $val) {


    $s_array = 0;
    if($val!=''){ 
    $verified_payment= explode(',',$val->price);
    foreach($verified_payment as $s)
    { 
        $s_array = $s_array + $s;
    }
}


    $unpaid_amt = $unpaid_amt + $s;
}
foreach ($total_sum as $key => $total) {

    $s_array = 0;
    if($total!=''){ 
    $verified_payment= explode(',',$total->price);
    foreach($verified_payment as $s)
    { 
        $s_array = $s_array + $s;
    }
}

    $total_amt = $total_amt + $s;
    // code...
}
foreach ($rejected_sum as $key => $i) {

    $s_array = 0;
    if($i!=''){ 
    $verified_payment= explode(',',$i->price);
    foreach($verified_payment as $s)
    { 
        $s_array = $s_array + $s;
    }
}


    $rejected_amt = $rejected_amt + $s;
    // code...
}

// $amount_details = array(
//     strval($rejected_amt),strval($rejected_amt),strval($rejected_amt),strval($rejected_amt)
// );
// print_r($amount_details);
// die();
// $amount_details[0] = 1;
// $amount_details[1] = 2;
// $amount_details[2] = $unpaid_amt;
// $amount_details[3] = $challan_rejected_sum;


$famount = number_format((float)$total_amt, 2, '.', '');
$fnum = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $famount);
$paidamount = number_format((float)$paid_amt, 2, '.', '');
$pnum = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $paidamount);
$unpaidamount = number_format((float)$unpaid_amt, 2, '.', '');
$unpaidnum = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $unpaidamount);
$rejectedamount = number_format((float)$rejected_amt, 2, '.', '');
$rejectednum = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $rejectedamount);

$dataPoints = array(
    array("label" => "Verified", "symbol" => "Verified", "y" => $challan_approved_count_all),
    array("label" => "Rejected", "symbol" => "Rejected", "y" => $challan_rejected_count_all),
    array("label" => "All", "symbol" => "All", "y" => $challan_count_all),

)
?>
<style type="text/css">
    .shadow-box {
        box-shadow: 0px 4px 12px 0px rgb(142 151 133);
    }



    .std1 {
        /*border: 2px solid black;*/
        background: linear-gradient(to right, #85CE36 50%, white 50%);
        background-size: 200% 100%;


        /*padding-top: 6px;*/
        padding-left: 18px;

        background-position: right bottom;
        transition: all .5s ease-out;
    }

    .std1:hover {
        color: white;
        background-position: left bottom;
    }
</style>


<section class="section" style="margin-bottom:0px;">
    <div class="row sameheight-container">


        <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-plus fa-lg" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 20px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-left:5px; margin-right: 20px;  padding-top: 17px; font-size: 1.1rem;">Total No. Users</h2>
                            <h2 class="h2class">sssss</h2>
                            <br> <br>
                            <div style="text-align: center; padding-left:75px; font-size: 1.1 rem; padding-bottom: 20px;"><strong><?php echo sprintf("%02d", $user_sum) ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 20px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-check-square-o fa-lg" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 10px; " aria-hidden="true"></i>
                            <h2 class="" style="padding-left:5px;  padding-top: 17px; font-size: 1.1rem;">Verified Challans</h2>
                            <h2 class="h2class">sssssssss</h2>
                            <br> <br>
                            <div style="text-align: center; padding-left:75px; font-size: 1.1 rem; padding-bottom: 20px;"><strong><?php echo sprintf("%02d", $challan_approved_sum) ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-ban fa-lg" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 20px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-top: 17px; font-size: 1.1rem;">Rejected Challans</h2>
                            <h2 class="h2class">sssss</h2>
                            <br> <br>
                            <div style="text-align: center; padding-left:75px; font-size: 1.1 rem; padding-bottom: 20px;"><strong><?php echo sprintf("%02d", $challan_rejected_sum) ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 20px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-list fa-lg" style="padding-top: 20px; padding-bottom: 19px; padding-left: 35px; padding-right: 20px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-left: 5px;  padding-top: 17px; font-size: 1.1rem;">Total Offences</h2>
                            <h2 class="h2class">sssss</h2>
                            <br> <br>
                            <div style="text-align: center; padding-left:75px; font-size: 1.1 rem; padding-bottom: 20px;"><strong><?php echo sprintf("%02d", $challan_sum) ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>



    </div>
</section>

<section class="section" style="margin-bottom:0px;">
    <div class="row sameheight-container">
        <div class="col col-12 col-sm-12 col-md-6 col-xl-6 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 20px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-money" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 20px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-top: 17px; font-size: 1.1rem;">Challan Amount</h2>
                            <br>
                            <div style="text-align: center; padding-left:55px; font-size: 1.1 rem; padding-top: 16px;"><i class="fa fa-inr" aria-hidden="true"></i><strong><?php echo $fnum ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

   <!--      <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 25px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-check" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 20px;" aria-hidden="true"></i>
                            <h2 class="" style=" margin-right: 20px;padding-top: 17px; font-size: 1.1rem;">Paid Amount</h2>

                            <br>
                            <div style="text-align: center; padding-left:55px; font-size: 1.1 rem; padding-bottom: 20px;"><i class="fa fa-inr" aria-hidden="true"></i><strong><?php echo $pnum ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div> -->
 <!--        <div class="col col-12 col-sm-12 col-md-6 col-xl-3 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 20px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-times" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 10px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-top: 17px; font-size: 1.1rem; text-align: center;">Pending Amount</h2>
                            <br>
                            <div style="text-align: center; padding-left:55px; font-size: 1.1 rem; padding-bottom: 20px;"><i class="fa fa-inr" aria-hidden="true"></i><strong><?php echo $unpaidnum ?></strong></div>
                        </div>

                    </div>

                </div>

            </div>

        </div> -->
        <div class="col col-12 col-sm-12 col-md-6 col-xl-6 stats-col">

            <div class="card sameheight-item shadow-box std1" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
                <div class="card-header-sm" style="border-radius: 20px; padding-top: 8px; padding-right: 20px;">
                    <div class="header-block">
                        <div class="row"> <i class="fa fa-ban fa-lg" style="padding-top: 20px; padding-bottom: 19px; padding-left: 20px; padding-right: 10px;" aria-hidden="true"></i>
                            <h2 class="" style="padding-top: 17px; font-size: 1.1rem; ">Rejected Amount</h2>
                            <br>
                            <div style="text-align: center; padding-left:55px; font-size: 1.1 rem; padding-top: 16px;"><i class="fa fa-inr" aria-hidden="true"></i><strong><?php echo $rejectednum ?></strong></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



    </div>
</section>



<section class="section">
    <div class="row sameheight-container">
        <div class="col col-12 col-sm-12 col-md-6 col-xl-5 stats-col">
            <div class="card sameheight-item stats shadow-box" data-exclude="xs" style="border-radius: 5px;">
                <div class="card-block">
                    <div class="title-block">
                        <h4 class="title"> Offences Details</h4>

                    </div>
                    <div class="row row-sm stats-container" style="text-align:center;">
                        <div class="dashboard-sales-breakdown-chart" id="dashboard-sales-breakdown-chart" style="height: 300px; width: 100%;"></div>
                    </div>


                </div>
            </div>

        </div>
        <div class="col col-12 col-sm-12 col-md-6 col-xl-7 stats-col">
            <div class="card sameheight-item shadow-box" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">

                <div class="card-block">

                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active fade show" id="visits">

                            <h4 class="title"> No Of Head Offices </h4>
                            <div>
                                <canvas id="linegraph" style="width: 100%; "></canvas>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section map-tasks">
    <div class="row sameheight-container">

        <div class="col-md-12">
            <div class="card shadow-box" style="border-radius: 5px;">
                <div class="card-block">
                    <div class="card-title-block">
                        <h3 class="title"> Offences Details On Monthly Basic </h3>
                    </div>
                    <section class="example">
                        <div id="morris-bar-chart" style="width: 100%; height: 300px;"></div>
                    </section>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="section map-tasks">
    <div class="row sameheight-container">

        <div class="col col-12 col-sm-12 col-md-12 col-xl-12 stats-col">
            <div class="card shadow-box" style="border-radius: 5px;">
                <div class="card-block">
                    <div class="card-title-block">
                        <h3 class="title"> Offences Details On Weekly Basic </h3>
                    </div>
                    <section class="example">
                        <div id="morris-line-chart" style="width: 100%; height: 400px;"></div>
                    </section>
                </div>
            </div>
        </div>
  <!--       <div class="col col-12 col-sm-12 col-md-6 col-xl-6 stats-col">



            <div class="card shadow-box" style="border-radius: 5px;">
                <div class="card-block">
                    <div class="card-title-block">
                        <h3 class="title"> Payment Details </h3>
                    </div>
                    <section class="example">
                        <canvas id="ownChart" style="width: 100%; height:333px"></canvas>
                    </section>
                </div>
            </div>
        </div> -->


        <!--    <div class="card sameheight-item  shadow-box" data-exclude="xs" style="border-radius: 5px; height: 400px !important;">
                <div class="card-block">
                    <div class="title-block">
                        <h4 class="title"> Payment Details</h4>
                        
                    </div>
                    <div class="row row-sm stats-container" >
                       
                    </div>


                </div>
            </div> -->

    </div>

    </div>
</section>




<section class="section">
    <div class="row sameheight-container">

        <!--   <div class="col col-12 col-sm-12 col-md-6 col-xl-7 stats-col">
            <div class="card sameheight-item shadow-box" data-exclude="xs" id="dashboard-history" style="border-radius: 5px;">
               
                <div class="card-block">

                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active fade show" id="visits">
                            <h4 class="title"> Payment Details Month Wise </h4>
                            <canvas id="line" style="width: 100%; height: 400px;"></canvas>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div> -->
</section>
<?php ob_start(); ?>

<script type="text/javascript">
    $(document).ready(function() {
        var months = new Array("Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
        let mon = new Date().getMonth() + 1;
        for (var i = 0; i < mon; i++) {
            months.push(months.shift());
        }
        var chart = {

            labels: months,
            datasets: [{
                label: "No Head Offices",
                backgroundColor: "#9999CC",
                data: <?= $clientcount ?>
            }, ]
        };

        var linectx = document.getElementById('linegraph');
        window.myLine = new Chart(linectx, {
            type: 'line',
            data: chart,
            options: {
                responsive: true,
                legend: {
                    display: false,
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                }

            }
        });

        //Offence Details On Monthly Basic

        var verified = <?php print_r($challan_approved_list) ?>;
        var rejected = <?php print_r($challan_rejected_list) ?>;
        var allchallan = <?php print_r($challan_count) ?>;
        var month = new Array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
        for (var i = 0; i < mon; i++) {
            month.push(month.shift());
        }
        var verified_offences = [{
                y: month[0],
                a: parseFloat(verified[0]),
                b: parseFloat(rejected[0]),
                c: parseFloat(allchallan[0])
            },
            {
                y: month[1],
                a: parseFloat(verified[1]),
                b: parseFloat(rejected[1]),
                c: parseFloat(allchallan[1])
            },
            {
                y: month[2],
                a: parseFloat(verified[2]),
                b: parseFloat(rejected[2]),
                c: parseFloat(allchallan[2])
            },
            {
                y: month[3],
                a: parseFloat(verified[3]),
                b: parseFloat(rejected[3]),
                c: parseFloat(allchallan[3])
            },
            {
                y: month[4],
                a: parseFloat(verified[4]),
                b: parseFloat(rejected[4]),
                c: parseFloat(allchallan[4])
            },
            {
                y: month[5],
                a: parseFloat(verified[5]),
                b: parseFloat(rejected[5]),
                c: parseFloat(allchallan[5])
            },
            {
                y: month[6],
                a: parseFloat(verified[6]),
                b: parseFloat(rejected[6]),
                c: parseFloat(allchallan[6])
            },
            {
                y: month[7],
                a: parseFloat(verified[7]),
                b: parseFloat(rejected[7]),
                c: parseFloat(allchallan[7])
            },
            {
                y: month[8],
                a: parseFloat(verified[8]),
                b: parseFloat(rejected[8]),
                c: parseFloat(allchallan[8])
            },
            {
                y: month[9],
                a: parseFloat(verified[9]),
                b: parseFloat(rejected[9]),
                c: parseFloat(allchallan[9])
            },
            {
                y: month[10],
                a: parseFloat(verified[10]),
                b: parseFloat(rejected[10]),
                c: parseFloat(allchallan[10])
            },
            {
                y: month[11],
                a: parseFloat(verified[11]),
                b: parseFloat(rejected[11]),
                c: parseFloat(allchallan[11])
            },

        ];

        $("#morris-bar-chart").empty(),
            Morris.Bar({
                element: "morris-bar-chart",
                data: verified_offences,
                xkey: "y",
                ykeys: ["a", "b", "c"],
                labels: ["Offence Verified", "Offence Rejected", "Offence Total"],
                hideHover: "auto",
                // resize:!0,
                barColors: ['#33CCCC', '#9999CC', '#FF99CC']
            })


        //Offence Details

        var e = $("#dashboard-sales-breakdown-chart");
        if (!e.length) return !1;

        function o() {
            e.empty(), Morris.Donut({
                element: "dashboard-sales-breakdown-chart",
                data: [{
                    label: "Offences Verified",
                    value: <?= $challan_approved_count_all ?>
                }, {
                    label: "Offences Rejected",
                    value: <?= $challan_rejected_count_all ?>
                }, {
                    label: "Total Offences",
                    value: <?= $challan_count_all ?>
                }],
                resize: !0,
                colors: ['#33CCCC', '#9999CC', '#FF99CC']
            }), setSameHeights(e.closest(".sameheight-container"))
        }
        o(), $(document).on("themechange", function() {
            o()
        })

        //Offence Details On Weekly Basic

        var days = new Array("Mon", "Tues", "Wed", "Thurs", "Fri", "Sat", "Sun");
        let d = new Date().getDay();
        for (var i = 0; i < d; i++) {
            days.push(days.shift());
        }

        var verified_count = <?php print_r($verified_count) ?>;
        var rejected_count = <?php print_r($rejected_count) ?>;
        var challan_ct = <?php print_r($challan_ct) ?>;
        var weekly_offences = [{
                day: days[0],
                a: parseFloat(verified_count[0]),
                b: parseFloat(rejected_count[0]),
                c: parseFloat(challan_ct[0])
            },
            {
                day: days[1],
                a: parseFloat(verified_count[1]),
                b: parseFloat(rejected_count[1]),
                c: parseFloat(challan_ct[1])
            },
            {
                day: days[2],
                a: parseFloat(verified_count[2]),
                b: parseFloat(rejected_count[2]),
                c: parseFloat(challan_ct[2])
            },
            {
                day: days[3],
                a: parseFloat(verified_count[3]),
                b: parseFloat(rejected_count[3]),
                c: parseFloat(challan_ct[3])
            },
            {
                day: days[4],
                a: parseFloat(verified_count[4]),
                b: parseFloat(rejected_count[4]),
                c: parseFloat(challan_ct[4])
            },
            {
                day: days[5],
                a: parseFloat(verified_count[5]),
                b: parseFloat(rejected_count[5]),
                c: parseFloat(challan_ct[5])
            },
            {
                day: days[6],
                a: parseFloat(verified_count[6]),
                b: parseFloat(rejected_count[6]),
                c: parseFloat(challan_ct[6])
            },
        ];


        $("#morris-line-chart").empty();
        Morris.Line({
            element: "morris-line-chart",
            parseTime: false,
            data: weekly_offences,
            xkey: 'day',
            ykeys: ["a", "b", "c"],
            labels: ["Offence Verified", "Offence Rejected", "Total Offence"],
            hideHover: "auto",
            resize: !0,
            lineColors: ['#33CCCC', '#9999CC', '#FF99CC']
        });


     

        // var ctx = document.getElementById('ownChart').getContext('2d');
        // var myChart = new Chart(ctx, {
        //     type: 'doughnut',
        //     data: {
        //         labels: ['Total Challan Amount', 'Paid Payment',
        //             'UnPaid Amount',
        //             'Rejected Amount'
        //         ],
        //         datasets: [{
        //             data: allamount,
        //             backgroundColor: [
        //                 'rgba(255, 99, 132)',
        //                 'rgba(54, 162, 235)',
        //                 'rgba(255, 199, 132)',
        //                 'rgba(275, 192, 192)',

        //             ],
        //             borderColor: [
        //                 'rgba(255, 99, 132, 1)',
        //                 'rgba(54, 162, 235, 1)',
        //                 'rgba(0, 206, 86, 1)',
        //                 'rgba(75, 192, 192, 1)',

        //             ],
        //             borderWidth: 1
        //         }]
        //     },
        //     options: {

        //     }
        // });
         $('.summary').hide();

    })
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean())) ?>