<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customDash.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<script>
    layui.use('carousel', function() {
        var carousel = layui.carousel;
        //建造实例
        carousel.render({
            elem: '#test1',
            width: '100%' //设置容器宽度
                ,
            arrow: 'always' //始终显示箭头
                ,
            height: '245px',
            //,anim: 'updown' //切换动画方式
        });
    });

    //注意：选项卡 依赖 element 模块，否则无法进行功能性操作
    layui.use('element', function() {
        var element = layui.element;

        //…
    });
</script>
<style>
    .b1n {
        background-color: white;
        padding: 15px;
        border-radius: 10px;
        color: black;
        font-weight: bold;
        padding-left: 50px;
        padding-right: 50px;
        font-size: larger;
    }

    .popup {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0px;
        top: 0px;
        width: 100%;
        height: 100%;
        overflow: auto;
        /* background-color: rgba(0,0,0,0.5); */
        border-radius: 20px;
    }

    .popup p {
        margin: 15% auto;
        text-align: center;
        font-size: 30px;
        color: white;
    }

    .popup a {
        color: white;
        text-decoration: none;
    }

    @media only screen and (max-width: 600px) {
        .light {
            margin-top: -5px !important;

        }

        .a55 {
            margin-top: 190px !important;
            line-height: 40px !important;
        }
    }
</style>
<?php
$queryTodayCash = mysqli_query($con, "SELECT SUM(incomeGenerate) FROM meddolic_user_cashback_income_details WHERE memberId='$memberId' AND status=1 AND CAST(dateTime AS date)='$todayDate'");
$valTodayCash = mysqli_fetch_array($queryTodayCash);
$todayCashback = $valTodayCash[0];
$queryRoi = mysqli_query($con, "SELECT SUM(incomeGenerate) FROM meddolic_user_cashback_income_details WHERE memberId='$memberId' ");
$valRoi = mysqli_fetch_array($queryRoi);
$roiIncome = $valRoi[0];

?>

