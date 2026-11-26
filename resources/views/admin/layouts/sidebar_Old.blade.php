<!-- Sidebar -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Brand Logo -->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex justify-content-center align-items-center">
            <img src="{{ asset('public/img/logowhite.png') }}" alt="AdminLTE Logo"
                 class="img-fluid brand-image shadow" style="max-height: 60px;">
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fa-regular fa-circle"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

              <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Home page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('hero.form') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Banner Section</p></a></li>
                        <li class="nav-item">
                            <a href="{{ route('admin.enquiries.index') }}" class="nav-link {{ request()->is('admin/enquiries*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-envelope"></i>
                                <p>Manage Enquiries</p>
                            </a>
                        </li>
                        

                        <li class="nav-item">
                            <a href="{{ route('admin.trending.index') }}" 
                            class="nav-link {{ request()->is('admin/trending*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-fire text-danger"></i>
                                <p>
                                    Manage Trending
                                    <span class="right badge badge-danger">Hot</span>
                                </p>
                            </a>
                        </li>

                        <li class="nav-item"><a href="{{ route('admin.aboutus.form') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>About Us</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.milestones.form') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Milestone</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.chooseus.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Why Choose Us</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.reviews.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Reviews</p></a></li>
                    </ul>
                </li>

 <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Property
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                       <li class="nav-item"><a href="{{ route('admin.property-types.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Property-type</p></a></li>
                       {{-- locations --}}
                       <li class="nav-item"><a href="{{ route('locations.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Locations</p></a></li>
                       
                        <li class="nav-item"><a href="{{ route('admin.properties.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Properties</p></a></li>
                        {{-- property_banner.index        --}}
                        <li class="nav-item"><a href="{{ route('admin.property_banner.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Property Banner</p></a></li>
                    
                    </ul>


                    
                </li>


                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            About us page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                       
                        <li class="nav-item"><a href="{{ route('admin.about.edit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>About</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.leadership.edit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Leadership</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.partners.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Partners</p></a></li>

                         <li class="nav-item"><a href="{{ route('admin.team.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Team Section</p></a></li>
                    </ul>
                </li>

                    <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Service page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                       
                        <li class="nav-item"><a href="{{ route('admin.service-title.edit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Service Title</p></a></li>
                                    
                    {{-- services --}}
                    <li class="nav-item"><a href="{{ route('admin.services.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Services</p></a></li> 

                    </ul>


                </li>

                    <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            About us page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                       
                        <li class="nav-item"><a href="{{ route('admin.about.edit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>About</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.leadership.edit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Leadership</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.partners.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Partners</p></a></li>

                         <li class="nav-item"><a href="{{ route('admin.team.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Team Section</p></a></li>
                    </ul>
                </li>

                {{-- Carrers --}}

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Carrers
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.applications.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Applications</p></a></li>
                        {{-- Current Openings --}}
                       <li class="nav-item"><a href="{{ route('admin.jobs.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Current Openings</p></a></li>

                       {{-- careers --}}
                       <li class="nav-item"><a href="{{ route('admin.career.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Banner & Team Section</p></a></li>
                    </ul>

                    {{-- Manage Contacts --}}
                    <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Manage Contacts
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.contacts.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Contacts</p></a></li>
                        {{-- contact-page --}}

                        <li class="nav-item"><a href="{{ route('admin.contact.index') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Contact Page</p></a></li>
                    </ul>

             

                <!-- Authentication -->
                <li class="nav-header">AUTHENTICATION</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Login & Register
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.login.submit') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Login</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.register') }}" class="nav-link"><i class="fa-regular fa-circle nav-icon"></i> <p>Register</p></a></li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
