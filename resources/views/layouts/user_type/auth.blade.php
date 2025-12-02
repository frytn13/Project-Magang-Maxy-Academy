@extends('layouts.app')

@section('auth')
    @if (\Request::is('login/forgot-password'))
        @include('layouts.navbars.guest.nav')
        @yield('content')
    @else
        @include('layouts.navbars.auth.nav')
        <div class="container position-sticky z-index-sticky top-0">
            <div class="row">
                <div class="col-12">
                    @include('layouts.navbars.auth.sidebar')
                </div>
            </div>
        </div>
        <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg"
            style="padding-left: 270px; padding-bottom: 100px; padding-top: 20px; padding-right: 20px;">
            @yield('content')
        </main>
        @include('layouts.footers.auth.footer')
    @endif
@endsection
