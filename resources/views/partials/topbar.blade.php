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
    <link href="{{ asset('') }}lib/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/brands.min.css"
        integrity="sha512-9YHSK59/rjvhtDcY/b+4rdnl0V4LPDWdkKceBl8ZLF5TB6745ml1AfluEU6dFWqwDw9lPvnauxFgpKvJqp7jiQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/fontawesome.min.css"
        integrity="sha512-SgaqKKxJDQ/tAUAAXzvxZz33rmn7leYDYfBP+YoMRSENhf3zJyx3SBASt/OfeQwBHA1nxMis7mM3EV/oYT6Fdw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/solid.min.css"
        integrity="sha512-yDUXOUWwbHH4ggxueDnC5vJv4tmfySpVdIcN1LksGZi8W8EVZv4uKGrQc0pVf66zS7LDhFJM7Zdeow1sw1/8Jw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/regular.min.css"
        integrity="sha512-WidMaWaNmZqjk3gDE6KBFCoDpBz9stTsTZZTeocfq/eDNkLfpakEd7qR0bPejvy/x0iT0dvzIq4IirnBtVer5A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset('') }}lib/jqvmap/jqvmap.min.css" rel="stylesheet">
    <!-- <link href="{{ asset('') }}lib/ionicons/css/ionicons.min.css" rel="stylesheet"> -->
   

    <link rel="stylesheet" href="{{ asset('') }}lib/filepond/css/filepond.css">
    <link rel="stylesheet" href="{{ asset('') }}lib/filepond/css/filepond-plugin-image-preview.css">
    <link href="{{ asset('') }}lib/datatables.net-dt/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('') }}lib/select2/css/select2.min.css" rel="stylesheet">

    <!-- DashForge CSS -->
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.css">
    <link rel="stylesheet" href="{{ asset('') }}assets/css/dashforge.dashboard.css">

    <script type="text/javascript" src="{{ asset('assets/js/jquery/jquery-3.7.1.min.js') }}"></script>
  </head>
  <body>

    <header class="navbar navbar-header navbar-header-fixed">
      <a href="" id="mainMenuOpen" class="burger-menu"><i data-feather="menu"></i></a>
      <div class="navbar-brand">
        <a href="{{ asset('') }}index.html" class="df-logo">dash<span>forge</span></a>
      </div><!-- navbar-brand -->
      <div id="navbarMenu" class="navbar-menu-wrapper">
        <div class="navbar-menu-header">
          <a href="{{ asset('') }}index.html" class="df-logo">dash<span>forge</span></a>
          <a id="mainMenuClose" href=""><i data-feather="x"></i></a>
        </div><!-- navbar-menu-header -->
        <ul class="nav navbar-menu justify-content-center">
          <li class="nav-label pd-l-20 pd-lg-l-25 d-lg-none">Menu</li>
          <li class="nav-item">
            <a onclick="showContent('/', event)" href="{{ url('') }}" id="/" class="nav-link"><i data-feather="pie-chart"></i>Dashboard</a>
          </li>
          <li class="nav-item">
            <a onclick="showContent('DataSet', event)" href="{{ url('DataSet') }}" id="DataSet" class="nav-link"><i data-feather="box"></i> Data Set</a>
          </li>
          <li class="nav-item">
            <a onclick="showContent('History', event)" href="{{ url('') }}" id="History" class="nav-link"><i data-feather="archive"></i> History</a>
          </li>
        </ul>
      </div><!-- navbar-menu-wrapper -->
      <div class="navbar-right">

        <div class="dropdown dropdown-profile">
          @if (Auth::check())
              <a href="" role="button" class="dropdown-link" data-bs-toggle="dropdown" data-bs-display="static">
                <div class="avatar avatar-sm"><img src="https://placehold.co/387" class="rounded-circle" alt=""></div>
              </a>    
              <div class="dropdown-menu dropdown-menu-end tx-13">
                <div class="avatar avatar-lg mg-b-15"><img src="https://placehold.co/387" class="rounded-circle" alt=""></div>
                <h6 class="tx-semibold mg-b-5">{{ $authUser->username}}</h6>
                <p class="mg-b-25 tx-12 tx-color-03">{{ $authUser->role }}</p>
                <div class="dropdown-divider"></div>
                <a href="{{ url('Logout') }}" class="dropdown-item"><i data-feather="log-out"></i>Sign Out</a>
              </div><!-- dropdown-menu -->
          @else
            <a  href="{{ url('Login') }}" class="nav-link"><i class="fa fa-solid fa-right-to-bracket" style="margin-right: 5px;"></i>Login</a>
          @endif
        

        </div><!-- dropdown -->
      </div><!-- navbar-right -->
      <div class="navbar-search">
        <div class="navbar-search-header">
          <input type="search" class="form-control" placeholder="Type and hit enter to search...">
          <button class="btn"><i data-feather="search"></i></button>
          <a id="navbarSearchClose" href="" class="link-03 mg-l-5 mg-lg-l-10"><i data-feather="x"></i></a>
        </div><!-- navbar-search-header -->
        <div class="navbar-search-body">
          <label class="tx-10 tx-medium tx-uppercase tx-spacing-1 tx-color-03 mg-b-10 d-flex align-items-center">Recent Searches</label>
          <ul class="list-unstyled">
            <li><a href="dashboard-one.html">modern dashboard</a></li>
            <li><a href="app-calendar.html">calendar app</a></li>
            <li><a href="{{ asset('') }}collections/modal.html">modal examples</a></li>
            <li><a href="{{ asset('') }}components/el-avatar.html">avatar</a></li>
          </ul>

          <hr class="mg-y-30 bd-0">

          <label class="tx-10 tx-medium tx-uppercase tx-spacing-1 tx-color-03 mg-b-10 d-flex align-items-center">Search Suggestions</label>

          <ul class="list-unstyled">
            <li><a href="dashboard-one.html">cryptocurrency</a></li>
            <li><a href="app-calendar.html">button groups</a></li>
            <li><a href="{{ asset('') }}collections/modal.html">form elements</a></li>
            <li><a href="{{ asset('') }}components/el-avatar.html">contact app</a></li>
          </ul>
        </div><!-- navbar-search-body -->
      </div><!-- navbar-search -->
    </header><!-- navbar -->

    
    <div class="content content-fixed"  id="PageContent">
      
      
    </div>

    <footer class="footer">
      <div>
        <span>&copy; 2025 Smart Promotion </span>
        <span>Created by <a href="http://themepixels.me">Kelompok 4</a></span>
      </div>
      <div>
        <nav class="nav">
          
        </nav>
      </div>
    </footer>

    <script>


      $(document).ready(function(){
        showContent('<?php echo $_SERVER['REQUEST_URI'] ?>');
      });

      function showContent(routes = '/', event=null) {

        if (event) {
            event.preventDefault(); // hanya jika event dikirim
        }
    
        
        if (routes == '/') {
            var id = routes
        } else {
            var id = routes.replace(/\//g, "")
        }


        var btn = document.getElementById(id);
        $.ajax({
            url: "/PageContent",
            global: false,
            async: true,
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             },
            type: 'post',
            dataType: 'json',
            data: ({
                routes: id,
            }),
            beforeSend: function() {
               
                btn.removeAttribute("onclick");
                // clearInterval();

            },
            success: function(e) {

                // $('#loaderbody').hide()
                if (e.status == 'ok;') {

                    if (e.contentView == 'Login') {
                        window.location.href = '/Login';
                        return;
                    }
                   
                    window.history.pushState({
                        someData: "optional data"
                    }, "New Page Title", routes);

                    $(".navbar-menu a").each(function() {
                        var pageUrl = window.location.href.split(/[?#]/)[0];
                        var baseUrl = '<?php echo url(''); ?>'
                        
                        // console.log('==')
                        // console.log(pageUrl)
                        var subpath = this.id
                        if (subpath == '/') {
                            baseUrl = baseUrl + '/'
                        } else {
                            baseUrl = baseUrl + '/' + subpath
                        }

                        console.log(baseUrl)
                       
                        if (baseUrl == pageUrl) {
                            
                            $(this).parent().addClass("active"); // add active to li of the current link
                        } else {
                          
                            $(this).parent().removeClass("active"); // add active to li of the current link
                        }
                    });

                    // var lebarJendela = $(window).width();
                    // if (lebarJendela <= 1024) {
                    //     $('body').addClass('enlarge-menu')
                    // }
                    document.getElementById('PageContent').innerHTML = ""
                  
                      $('#PageContent').html(e.contentView)
                   
                    btn.setAttribute("onclick", "showContent('" + id + "', event)");


                }
            },
            error: function(xhr, status, error) {
                alert(xhr.responseText);
            }

        });
    }

    </script>

    <script src="{{ asset('') }}lib/jquery/jquery.min.js"></script>
    <script src="{{ asset('') }}lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}lib/feather-icons/feather.min.js"></script>
    <script src="{{ asset('') }}lib/ionicons/ionicons/ionicons.esm.js" type="module"></script>
    <script src="{{ asset('') }}lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('') }}lib/filepond/js/filepond.js"> </script>
    <script src="{{ asset('') }}lib/filepond/js/filepond-plugin-file-validate-type.js" ></script>
    <script src="{{ asset('') }}lib/filepond/js/filepond-plugin-image-preview.js" ></script>
    <script src="{{ asset('') }}lib/filepond/js/filepond-plugin-file-validate-size.js" ></script>
    <script src="{{ asset('') }}lib/inputmask/jquery.inputmask.min.js" ></script>
     <script src="{{ asset('') }}lib/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{ asset('') }}lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>
    <script src="{{ asset('') }}lib/select2/js/select2.min.js"></script>


    <!-- <script src="{{ asset('') }}lib/jquery.flot/jquery.flot.js"></script>
    <script src="{{ asset('') }}lib/jquery.flot/jquery.flot.stack.js"></script>
    <script src="{{ asset('') }}lib/jquery.flot/jquery.flot.resize.js"></script> -->
    <script src="{{ asset('') }}lib/chart.js/Chart.bundle.min.js"></script>
    <script src="{{ asset('') }}lib/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{ asset('') }}lib/jqvmap/maps/jquery.vmap.usa.js"></script>

    <script src="{{ asset('') }}assets/js/dashforge.js"></script>
    <script src="{{ asset('') }}assets/js/dashforge.sampledata.js"></script>
    <!-- <script src="{{ asset('') }}assets/js/dashboard-one.js"></script> -->

    <!-- append theme customizer -->
    <script src="{{ asset('') }}lib/js-cookie/js.cookie.js"></script>
    <!-- <script src="{{ asset('') }}assets/js/dashforge.settings.js"></script> -->

  </body>
</html>
