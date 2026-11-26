<!-- Sidebar -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Brand Logo -->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex justify-content-center align-items-center">
            <img src="{{ asset('public/images/neslogo2.png') }}" alt="NESTROV Logo"
                 class="img-fluid brand-image shadow" style="max-height: 60px;">
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <!-- 1. Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fa-regular fa-circle"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- 2. Home Page Module -->
                <li class="nav-item {{ request()->routeIs('hero.*', 'admin.enquiries.*', 'admin.trending.*', 'admin.aboutus.*', 'admin.milestones.*', 'admin.chooseus.*', 'admin.reviews.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('hero.*', 'admin.enquiries.*', 'admin.trending.*', 'admin.aboutus.*', 'admin.milestones.*', 'admin.chooseus.*', 'admin.reviews.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-house"></i>
                        <p>
                            Home page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('hero.form') }}" class="nav-link {{ request()->routeIs('hero.form') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Banner Section</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.enquiries.index') }}" class="nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}"><i class="nav-icon fa fa-envelope"></i> <p>Manage Enquiries</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.trending.index') }}" class="nav-link {{ request()->routeIs('admin.trending.*') ? 'active' : '' }}"><i class="nav-icon fa fa-fire"></i> <p>Manage Trending</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.aboutus.form') }}" class="nav-link {{ request()->routeIs('admin.aboutus.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>About Us</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.milestones.form') }}" class="nav-link {{ request()->routeIs('admin.milestones.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Milestone</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.chooseus.index') }}" class="nav-link {{ request()->routeIs('admin.chooseus.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Why Choose Us</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Reviews</p></a></li>
                    </ul>
                </li>

                <!-- 3. Property Module -->
                <li class="nav-item {{ request()->routeIs('admin.property-types.*', 'locations.*', 'admin.properties.*', 'admin.property_banner.*', 'admin.countries.*', 
    'admin.states.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.property-types.*', 'locations.*', 'admin.properties.*', 'admin.property_banner.*','admin.countries.*', 'admin.states.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-building"></i>
                        <p>
                            Property
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.property-types.index') }}" class="nav-link {{ request()->routeIs('admin.property-types.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Property-type</p></a></li>
                        
                         {{-- Countries --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.countries.index') }}" class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                                <i class="fa-regular fa-circle nav-icon"></i> 
                                <p>Countries</p>
                            </a>
                        </li>

                        {{-- States --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.states.index') }}" class="nav-link {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
                                <i class="fa-regular fa-circle nav-icon"></i> 
                                <p>States</p>
                            </a>
                        </li>
                        
                        <li class="nav-item"><a href="{{ route('locations.index') }}" class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Locations</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.properties.index') }}" class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Properties</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.property_banner.index') }}" class="nav-link {{ request()->routeIs('admin.property_banner.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Property Banner</p></a></li>

                        {{-- property_enquiries.index --}}
                        <li class="nav-item"><a href="{{ route('admin.property_enquiries.index') }}" class="nav-link {{ request()->routeIs('admin.property_enquiries.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Enquiries</p></a></li>
                    </ul>
                </li>

                <!-- 4. About Us Page Module -->
               <li class="nav-item {{ request()->routeIs('admin.about.*', 'admin.leadership.*', 'admin.partners.*', 'admin.team.*', 'admin.culture.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.about.*', 'admin.leadership.*', 'admin.partners.*', 'admin.team.*','admin.culture.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-address-card"></i>
                        <p>
                            About us page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.about.edit') }}" class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>About</p></a></li>

                        {{-- /about-page --}}
                        <li class="nav-item"><a href="{{ route('admin.about.index') }}" class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>About Banner</p></a></li>

                        <li class="nav-item"><a href="{{ route('admin.leadership.edit') }}" class="nav-link {{ request()->routeIs('admin.leadership.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Leadership</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.partners.index') }}" class="nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Partners</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.team.index') }}" class="nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Team Section</p></a></li>

                        {{-- culture --}}
                        <li class="nav-item"><a href="{{ route('admin.culture.index') }}" class="nav-link {{ request()->routeIs('admin.culture.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Culture</p></a></li>
                    </ul>
                </li>

                <!-- 5. Service Page Module -->
                <li class="nav-item {{ request()->routeIs('admin.service-title.*', 'admin.services.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.service-title.*', 'admin.services.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-gears"></i>
                        <p>
                            Service page
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.service-title.edit') }}" class="nav-link {{ request()->routeIs('admin.service-title.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Service Title</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Services</p></a></li> 
                        <!-- New Service Banner Link -->
                        <li class="nav-item">
                            <a href="{{ route('admin.service_banner.index') }}" class="nav-link {{ request()->routeIs('admin.service_banner.*') ? 'active' : '' }}">
                                <i class="fa-regular fa-circle nav-icon"></i> <p>Service Banner</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 6. Careers Module -->
                <li class="nav-item {{ request()->routeIs('admin.applications.*', 'admin.jobs.*', 'admin.career.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.applications.*', 'admin.jobs.*', 'admin.career.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-briefcase"></i>
                        <p>
                            Careers
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.applications.index') }}" class="nav-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Applications</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.jobs.index') }}" class="nav-link {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Current Openings</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.career.index') }}" class="nav-link {{ request()->routeIs('admin.career.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Banner & Team Section</p></a></li>
                    </ul>
                </li>

                <!-- 7. Manage Contacts Module -->
                <li class="nav-item {{ request()->routeIs('admin.contacts.*', 'admin.contact.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.contacts.*', 'admin.contact.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-address-book"></i>
                        <p>
                            Manage Contacts
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Contacts</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.contact.index') }}" class="nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Contact Page</p></a></li>
                    </ul>
                </li>

                {{-- blogs --}}
                 <li class="nav-item {{ request()->routeIs('admin.blogs.*', 'admin.blog.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.blogs.*', 'admin.blog.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-newspaper"></i>
                        <p>
                            Blogs
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        {{-- admin.blogs.index --}}
                        <li class="nav-item"><a href="{{ route('admin.blogs.index') }}" class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Blogs</p></a></li>

                        {{-- blog_banner.index --}}
                        <li lass="nav-item"><a href="{{ route('admin.blog_banner.index') }}" class="nav-link {{ request()->routeIs('admin.blog_banner.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Blog Banner</p></a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.promotional_properties.index') }}" class="nav-link {{ request()->routeIs('admin.promotional_properties.index', 'admin.promotional_properties.create', 'admin.promotional_properties.show', 'admin.promotional_properties.edit', 'admin.promotional_properties.store', 'admin.promotional_properties.update') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-bullhorn"></i><p>Promotional Properties</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.promotional_properties.enquiries') }}" class="nav-link {{ request()->routeIs('admin.promotional_properties.enquiries') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-envelope"></i><p>Promotional Enquiries</p>
                    </a>
                </li>
                 
                   {{-- settings --}}
                <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'menu-open' : '' }}">
                    <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-gear"></i>
                        <p>
                            Settings
                        </p>
                    </a>
                </li>

                <!-- 8. Authentication -->
                <li class="nav-header">AUTHENTICATION</li>
                <li class="nav-item {{ request()->routeIs('admin.login.*', 'admin.register') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.login.*', 'admin.register') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-user-lock"></i>
                        <p>
                            Authentication
                            <i class="nav-arrow fa-solid fa-angle-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        {{-- <li class="nav-item"><a href="{{ route('admin.login.submit') }}" class="nav-link {{ request()->routeIs('admin.login.*') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Login</p></a></li> --}}
                        <li class="nav-item"><a href="{{ route('admin.register') }}" class="nav-link {{ request()->routeIs('admin.register') ? 'active' : '' }}"><i class="fa-regular fa-circle nav-icon"></i> <p>Register</p></a></li>
                        {{-- Logout --}}
                       <li class="nav-item">
                            <a href="{{ route('admin.logout') }}" class="nav-link" 
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-regular fa-circle nav-icon"></i> 
                                <p>Logout</p>
                            </a>

                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
