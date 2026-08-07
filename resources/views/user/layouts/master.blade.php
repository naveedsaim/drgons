<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>@yield('title')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        @include('layouts.css')
        @yield('page_css')
        @yield('page_style')

    </head>
    <body>

        <!-- Begin page -->
        <div id="wrapper">

            {{--  Sidebar   --}}
            @include('user.layouts.sidebar')
            {{--  End Sidebar  --}}
            {{--  navbar  --}}
            @include('user.layouts.navbar')
            {{--  endnavbar  --}}

            {{--  page wrapper  --}}
            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        @yield('page')
                        
                    </div>
                </div>
                <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                               Developed by <a href="mnaveedsaim@gmail.com">NS</a> 
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->
            </div>
            {{--  End Page wrapper  --}}
        </div>
        @include('layouts.js')
        @yield('page_js')
        @yield('page_scripts')
    </body>
</html>