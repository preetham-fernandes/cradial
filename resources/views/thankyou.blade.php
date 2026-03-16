<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Placed Successfully</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('userassets/images/') }}/favicon.ico">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Lottie Player -->
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    
    
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1808283809726518');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1808283809726518&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->


  <style>
    body {
      background-color: #ffe6f0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      flex-direction: column;
      text-align: center;
      margin: 0;
    }

    .success-box {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.08);
      max-width: 500px;
    }

    h1 {
      color: #d63384; /* Bootstrap pink */
      font-size: 2.4rem;
      margin-top: 20px;
    }

    p {
      color: #6c757d;
      font-size: 1.1rem;
    }

    .btn-home {
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="success-box">
    <!-- Lottie Animation -->
    <lottie-player
      src="https://lottie.host/0c24f479-aab3-42ef-b600-d20583faaf6b/Zpiw8LMCbV.json"
      background="transparent"
      speed="1"
      style="width: 260px; height: 260px; margin:auto"
      loop
      autoplay>
    </lottie-player>

    <h1>Payment Successful!</h1>
    <p>Your order has been placed successfully and is being processed.</p>
    <a href="{{ url('/')}}" class="btn btn-outline-pink btn-home btn-sm border-0 shadow-sm" style="background-color: #d63384; color: #fff;">Back to Home</a>
  </div>

</body>
</html>
