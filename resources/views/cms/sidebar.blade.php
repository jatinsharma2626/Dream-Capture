    <div data-simplebar>
        <!--- Sidenav Menu -->
        <ul class="side-nav">
            <li class="side-nav-title">Admin</li>

            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarUserManagement" aria-expanded="false" aria-controls="sidebarUserManagement"
                    class="side-nav-link">
                    <span class="menu-icon"><i data-lucide="users"></i></span>
                    <span class="menu-text"> User Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarUserManagement">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="{{ route('user.index') }}" class="side-nav-link">
                                <span class="menu-text">User</span>
                            </a>
                        </li>
                        {{-- <li class="side-nav-item">
                            <a href="pages-terms-conditions.html" class="side-nav-link">
                                <span class="menu-text">Terms & Conditions</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="pages-search-results.html" class="side-nav-link">
                                <span class="menu-text">Search Results</span>
                            </a>
                        </li> --}}
                    </ul>
                </div>
            </li>

            <li class="side-nav-title">Extra Pages</li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarContentManagement" aria-expanded="false" aria-controls="sidebarContentManagement"
                            class="side-nav-link">
                            <span class="menu-icon"><i data-lucide="file"></i></span>
                            <span class="menu-text"> Content Management</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarContentManagement">
                            <ul class="sub-menu">
                                <li class="side-nav-item">
                                    <a href="{{ route('blog.index') }}" class="side-nav-link">
                                        <span class="menu-text">Blogs</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('page.index') }}" class="side-nav-link">
                                        <span class="menu-text">Pages</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('project.index') }}" class="side-nav-link">
                                        <span class="menu-text">Projects</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('service.index') }}" class="side-nav-link">
                                        <span class="menu-text">Services</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('tag.index') }}" class="side-nav-link">
                                        <span class="menu-text">Tags</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('testimonial.index') }}" class="side-nav-link">
                                        <span class="menu-text">Testimonials</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('faq.index') }}" class="side-nav-link">
                                        <span class="menu-text">FAQs</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('social.index') }}" class="side-nav-link">
                                        <span class="menu-text">Socials</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('team.index') }}" class="side-nav-link">
                                        <span class="menu-text">Teams</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('our-achievement.index') }}" class="side-nav-link">
                                        <span class="menu-text">Our Achievements</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
        </ul>
        <div class="clearfix"></div>
    </div>