<body>
    <div id="app">
        <div data-v-eebac136="" class="main" style="background: #edeaea">
            <div class="" id="test1">
                <div carousel-item>

                    <div style="background-image: ; 
    width: 100%;
    min-height: 100vh;
    font-size: .28rem;
    background-color: #1b202d;
    background-image:url('assets/images/home_bg.ba53f247.png') ;
    background-size: 100%;
    display: flex;
    justify-content: space-between;
    flex-direction: column;
    overflow: auto; ">
                        <div style="width:100%;display: flex; align-items: center;justify-content: center;">
                            <a href="Order" style="color:#fff;font-size: 0.4rem;display: flex; align-items: center;justify-content: center;margin-left: 19%;padding-top: 10px;text-decoration: none;">My Withdrawal</a>
                            <a href="Mystaking" style="font-size: 11px;margin-left: 12px;color:grey; text-decoration: none;">My Withdrawal</a>
                        </div>
                        <span style="position: absolute;color: #fff;margin: 75px;margin-top: 115px;">Your Income Wallet Balance</span>
                        <span style="    position: absolute;color: #e3c108;margin: 118px;font-size: 0.3rem;    margin-top: 150px;"><?= $incomeWallet ?> USDT</span>
                    </div>


                </div>
            </div>
            <div class="main_list" style="margin:0px !important;">
                <div class="container">

                    <div id="myCarousel" class="carousel slide" data-ride="carousel" style="height:70px;background:#fff;">

                        <div class="carousel-inner">
                            <div class="market_contentcard mt-10 mb-20">
                                <div class="flex flex-a-c flex-j-b" style="display: flex;justify-content: space-between;">
                                    <span class="font-sm text-color-secondary" style="color: #83848c; color: #fff;font-size: .36rem;font-weight: 500;   font-size: .30rem; "><?= isset($todayCashback) ? $todayCashback : '0.00'; ?> USDT</span>
                                    <span class="" style="font-size: .24rem;color: #fff;position:relative;font-size: .30rem;"><?= isset($roiIncome) ? $roiIncome : '0.00'; ?> USD</span>
                                </div>
                                <div class="flex flex-a-c flex-j-b pt-20" style="display: flex;justify-content: space-between;    padding-top: 0.2rem;">
                                    <span class="font-sm text-color-secondary" style="  color: #83848c; font-size: 12px; ">Today Income </span>
                                    <span class="" style="font-size: 12px;color: #83848c;position:relative;">Total ROI</span>
                                </div>
                                <div class="flex flex-a-c flex-j-b pt-12" style="display: flex;justify-content: space-between;padding-top: 0.2rem;">


                                </div>
                            </div>

                        </div>


                    </div>
                </div>
            </div>

            <div class="market_content">




                <div class="" style="display:flex;align-item:center; justify-content: space-between;    padding: 8px;">
                    <span style=" color: #363853; font-weight: 500;">My Withdrawal</span>
                    <span></span>
                </div>
                <div class="container-fluid" style="padding:0px !important;">
                    <div class="swiper-slide fdas">
                        <div class="card job-post fgm">
                            <div class="card-body hud" style="padding:10px">
                                <div class="card-info">
                                    <div class="table-responsive">
                                        <table id="basicTable1" class="table table-bordered table-custom table-hover ">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>UserId</th>
                                                    <th>Withdraw Amount</th>
                                                    <th>Charge</th>
                                                    <th>Net Amount</th>
                                                    <th>OrderId</th>
                                                    <th>Currency</th>
                                                    <th>Wallet Address</th>
                                                    <th>Date</th>
                                                    <th>Withdraw Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $count = 0;
                                                $queryWithdraw = mysqli_query($con, "SELECT a.*,b.user_id,c.walletAddress,d.currencyName FROM meddolic_user_wallet_withdrawal_crypto a, meddolic_user_details b, meddolic_user_wallet_address_details c, meddolic_config_currency_list d WHERE a.member_id='$memberId' AND a.member_id=b.member_id AND a.paymentId=c.payment_id AND c.currency_id=d.currency_id  ORDER BY a.date_time DESC");
                                                while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                                                    $count++; ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($count) ?></td>
                                                        <td><?= htmlspecialchars($valWithdraw['user_id']) ?></td>
                                                        <td><span class='badge badge-danger'><?= htmlspecialchars($valWithdraw['amount']) ?> $</span></td>
                                                        <td><span class='badge badge-danger'><?= htmlspecialchars($valWithdraw['withdrawCharge']) ?> $</span></td>
                                                        <td><span class='badge badge-success'><?= htmlspecialchars($valWithdraw['netAmount']) ?> $</span></td>
                                                        <td><?= htmlspecialchars($valWithdraw['orderid']) ?></td>
                                                        <td><?= htmlspecialchars($valWithdraw['currencyName']) ?></td>
                                                        <td><?= htmlspecialchars($valWithdraw['walletAddress']) ?></td>
                                                        <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valWithdraw['date_time']))) ?></td>
                                                        <td><?php if (htmlspecialchars($valWithdraw['released']) == 0) echo "<span class='badge badge-primary'>PROCESSING</span>";
                                                            else if (htmlspecialchars($valWithdraw['released']) == 1) echo "<span class='badge badge-success'>RELEASED</span>";
                                                            else if (htmlspecialchars($valWithdraw['released']) == 2) echo "<span class='badge badge-danger'>REJECTED</span>";
                                                            else if (htmlspecialchars($valWithdraw['released']) == 3) echo "<span class='badge badge-danger'>PENDING</span>";
                                                            else if (htmlspecialchars($valWithdraw['released']) == 4) echo "<span class='badge badge-warning'>PROCESSING</span>"; ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>
    </div>
    </div>
    </div>

    <?php require_once('Include/FooterMenu.php'); ?>
    <?php require_once('Include/Footer.php'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <script>
        const button = document.getElementById("myButton");
        const popup = document.getElementById("myPopup");
        const closeButton = document.getElementById("closeButton");

        button.addEventListener("click", function() {
            popup.style.display = "block";
        });

        closeButton.addEventListener("click", function() {
            popup.style.display = "none";
        });

        window.addEventListener('load', function() {
            popup.style.display = "block";
        });
    </script>
    <script>
        function buyNormalPackage(packageId, memberId) {
            if (confirm('Are you sure you want to Confirm Purchase?')) {
                $.ajax({
                    type: "POST",
                    url: 'startInvestmentAuth',
                    data: {
                        memberId: memberId,
                        packageId: packageId
                    },
                    cache: false,
                    success: function(entryFinal) {
                        var regJson = jQuery.parseJSON(entryFinal);
                        if (regJson.isResponse == 1) {
                            alert(regJson.returnMsg);
                            location.reload();
                        } else if (regJson.isResponse == 0) {
                            alert(regJson.returnMsg);
                            location.reload();
                        }
                    }
                });
            }
        }

        function buyVipPackage(packageId, memberId) {
            if (confirm('Are you sure you want to Confirm Purchase?')) {
                $.ajax({
                    type: "POST",
                    url: 'startInvestmentAuth',
                    data: {
                        memberId: memberId,
                        packageId: packageId
                    },
                    cache: false,
                    success: function(entryFinal) {
                        var regJson = jQuery.parseJSON(entryFinal);
                        if (regJson.isResponse == 1) {
                            alert(regJson.returnMsg);
                            location.reload();
                        } else if (regJson.isResponse == 0) {
                            alert(regJson.returnMsg);
                            location.reload();
                        }
                    }
                });
            }
        }
        var speed = 100;
        var app = document.getElementById('middle');
        var slide1 = document.getElementById('slide1');
        var slide2 = document.getElementById('slide2');
        slide2.innerHTML = slide1.innerHTML;
        var timer, timeout;

        function marqueeMethods() {
            clearTimeout(timeout)
            if (slide2.offsetTop - app.scrollTop <= 0) {
                app.scrollTop = app.scrollTop - slide1.offsetHeight;
            } else {
                app.scrollTop++;
                if (app.scrollTop % ($('#slide1 li').eq(0).height()) == 0) {
                    clearTimeout(timeout);
                    clearInterval(timer);
                    timeout = setTimeout(function() {
                        app.scrollTop++;
                        return timer = setInterval(marqueeMethods, speed);
                    }, 2000);
                }
            }
        }
        timer = setInterval(marqueeMethods, speed);
    </script>
</body>

</html>