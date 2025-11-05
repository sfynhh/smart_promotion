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
    <link href="{{ asset('') }}lib/sweetalert/sweetalert2.min.css" rel="stylesheet">

    <!-- DashForge CSS -->
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.css">
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.auth.css">
  </head>
  <body>

   

    <div class="content content-fixed content-auth content-fixed-custom">
      <div class="container">
        <div class="media align-items-stretch justify-content-center ht-100p">
          <div class="sign-wrapper mg-lg-r-50 mg-xl-r-60">
            <div class="pd-t-20 wd-100p">
              <h4 class="tx-color-01 mg-b-5">Create New Account</h4>
              <p class="tx-color-03 tx-16 mg-b-40">It's free to signup and only takes a minute.</p>
              <form id="formSignUp">
                <div class="form-group">
                  <label>Email address</label>
                  <input type="email" class="form-control" name="email" placeholder="Enter your email address">
                  <div id="email-error">

                  </div>
                </div>
                <div class="form-group">
                  <div class="d-flex justify-content-between mg-b-5">
                    <label class="mg-b-0-f">Password</label>
                  </div>
                  <div class="password-container">
                    <input type="password" class="form-control" name="password" placeholder="Enter your password">
                    <i class="fa fa-eye-slash toggle-password" aria-hidden="true"></i>
                  </div>
                  <div id="password-error">

                  </div>
                </div>
                <div class="form-group">
                  <label>Firstname</label>
                  <input type="text" class="form-control" name="firstname" placeholder="Enter your firstname">
                   <div id="firstname-error">

                  </div>
                </div>
                <div class="form-group">
                  <label>Lastname</label>
                  <input type="text" class="form-control"  name="lastname" placeholder="Enter your lastname">
                   <div id="lastname-error">

                  </div>
                </div>
                <div class="form-group tx-12">
                  By clicking <strong>Create an account</strong> below, you agree to our terms of service and privacy statement.
                </div><!-- form-group -->
  
                <button type="button" id="buttonSubmit" class="btn btn-brand-02 w-100">Create Account</button>
               
                <div class="tx-13 mg-t-20 tx-center">Already have an account? <a href="{{ url('Login') }}">Sign In</a></div>
              </form>
            </div>
          </div><!-- sign-wrapper -->
          <div class="media-body pd-y-30 pd-lg-x-50 pd-xl-x-60 align-items-center d-none d-lg-flex pos-relative">
            <div class="mx-lg-wd-500 mx-xl-wd-550">
              <img src="{{ asset('assets/img/banner_sign_up.png') }}" class="img-fluid" alt="">
            </div>
            
          </div><!-- media-body -->
        </div><!-- media -->
      </div><!-- container -->
    </div><!-- content -->
    
    

    <script src="{{ asset('') }}lib/jquery/jquery.min.js"></script>
    <script src="{{ asset('') }}lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}lib/feather-icons/feather.min.js"></script>
    <script src="{{ asset('') }}lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('') }}lib/sweetalert/sweetalert2.all.min.js"></script>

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

      $('#buttonSubmit').on('click', function(){
           var dataform = new FormData($('#formSignUp')[0]);
            $.ajax({
              url: '/SignupProcess',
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
                  Swal.fire({
                  title: "Registration Successful!",
                  icon: "success",
                  draggable: false,
                  showCancelButton: false,
                  confirmButtonText: "OK"
                }).then((result) => {
                
                  if (result.isConfirmed || result.isDismissed ) {
                    window.location.href = '/Login';
                  } 
                });
                }
              },
              error: function(xhr) {
                alert('An error occurred while creating the account.');
              }
            });
      });
      
    </script>
  </body>
</html>
