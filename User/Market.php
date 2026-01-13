<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
    <link href="assets\css\customDash.css" rel="stylesheet">
    <link href="assets\css\new.css" rel="stylesheet">    
<script>
    layui.use('carousel', function () {
        var carousel = layui.carousel;
        //建造实例
        carousel.render({
            elem: '#test1'
            , width: '100%' //设置容器宽度
            , arrow: 'always' //始终显示箭头
            , height: '150px',
            //,anim: 'updown' //切换动画方式
        });
    });

    //注意：选项卡 依赖 element 模块，否则无法进行功能性操作
    layui.use('element', function () {
        var element = layui.element;

        //…
    });
</script>
<style>
    .b1n{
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
        .light{
            margin-top: -5px !important;
            
}

.a55{
    margin-top: 190px !important;
    line-height: 40px !important;
}
    }
</style>

    <div id="app">
        <div data-v-eebac136="" class="main" style="background: linear-gradient(to bottom, #ffb30f, #e99f00)">
            <div class="layui-carousel" id="test1">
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
    overflow: auto; ">                    <div style="position: absolute;color:#fff;font-size: 0.4rem;display: flex; align-items: center;justify-content: center;margin-left: 30%;padding-top: 10px;">Market Center</div> 
               
                 </div>
                </div>
            </div>
            <div class="main_list" style="margin:0px !important;">
            <div class="container">
  
  <div id="myCarousel" class="carousel slide" data-ride="carousel"  style="height:500px;">
  <div class="box">
                                <div class="box-body">
                                    <iframe scrolling="no" allowtransparency="true" frameborder="0" src="https://s.tradingview.com/embed-widget/ticker-tape/?locale=en#%7B%22symbols%22%3A%5B%7B%22title%22%3A%22S%26P%20500%22%2C%22proName%22%3A%22INDEX%3ASPX%22%7D%2C%7B%22title%22%3A%22Shanghai%20Composite%22%2C%22proName%22%3A%22INDEX%3AXLY0%22%7D%2C%7B%22title%22%3A%22EUR%2FUSD%22%2C%22proName%22%3A%22FX_IDC%3AEURUSD%22%7D%2C%7B%22title%22%3A%22BTC%2FUSD%22%2C%22proName%22%3A%22BITFINEX%3ABTCUSD%22%7D%2C%7B%22title%22%3A%22ZRX%2FUSD%22%2C%22proName%22%3A%22BITFINEX%3AZRXUSD%22%7D%5D%2C%22colorTheme%22%3A%22dark%22%2C%22isTransparent%22%3Afalse%2C%22displayMode%22%3A%22adaptive%22%2C%22width%22%3A%22100%25%22%2C%22height%22%3A46%2C%22utm_source%22%3A%22iqcapital.llc%22%2C%22utm_medium%22%3A%22widget%22%2C%22utm_campaign%22%3A%22ticker-tape%22%7D" style="box-sizing: border-box; height: 74px; width: 100%;"></iframe>
                                </div>
                            </div>
    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active" style="height:500;">
       <!-- TradingView Widget BEGIN -->
<div class="tradingview-widget-container">
  <!-- <div class="tradingview-widget-container__widget"></div> -->
  <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-overview.js" async>
  {
  "symbols": [
    [
      
      "AAPL|1D"
    ]
  ],
  "chartOnly": false,
  "width": 1000,
  "height": 500,
  "locale": "en",
  "colorTheme": "light",
  "autosize": false,
  "showVolume": false,
  "showMA": false,
  "hideDateRanges": false,
  "hideMarketStatus": false,
  "hideSymbolLogo": false,
  "scalePosition": "right",
  "scaleMode": "Normal",
  "fontFamily": "-apple-system, BlinkMacSystemFont, Trebuchet MS, Roboto, Ubuntu, sans-serif",
  "fontSize": "10",
  "noTimeScale": false,
  "valuesTracking": "1",
  "changeMode": "price-and-percent",
  "chartType": "area",
  "maLineColor": "#2962FF",
  "maLineWidth": 1,
  "maLength": 9,
  "lineWidth": 2,
  "lineType": 0,
  "dateRanges": [
    "1d|1",
    "1m|30",
    "3m|60",
    "12m|1D",
    "60m|1W",
    "all|1M"
  ]
}
  </script>
