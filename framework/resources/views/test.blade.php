<html>
<head>
<script>
  window.Laravel = {!! json_encode([
  'csrfToken' => csrf_token(),
  'subscription_url' => asset('assets/push_notification/push_subscription.php'),
  'serviceWorkerUrl' => asset("serviceWorker.js")
  ]) !!};
  </script>
    <script type="text/javascript" src="{{asset('assets/push_notification/app.js')}}"></script>
</head>
<body >
{!! Form::hidden('loggedinuser',5,['id'=>'loggedinuser']) !!}
  {!! Form::hidden('user_type',"t",['id'=>'user_type']) !!}

 <h3 id="msg"> Currently you disabled/blocked the notificaitons</h3>
 <a href="form.php">You can send notifictions to users from here.</a>
</body>

<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('assets/js/jquery-ui.min.js')}}"></script>
</html>
