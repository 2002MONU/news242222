<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>| @yield('title') </title>
    <!-- Meta -->
    <meta name="description" content="Welcome To Aditya Engineers
">
    <meta name="keywords" content="Welcome To Aditya Engineers
">
    <meta property="og:title" content="Welcome To Aditya Engineers
">
    <meta property="og:description" content="Welcome To Aditya Engineers
">
    <meta property="og:type" content="Website">
    <link rel="shortcut icon" href="{{ asset('assets/dynamics/') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <!-- *************
         ************ CSS Files *************
         ************* -->
    <link rel="stylesheet" href="{{ asset('dash_assets/fonts/remix/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('dash_assets/css/main.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dash_assets/vendor/datatables/dataTables.bs5.css') }}">
    <link rel="stylesheet" href="{{ asset('dash_assets/vendor/datatables/dataTables.bs5-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('dash_assets/vendor/datatables/buttons/dataTables.bs5-custom.css') }}">
    <!-- *************
         ************ Vendor Css Files *************
         ************ -->
    <!-- Scrollbar CSS -->
    <link rel="stylesheet" href="{{ asset('dash_assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
</head>

<body>
    <!-- Loading starts -->
    <div id="loading-wrapper">
        <div class='spin-wrapper'>
            <div class='spin'>
                <div class='inner'></div>
            </div>
            <div class='spin'>
                <div class='inner'></div>
            </div>
            <div class='spin'>
                <div class='inner'></div>
            </div>
            <div class='spin'>
                <div class='inner'></div>
            </div>
            <div class='spin'>
                <div class='inner'></div>
            </div>
            <div class='spin'>
                <div class='inner'></div>
            </div>
        </div>
    </div>
    <!-- Loading ends -->
    <!-- Page wrapper starts -->
    <div class="page-wrapper">
        <!-- App header starts -->
        <div class="app-header d-flex align-items-center">
            <!-- Toggle buttons starts -->
            <div class="d-flex">
                <button class="toggle-sidebar">
                    <i class="ri-menu-line"></i>
                </button>
                <button class="pin-sidebar">
                    <i class="ri-menu-line"></i>
                </button>
            </div>
            <!-- Toggle buttons ends -->
            <!-- App brand starts -->
            <div class="app-brand ms-3">
                <a href="" class="d-lg-block d-none bg-white p-1">
                    <img src="{{ asset('assets/dynamics/') }}" class="logo"
                        alt="logo ">
                </a>
                <a href="" class="d-lg-none d-md-block bg-white p-1">
                    <img src="{{ asset('assets/dynamics/') }}" class="logo"
                        alt="logo"
                        style="
               max-width: 141px;
               max-height: 53px;
               ">
                </a>
            </div>
            <!-- App brand ends -->
            <!-- App header actions starts -->
            <div class="header-actions">
                <!-- Header user settings starts -->
                <div class="dropdown ms-2">
                    <a id="userSettings" class="dropdown-toggle d-flex align-items-center" href="#!" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-box">Admin</div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg">
                        <div class="px-3 py-2">
                        </div>
                        {{-- 
                  <div class="mx-2 my-2 d-grid">
                     <a href="" class="btn btn-danger">Change-password</a>
                  </div>
                  --}}
                        <div class="mx-3 my-2 d-grid">
                            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Header user settings ends -->
            </div>
            <!-- App header actions ends -->
        </div>
        <!-- App header ends -->
        <!-- Main container starts -->
        <div class="main-container">
            <!-- Sidebar wrapper starts -->
            <nav id="sidebar" class="sidebar-wrapper">
                <!-- Sidebar profile starts -->
                <div class="sidebar-profile">
                    <img src="{{ asset('dash_assets/admin_icon.png') }}" class="img-shadow img-3x me-3 rounded-5"
                        alt="vizag bikes cars">
                    <div class="m-0">
                        <h5 class="mb-1 profile-name text-nowrap text-truncate">Admin</h5>
                    </div>
                </div>
                <!-- Sidebar profile ends -->
                <!-- Sidebar menu starts -->
                <div class="sidebarMenuScroll">
                    <ul class="sidebar-menu">
                        <li class="{{ request()->routeIs('admin.dashboard') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-home-6-line"></i>
                                <span class="menu-text"> Dashboard</span>
                            </a>
                        </li>
                        <li
                            class="treeview {{ request()->routeIs('navbars.*', 'navbar-subcategories.*','abouts.*', 'how-we-do.*', 'why-chooses.*','announcement.*','solutions.*','how-we-discovers.*') ? 'current-page active' : '' }}">
                            <a href="#!">
                                <i class="ri-home-5-line"></i>
                                <span class="menu-text">Home</span>
                            </a>
                            <ul class="treeview-menu">
                                <li>
                                    <a class="{{ request()->routeIs('navbars.*') ? ' active-sub' : '' }}"
                                        href="{{ route('navbars.index') }}">Navbar Category </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('navbar-subcategories.*') ? ' active-sub' : '' }}"
                                        href="{{ route('navbar-subcategories.index') }}">Navbar SubCategory </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('sliders.*') ? ' active-sub' : '' }}"
                                        href="{{ route('sliders.index') }}">Slider </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('breakings.*') ? ' active-sub' : '' }}"
                                        href="{{ route('breakings.index') }}">Breaking News </a>
                                </li>
                            </ul>
                        </li>
                         <li class=" {{ request()->routeIs('headlines.*') ? 'current-page' : '' }}">
                            <a href="{{ route('headlines.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Headline
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('world-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('world-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">World News
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('national-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('national-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">National News
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('latest-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('latest-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Latest News
                                </span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('home-galleries.*') ? 'current-page' : '' }}">
                            <a href="{{ route('home-galleries.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Home Gallery
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('world-wide24s.*') ? 'current-page' : '' }}">
                            <a href="{{ route('world-wide24s.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">World Wide 24
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('re-thinking.*') ? 'current-page' : '' }}">
                            <a href="{{ route('re-thinking.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">ReThinking 
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('sport-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('sport-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Sport News
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('grand-sports.*') ? 'current-page' : '' }}">
                            <a href="{{ route('grand-sports.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Grand Sports
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('health-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('health-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Health News
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('health-tools.*') ? 'current-page' : '' }}">
                            <a href="{{ route('health-tools.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Health Tools
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('school-reports.*') ? 'current-page' : '' }}">
                            <a href="{{ route('school-reports.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">School Reports
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('art-entertaiments.*') ? 'current-page' : '' }}">
                            <a href="{{ route('art-entertaiments.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">ART & ENTERTAINMENT
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('tv-schedules.*') ? 'current-page' : '' }}">
                            <a href="{{ route('tv-schedules.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Tv Schedule
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('extra-news.*') ? 'current-page' : '' }}">
                            <a href="{{ route('extra-news.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Extra News
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('travel.*') ? 'current-page' : '' }}">
                            <a href="{{ route('travel.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Travels
                                </span>
                            </a>
                        </li>
                         <li class=" {{ request()->routeIs('home-carousels.*') ? 'current-page' : '' }}">
                            <a href="{{ route('home-carousels.index') }}">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Home Carousel
                                </span>
                            </a>
                        </li>
                        <!-- <li
                            class="treeview {{ request()->routeIs('our-client-abouts.*', 'our-clients.*') ? 'current-page active' : '' }}">
                            <a href="#!">
                                <i class="ri-font-family"></i>
                                <span class="menu-text">Our Client Page</span>
                            </a>
                            <ul class="treeview-menu">
                                <li>
                                    <a class="{{ request()->routeIs('our-client-abouts.*') ? ' active-sub' : '' }}"
                                        href=""> Client About </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('our-clients.*') ? ' active-sub' : '' }}"
                                        href="">Our Client  </a>
                                </li>
                                
                            </ul>
                        </li> -->
                        <!-- <li
                            class="treeview {{ request()->routeIs('abouts.*', 'package-details.*') ? 'current-page active' : '' }}">
                            <a href="#!">
                                <i class="ri-honour-line"></i>
                                <span class="menu-text">About Page</span>
                            </a>
                            <ul class="treeview-menu">
                                <li>
                                    <a class="{{ request()->routeIs('abouts.*') ? ' active-sub' : '' }}"
                                        href="">About </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('who-we-are.*') ? ' active-sub' : '' }}"
                                        href="">Who-We-Are Details </a>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('service-offerings.*') ? ' active-sub' : '' }}"
                                        href="">Service Offerings </a>
                                </li>
                            </ul>
                        </li>
                        <li class=" {{ request()->routeIs('testimonials.*') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-projector-fill"></i>
                                <span class="menu-text">Testimonials Details
                                </span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('galleries.*') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-contacts-book-3-line "></i>
                                <span class="menu-text">Galleries
                                </span>
                            </a>
                        </li>
                      <li class="{{ request()->routeIs('services.*') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-product-hunt-fill"></i>
                                <span class="menu-text">Services Details</span>
                            </a>
                        </li> -->
                        {{---  <li class=" {{ request()->routeIs('faq-questions.*') ? 'current-page' : '' }}">
                            <a href="{{ route('faq-questions.index') }}">
                                <i class="ri-save-2-line"></i>
                                <span class="menu-text">Faq Questions
                                </span>
                            </a>
                        </li>--}}
                        <!-- <li class=" {{ request()->routeIs('contact-details.*') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-contacts-fill"></i>
                                <span class="menu-text"> Contact Details
                                </span>
                            </a>
                        </li> 
                        <li class=" {{ request()->routeIs('admin.enquiry-details') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-folder-image-line"></i>
                                <span class="menu-text"> Enquiry Message
                                </span>
                            </a>
                        </li>
                        <li class=" {{ request()->routeIs('admin.contact-details') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-contacts-fill"></i>
                                <span class="menu-text"> Contact  Message
                                </span>
                            </a>
                        </li>  -->
                        <li
                            class="treeview {{ request()->routeIs('seosettings.*', 'site-settings.*', 'admin.change-password', 'sociallinks.*', 'metatags.*') ? 'current-page active' : '' }}">
                            <a href="#!">
                                <i class="ri-settings-fill"></i>
                                <span class="menu-text">Settings</span>
                            </a>
                             <ul class="treeview-menu">
                                <!-- <li>
                                    <a class="{{ request()->routeIs('seosettings.*') ? ' active-sub' : '' }}"
                                        href="">SEO Setting</a>
                                </li> -->
                                <li>
                                    <a class="{{ request()->routeIs('site-settings.*') ? ' active-sub' : '' }}"
                                        href="{{ route('admin.settings.index') }}">Site Settings</a>
                                </li>
                                <!-- <li>
                                    <a class="{{ request()->routeIs('metatags.*') ? ' active-sub' : '' }}"
                                        href="">Meta Tags </a>
                                </li>  -->
                                <li>
                                    <a class="{{ request()->routeIs('admin.change-password') ? ' active-sub' : '' }}"
                                        href="{{ route('admin.password.change') }}">Change Password</a>
                                </li>
                            </ul>
                        </li> 
                        <li class="{{ request()->routeIs('admin.logs-details') ? 'current-page' : '' }}">
                            <a href="">
                                <i class="ri-logout-circle-r-fill"></i>
                                <span class="menu-text">Admin Logs</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.logout') ? 'current-page' : '' }}">
                            <form method="POST" action="" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-link text-decoration-none w-100 text-start">
                                    <i class="ri-arrow-left-circle-fill"></i>
                                    <span class="menu-text">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar menu ends -->
            </nav>
            <!-- Sidebar wrapper ends -->
            <div class="app-container">