</div>
 </div>

      <div class="item"  style="height:500px;">
      <div class="tradingview-widget-container">
  <!-- <div class="tradingview-widget-container__widget"></div> -->
  <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-overview.js" async>
  {
  "symbols": [
   
    [
     
      "GOOGL|1D"
    ]
  ],
  "chartOnly": false,
  "width": 1000,
  "height": 500,
  "locale": "en",
  "colorTheme": "light",
  "autosize": false,
  "showVolume": false,
  "showMA": false,
  "hideDateRanges": false,
  "hideMarketStatus": false,
  "hideSymbolLogo": false,
  "scalePosition": "right",
  "scaleMode": "Normal",
  "fontFamily": "-apple-system, BlinkMacSystemFont, Trebuchet MS, Roboto, Ubuntu, sans-serif",
  "fontSize": "10",
  "noTimeScale": false,
  "valuesTracking": "1",
  "changeMode": "price-and-percent",
  "chartType": "area",
  "maLineColor": "#2962FF",
  "maLineWidth": 1,
  "maLength": 9,
  "lineWidth": 2,
  "lineType": 0,
  "dateRanges": [
    "1d|1",
    "1m|30",
    "3m|60",
    "12m|1D",
    "60m|1W",
    "all|1M"
  ]
}
  </script>
</div>
</div>
    
      <div class="item"  style="height:500px;">
      <div class="tradingview-widget-container">
  <!-- <div class="tradingview-widget-container__widget"></div> -->
  <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-overview.js" async>
  {
  "symbols": [
  
    [
      
      "MSFT|1D"
    ]
  ],
  "chartOnly": false,
  "width": 1000,
  "height": 500,
  "locale": "en",
  "colorTheme": "light",
  "autosize": false,
  "showVolume": false,
  "showMA": false,
  "hideDateRanges": false,
  "hideMarketStatus": false,
  "hideSymbolLogo": false,
  "scalePosition": "right",
  "scaleMode": "Normal",
  "fontFamily": "-apple-system, BlinkMacSystemFont, Trebuchet MS, Roboto, Ubuntu, sans-serif",
  "fontSize": "10",
  "noTimeScale": false,
  "valuesTracking": "1",
  "changeMode": "price-and-percent",
  "chartType": "area",
  "maLineColor": "#2962FF",
  "maLineWidth": 1,
  "maLength": 9,
  "lineWidth": 2,
  "lineType": 0,
  "dateRanges": [
    "1d|1",
    "1m|30",
    "3m|60",
    "12m|1D",
    "60m|1W",
    "all|1M"
  ]
}
  </script>
</div>  </div>
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <!-- <span class="glyphicon glyphicon-chevron-left"></span> -->
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <!-- <span class="glyphicon glyphicon-chevron-right"></span> -->
      <span class="sr-only">Next</span>
    </a>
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
        function buyNormalPackage(packageId,memberId){
            if(confirm('Are you sure you want to Confirm Purchase?')){
                $.ajax({
                type: "POST",
                url: 'startInvestmentAuth',
                data: { memberId:memberId,
                        packageId:packageId },
                cache: false,
                success: function(entryFinal){
                  var regJson=jQuery.parseJSON(entryFinal);
                  if(regJson.isResponse==1){
                    alert(regJson.returnMsg);
                    location.reload();
                  } else if(regJson.isResponse==0) {
                    alert(regJson.returnMsg);
                    location.reload();
                  }
                }
              });
            }
        }
        function buyVipPackage(packageId,memberId){
            if(confirm('Are you sure you want to Confirm Purchase?')){
                $.ajax({
                type: "POST",
                url: 'startInvestmentAuth',
                data: { memberId:memberId,
                        packageId:packageId },
                cache: false,
                success: function(entryFinal){
                  var regJson=jQuery.parseJSON(entryFinal);
                  if(regJson.isResponse==1){
                    alert(regJson.returnMsg);
                    location.reload();
                  } else if(regJson.isResponse==0) {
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
                    timeout = setTimeout(function () {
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