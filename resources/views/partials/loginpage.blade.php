<!DOCTYPE html>
<html lang="en">
  <head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <!-- Meta -->
    <meta name="description" content="Responsive Bootstrap 5 Dashboard Template">
    <meta name="author" content="ThemePixels">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('') }}assets/img/favicon.png">

    <title>DashForge Responsive Bootstrap 5 Dashboard Template</title>

    <!-- vendor css -->
    <link href="{{ asset('') }}lib/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/datatables.net-dt/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/select2/css/select2.min.css" rel="stylesheet">

    <!-- DashForge CSS -->
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.css">
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.auth.css">
  </head>
  <body>

   

    <div class="content content-fixed content-auth content-fixed-custom">
      <div class="container">
          <div class="media align-items-stretch justify-content-center ht-100p pos-relative">
          <div class="media-body align-items-center d-none d-lg-flex">
            <div class="mx-wd-600">
              <img src="{{ asset('assets/img/banner_login.png') }}" class="img-fluid" alt="">
            </div>
          
          </div><!-- media-body -->
          <div class="sign-wrapper mg-lg-l-50 mg-xl-l-60">
            <div class="wd-100p">
              <h3 class="tx-color-01 mg-b-5">Sign In</h3>
              <p class="tx-color-03 tx-16 mg-b-40">Welcome back! Please signin to continue.</p>
              <div id="msgError" role="alert"></div>
                <form id="formLogin">
                  <div class="form-group">
                    <label>Email address</label>
                    <input type="text" name="email" class="form-control" placeholder="yourname@yourmail.com">
                  </div>
                  <div class="form-group">
                    <div class="d-flex justify-content-between mg-b-5">
                      <label class="mg-b-0-f">Password</label>
                      <!-- <a href="" class="tx-13">Forgot password?</a> -->
                    </div>
                     <div class="password-container">
                        <input type="password" class="form-control" name="password" placeholder="Enter your password">
                        <i class="fa fa-eye-slash toggle-password" aria-hidden="true"></i>
                      </div>
                  </div>
                  <button type="button" id="buttonLogin" class="btn btn-brand-02 w-100">Sign In</button>
                </form>
             
              <div class="tx-13 mg-t-20 tx-center">Don't have an account? <a href="{{ url('Signup') }}">Create an Account</a></div>
            </div>
          </div><!-- sign-wrapper -->
        </div><!-- media -->
      </div><!-- container -->
    </div><!-- content -->

    

    <script src="{{ asset('') }}lib/jquery/jquery.min.js"></script>
    <script src="{{ asset('') }}lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}lib/feather-icons/feather.min.js"></script>
    <script src="{{ asset('') }}lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/select2/js/select2.min.js"></script>

    <script src="{{ asset('') }}assets/js/dashforge.js"></script>

    <!-- append theme customizer -->
    <script src="{{ asset('') }}lib/js-cookie/js.cookie.js"></script>
    <!-- <script src="{{ asset('') }}assets/js/dashforge.settings.js"></script> -->
    <script>

      $(document).ready(function() {
        $(".toggle-password").click(function() {
          $(this).toggleClass("fa-eye fa-eye-slash");
          var input = $(this).siblings("input");
          if (input.attr("type") === "password") {
            input.attr("type", "text");
          } else {
            input.attr("type", "password");
          }
        });
      });

      $('#buttonLogin').on('click', function(){
           var dataform = new FormData($('#formLogin')[0]);
            $.ajax({
              url: '/loginProcess',
              type: 'POST',
              data: dataform,
              processData: false,
              contentType: false,
              enctype: "multipart/form-data",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
              beforeSend: function() {
                // You can add a loading spinner here if needed
              },
              success: function(res) {
                console.log(res);
                if (res.status === 'failed') {
                  // Clear previous error messages
               
                  $.each(res.all_request, function(field, value) {
                    $('#' + field + '-error').html('');
                  });
                  // Display new error messages
                  $.each(res.errors, function(field, messages) {
                    $('#' + field + '-error').html('<span class="tx-danger">' + messages[0] + '</span>');
                  });
                } else {
        
                   window.location.href = '/';
             
                }
              },
              error: function(xhr) {
                var data = xhr.responseJSON

                $('#msgError').addClass('alert alert-danger').html(data.message);
                // alert(data.message);
              }
            });
      });


    </script>
  </body>
</html>
