<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<!-- <link href="assets\css\customDash.css" rel="stylesheet"> -->
<link href="assets\css\new.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
    <div id="app" style="background: #333;">
        <div data-v-5a05e7201="" class="main">
            <div class="header" style="background:#212529;">
                <div class="goback" style="color: #fff!important">
                    <span onclick="window.location.href=`Profile`" class="icon iconfont icon-fanhui"
                        style=" font-size: 14px;">
                    </span>
                    <a href="Fund" style="color: #fff!important"></a>
                </div>
                <p style="color: #fff!important">Change Login Password</p>
            </div>

            <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm" style="width: 100%">
                        <div class="card-body hud" style="padding: 0.2rem 0.2rem;    background: #333;">
                            <div class="card-info">
                                <div class="row">

                                    <form action="userProfileAuthProcess" method="POST">
                                        <div class="box">
                                            <div role="form" class="form-element">
                                                <div class="box-body">
                                                    <div class="form-group">

                                                        <label for="inputPassword4">Old login
                                                            password *</label>

                                                        <input type="password" class="form-control" data-v-61ea9512=""
                                                            name="password" id="password"
                                                            placeholder="Current Login Password" style="">
                                                        <input type="hidden" name="memberId" value="<?= $memberId ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="inputPassword4"></label> New login password *
                                                        </label>
                                                        <input type="password" data-v-61ea9512="" class="form-control"
                                                            id="password1" placeholder="Enter Password"
                                                            onkeyup="matchPassword('loginPassword','confirmLoginPassword','loginPasswordErrorMsg','loginJoin')"
                                                            name="password1">
                                                    </div>
                                                    <div class="form-group">
                                                        <h4 data-v-61ea9512="" style="width: 100%;">Confirm new
                                                            password:
                                                        </h4>
                                                        <input type="password" data-v-61ea9512="" class="form-control"
                                                            id="confirmLoginPassword" placeholder="Confirm Password"
                                                            onkeyup="matchPassword('loginPassword','confirmLoginPassword','loginPasswordErrorMsg','loginJoin')"
                                                            name="password2">
                                                    </div>
                                                    <div class="justify-content-center">

                                                        <div class="form-group col-12">
                                                            <label for="bankname">Email Verification OTP *</label>
                                                            <input placeholder="Verification OTP Code" name="emailOtp"
                                                                required="required" type="text" class="form-control">
                                                        </div>
                                                        <div class="form-group col-12">
                                                            <button style="padding:6px 20px 10px 20px; white-space: nowrap ;background-color: #212529;
                                                            border-color: #b8a008;" type="button" class="btn btn-info"
                                                                id="emailBtn">
                                                                <div class="v-btn__content"
                                                                    onclick="changePasswordOtp('<?= $userId ?>')">
                                                                    Send
                                                                    OTP
                                                                    <span id="count" style="visibility:hidden;">00
                                                                        S</span>
                                                                </div>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    </ul>
                                                    <div class="box-footer" style="text-align: center;">
                                                        <div class="col-3 " style="display: contents;">
                                                            <button type="submit" name="changeLogin"
                                                                class="btn btn-block btn-primary"
                                                                style="color: #fff;background-color: #212529;border-color: #f6de05f2;">Confirm</button><button
                                                                data-v-61ea9512="" style="display: none;">Confirm
                                                                modification</button>

                                                        </div>
                                                    </div>

                                                </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php require('Include/Footer.php'); ?>

    <script type="application/javascript">
        $(function() {
            var flag = true;
            var countdown = 60;

            function check_phone() {


                if ($("input[name=mobile]").val() == '') {
                    $(document).dialog({
                        infoText: 'Phone number'
                    });
                    return false;
                }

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
                setTimeout(function() {
                    time_down(obj)
                }, 1000);
            }

            $("#get-code").on('click', function() {
                if (check_phone() && flag) {
                    $.ajax({
                        url: '/index/send/code2',
                        data: {
                            'mobile': 8445092275,
                            'type': 2
                        },
                        type: 'POST',
                        success: function(data) {
                            res = JSON.parse(data);
                            console.log(res.message);
                            if (res.code == 0) {

                                $(document).dialog({
                                    infoText: res.info
                                });

                            } else {
                                $(document).dialog({
                                    infoText: res.message
                                });
                                time_down($(".fa"));
                            }
                        }
                    });
                }
            })

            function check() {
                if ($("input[name=old_pwd]").val() == '' || $("input[name=new_pwd]").val() == '') {
                    $(document).dialog({
                        infoText: 'Login password'
                    });
                    return false;
                }
                //  if ($("input[name=verify]").val() == '') {
                //     $(document).dialog({infoText: 'Please enter OTP'});
                //     return false;
                // }
                if ($("input[name=new_pwd]").val() !== $("input[name=password_confirm]").val()) {
                    $(document).dialog({
                        infoText: 'The two passwords entered are inconsistent'
                    });
                    return false;
                }
                return true;
            }

            $(".form-buttom").on('click', function() {
                if (check()) {
                    $.ajax({
                        url: '/index/ctrl/set_pwd',
                        data: $("#forgetpwd-form").serialize(),
                        type: 'POST',
                        beforeSend: function() {
                            loading = $(document).dialog({
                                type: 'notice',
                                infoIcon: '/static_new/img/loading.gif',
                                infoText: 'Loading',
                                autoClose: 0
                            });
                        },
                        success: function(data) {
                            if (data.code == 0) {
                                $(document).dialog({
                                    infoText: data.info
                                });
                                setTimeout(function() {
                                    window.location.href = '/index/ctrl/set';
                                }, 2000);
                            } else {
                                loading.close();
                                $(document).dialog({
                                    infoText: data.info
                                });
                            }
                        }
                    });
                }
                return false;
            })
        })
    </script>
</body>

</html>