<!DOCTYPE html><!-- saved from url=(0053)http://qiang6-www.baomiche.com/#/PasswordDetailMobeil -->
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customDash.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<style .circle-color-8>
    div::before {
        background-color: #ccc;
    }

    .form-buttom {
        background-color: #212529 !important;
        box-shadow: -1px 5px 15px 0 #8f770b;
    }

    #app {

        background-size: cover;
        background-repeat: no-repeat;
        min-height: 100vh;
        background-size: 100% 100%;
    }

    .bink_card_ul li input[data-v-61ea9512] {
        float: left;
        width: 6rem;
        font-size: .373333rem;
        line-height: 1.173333rem;
        color: #666;
        background: #d9d9d9;
    }
</style>
</head>

<body style="font-size: 12px;">
    <div id="app">
        <div data-v-61ea9512="" class="main" style="background:#333;">
            <div data-v-cc2885a2="" class="header" style="background: ##212529;color:#fff !important">
                <div class="left_btn" onclick="window.history.back(-1)"><svg t="1642829894063" class="icon"
                        viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2126" width="20"
                        height="20" style="margin-top: 10px;">
                        <path
                            d="M532.526499 904.817574L139.506311 511.797385 532.526499 118.777197c12.258185-12.258185 12.432147-32.892131-0.187265-45.51052-12.707416-12.707416-32.995485-12.703323-45.511543-0.187265L75.166957 484.739123c-7.120165 7.120165-10.163477 17.065677-8.990768 26.624381-1.500167 9.755178 1.5104 20.010753 8.990768 27.491121l411.660734 411.660734c12.258185 12.258185 32.892131 12.432147 45.511543-0.187265 12.707416-12.707416 12.7023-32.995485 0.187265-45.51052z"
                            p-id="2127" fill="#ffffff"></path>
                    </svg></div>
                <div class="Maintitle">
                    <h3 style="font-size: medium;padding-top: 21px;margin-left:30px;">Change Transaction password
                    </h3>
                </div>
                <div class="right_btn"></div>
            </div>
            <form action="userProfileAuthProcess" method="POST">
                <div data-v-61ea9512="" class="bink_card" style="padding: 10px 20px;    margin-top: 50px;">
                    <h3 data-v-61ea9512="" style="">Please enter your new Trn password</h3>
                    <ul data-v-61ea9512="" class="bink_card_ul" style="background: #3FD8C4;">
                        <li data-v-61ea9512="" style="">
                            <h4 data-v-61ea9512="" style="width: 100%;">Old Trn password:</h4>
                            <input type="password" data-v-61ea9512="" class="form-control" name="password"
                                id="Trnpassword" placeholder="Current Transaction Password">
                            <input type="hidden" name="memberId" value="<?= $memberId ?>">
                        </li>
                        <li data-v-61ea9512="" style="">
                            <h4 data-v-61ea9512="" style="width: 100%;">New login Trn password:</h4> <input
                                type="password" data-v-61ea9512="" class="form-control" id="TrnPassword1"
                                placeholder="Enter Trn New Password"
                                onkeyup="matchPassword('trnPassword','confirmTrnPassword','trnPwdErrorMsg','trnJoin')"
                                name="password1">
                        </li>
                        <li data-v-61ea9512="" style="">
                            <h4 data-v-61ea9512="" style="width: 100%;">Confirm new Trn password:</h4><input
                                type="password" class="form-control" id="confirmTrnPassword" data-v-61ea9512=""
                                placeholder="Retype Transaction Password"
                                onkeyup="matchPassword('trnPassword','confirmTrnPassword','trnPwdErrorMsg','trnJoin')"
                                name="password2">
                        </li>
                        <!--             <li data-v-61ea9512="" style="">--><!--                <h4 data-v-61ea9512="" style="width: 100%;">OTP:</h4>--><!--                <input data-v-61ea9512="" name="verify" type="text" placeholder="" style="">--><!--                <span data-v-79134734="" class="eye get-code fa" id="get-code"  style="width: 60px;--><!--height: 40px;--><!--background: rgb(236,0,34);--><!--color: #fff;--><!--border-radius: 0.5rem;--><!--text-align: left;--><!--font-size: 0.1rem;--><!--position: absolute;--><!--/* margin-left: 16rem; */--><!--text-align: center;--><!--position: absolute;--><!--right: 40px;--><!--margin-top: 40px;--><!--line-height: 40px;">get code</span>--><!--            </li>-->
                    </ul>

                    <!-- <li data-v-61ea9512="" style="">
                     
                     <label for="bankname">Email Verification OTP *</label>
                     <input placeholder="Verification OTP Code" name="emailOtp" required="required" type="text" class="form-control">
             
                     </li>
                     <li data-v-61ea9512="" style="">
                       <button style="margin-top:33px;padding:6px 20px 10px 20px; white-space: nowrap ;background-color: #212529;
    border-color: #b8a008;" type="button" class="btn btn-info" id="emailBtn">
                           <div class="v-btn__content" onclick="changeTrnPasswordOtp('<?= $userId ?>')">Send OTP <span id="count" style="visibility:hidden;">00 S</span></div>
                       </button>
                     </li> -->

                </div><button data-v-61ea9512="" class="form-buttom" name="changeTrn"
                    id="loginJoin">Confirm</button><button data-v-61ea9512="" style="display: none;">Confirm
                    modification</button>
            </form>
        </div>
    </div>
    <script type="application/javascript">
        $(function () {
            var flag = true;
            var countdown = 60;
            function check_phone() {

                // var myreg=/^([0-9|A-Z|a-z]|[\u4E00-\u9FA5\uF900-\uFA2D])$/;
                // if (!myreg.test($("input[name=user_name]").val())) {
                //     $(document).dialog({infoText: 'Please enter the username incorrectly, 2-12 letters or numbers are required'});
                //     return false;
                // }
                if ($("input[name=mobile]").val() == '') {
                    $(document).dialog({ infoText: 'Phone number' });
                    return false;
                }
                // var myreg=/^[1][3,4,5,6,7,8,9][0-9]{9}$/;
                // if (!myreg.test($("input[name=tel]").val())) {
                //     $(document).dialog({infoText: 'Phone number input error'});
                //     return false;
                // }
                return true;
            }
            function time_down(obj) {
                if (countdown == 0) {
                    flag = true;
                    obj.text("OTP");
                    countdown = 60;
                    return;
                } else {
                    flag = false;
                    obj.text(countdown + "s");
                    countdown--;
                }
                setTimeout(function () { time_down(obj) }, 1000);
            }

            $("#get-code").on('click', function () {
                if (check_phone() && flag) {
                    $.ajax({
                        url: '/index/send/code2',
                        data: { 'mobile': 8445092275, 'type': 2 },
                        type: 'POST',
                        success: function (data) {
                            res = JSON.parse(data);
                            console.log(res.message);
                            if (res.code == 0) {

                                $(document).dialog({ infoText: res.info });

                            } else {
                                $(document).dialog({ infoText: res.message });
                                time_down($(".fa"));
                            }
                        }
                    });
                }
            })

            function check() {
                if ($("input[name=old_pwd]").val() == '' || $("input[name=new_pwd]").val() == '') {
                    $(document).dialog({ infoText: 'Login password' });
                    return false;
                }
                if ($("input[name=new_pwd]").val() !== $("input[name=password_confirm]").val()) {
                    $(document).dialog({ infoText: 'The two passwords entered are inconsistent' });
                    return false;
                }
                return true;
            }

            $(".form-buttom").on('click', function () {
                if (check()) {
                    $.ajax({
                        url: '/index/ctrl/set_pwd',
                        data: $("#forgetpwd-form").serialize(),
                        type: 'POST',
                        beforeSend: function () {
                            loading = $(document).dialog({
                                type: 'notice',
                                infoIcon: '/static_new/img/loading.gif',
                                infoText: 'Loading',
                                autoClose: 0
                            });
                        },
                        success: function (data) {
                            if (data.code == 0) {
                                $(document).dialog({ infoText: data.info });
                                setTimeout(function () {
                                    window.location.href = '/index/ctrl/set';
                                }, 2000);
                            } else {
                                loading.close();
                                $(document).dialog({ infoText: data.info });
                            }
                        }
                    });
                }
                return false;
            })
        })
    </script>
    <?php require('Include/Footer.php'); ?>
</body>

</html>