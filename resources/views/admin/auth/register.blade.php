@include('admin.includes.head')

<body class="authbody">
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain">
                                <div class="card-header pb-0 text-left bg-transparent">
                                    <h3 class="font-weight-bolder text-info text-gradient">
                                        {{ __('admin.Welcome back') }}</h3>
                                    @include('admin.includes.message')
                                </div>
                                <div class="card-body">
                                    <form role="form" method="POST" action="{{ url('admin/register') }}">
                                        @csrf

                                        <label>{{ __('admin.User Name') }}</label>
                                        <div class="mb-3">
                                            <input type="text" name="name" class="form-control"
                                                placeholder="{{ __('admin.User Name') }}" required>
                                        </div>

                                        {{-- <label>{{ __('admin.Phone') }}</label>
                                        <div class="mb-3">
                                            <input type="text" name="phone" class="form-control"
                                                placeholder="{{ __('admin.Phone') }}" required>
                                        </div> --}}

                                        <label>{{ __('admin.Email') }}</label>
                                        <div class="mb-3">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="{{ __('admin.Email') }}" required>
                                        </div>

                                        <label>{{ __('admin.Password') }}</label>
                                        <div class="mb-3">
                                            <input type="password" name="password" class="form-control"
                                                placeholder="{{ __('admin.Password') }}" required>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit"
                                                class="btn bg-gradient-info w-100 mt-4 mb-0">{{ __('admin.Register') }}</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                                <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                                    style="background-image:url('{{ env('APP_URL') }}/admin_files/assets/img/curved-images/curved8.jpg')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="{{ env('APP_URL') }}/admin_files/assets/js/core/popper.min.js"></script>
    <script src="{{ env('APP_URL') }}/admin_files/assets/js/core/bootstrap.min.js"></script>
    <script src="{{ env('APP_URL') }}/admin_files/assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="{{ env('APP_URL') }}/admin_files/assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ env('APP_URL') }}/admin_files/assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
</body>

</html>
