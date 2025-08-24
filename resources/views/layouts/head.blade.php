<!-- Title -->
<title>@yield('title')</title>
@yield('css')
@livewireStyles


@if(App::getLocale() == 'ar')
<link rel="icon" href="{{URL::asset('user_assests/img/brand/favicon.png')}}" type="image/x-icon"/>
<!-- Icons css -->
<link href="{{URL::asset('user_assests/css/icons.css')}}" rel="stylesheet">
<!--  Right-sidemenu css -->
<link href="{{URL::asset('user_assests/plugins/sidebar/sidebar.css')}}" rel="stylesheet">
<!--  Custom Scroll bar-->
<link href="{{URL::asset('user_assests/plugins/mscrollbar/jquery.mCustomScrollbar.css')}}" rel="stylesheet"/>
<!--- Style css-->
<link href="{{URL::asset('user_assests/css-rtl/style.css')}}" rel="stylesheet">
<link href="{{URL::asset('user_assests/css-rtl/style-dark.css')}}" rel="stylesheet">
<!---Skinmodes css-->
<link href="{{URL::asset('user_assests/css-rtl/skin-modes.css')}}" rel="stylesheet" />
<!--- Animations css-->
<link href="{{URL::asset('user_assests/css/animate.css')}}" rel="stylesheet">
@else
<link rel="icon" href="{{URL::asset('user_assests/img/brand/favicon.png')}}" type="image/x-icon"/>
<!-- Icons css -->
<link href="{{URL::asset('user_assests/css/icons.css')}}" rel="stylesheet">
<!--  Right-sidemenu css -->
<link href="{{URL::asset('user_assests/plugins/sidebar/sidebar.css')}}" rel="stylesheet">
<!--  Custom Scroll bar-->
<link href="{{URL::asset('user_assests/plugins/mscrollbar/jquery.mCustomScrollbar.css')}}" rel="stylesheet"/>
<!--- Style css-->
<link href="{{URL::asset('user_assests/css/style.css')}}" rel="stylesheet">
<link href="{{URL::asset('user_assests/css/style-dark.css')}}" rel="stylesheet">
<!---Skinmodes css-->
<link href="{{URL::asset('user_assests/css/skin-modes.css')}}" rel="stylesheet" />
<!--- Animations css-->
<link href="{{URL::asset('user_assests/css/animate.css')}}" rel="stylesheet">
@endif



