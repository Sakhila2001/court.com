<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="#">
                <img alt="image" src="{{url('')}}/assets/img/logo_n.png" class="header-logo" />
                <span class="logo-name">Court</span>
            </a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            @php
                $PermissionUser = App\Models\PermissionRoleModel::getPermission('User', Auth::user()->role_id);
                $PermissionRole = App\Models\PermissionRoleModel::getPermission('Role', Auth::user()->role_id);
                $PermissionHighCourt = App\Models\PermissionRoleModel::getPermission('High Court', Auth::user()->role_id);
                $PermissionTemporaryBench = App\Models\PermissionRoleModel::getPermission('Temporary Bench', Auth::user()->role_id);
                $PermissionDistrictCourt = App\Models\PermissionRoleModel::getPermission('District Court', Auth::user()->role_id);
                $PermissionJudge = App\Models\PermissionRoleModel::getPermission('Judge', Auth::user()->role_id);
                
                $PermissionDistrictJudge = App\Models\PermissionRoleModel::getPermission('District Judge', Auth::user()->role_id);
                $PermissionCase = App\Models\PermissionRoleModel::getPermission('Case', Auth::user()->role_id);
                $PermissionCaseCategory = App\Models\PermissionRoleModel::getPermission('Case Category', Auth::user()->role_id);
                $PermissionCaseSubCategory = App\Models\PermissionRoleModel::getPermission('Case Sub Category', Auth::user()->role_id);
                $PermissionAccused = App\Models\PermissionRoleModel::getPermission('Accused', Auth::user()->role_id);
                $PermissionAccusedSlide = App\Models\PermissionRoleModel::getPermission('Accused Slide', Auth::user()->role_id);
                $PermissionCaseSlide = App\Models\PermissionRoleModel::getPermission('Case Slide', Auth::user()->role_id);
                $PermissionJudgement = App\Models\PermissionRoleModel::getPermission('Judgement', Auth::user()->role_id);
                $PermissionUserSide = App\Models\PermissionRoleModel::getPermission('UserSide', Auth::user()->role_id);                
                $PermissionSetting = App\Models\PermissionRoleModel::getPermission('Setting', Auth::user()->role_id);
            @endphp

            <!-- Dashboard Item -->
            <li class="dropdown">
                <a href="{{ url('supreme/dashboard') }}"
                    class="nav-link @if(Request::is('supreme/dashboard')) active @endif">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                </a>
            </li>
           


          <!-- User Manage Dropdown -->
@if(!empty($PermissionHighCourt) || !empty($PermissionTemporaryBench) || !empty($PermissionDistrictCourt))
    <li
        class="dropdown @if(Request::segment(2) == 'high_court' || Request::segment(2) == 'temporary_bench' || Request::segment(2) == 'district_court') menu-is-opening menu-open @endif">
        <a href="#"
            class="menu-toggle nav-link @if(Request::segment(2) == 'high_court' || Request::segment(2) == 'temporary_bench' || Request::segment(2) == 'district_court') active @endif">
            <i data-feather="home"></i><span>Court Manage</span>
        </a>
        <ul class="dropdown-menu">
            @if(!empty($PermissionHighCourt))
                <li><a href="{{url('supreme/high_court/list')}}"
                        class="nav-link @if(Request::segment(2) == 'high_court') active @endif">High Court</a></li>
            @endif
            @if(!empty($PermissionTemporaryBench))
                <li><a href="{{url('supreme/temporary_bench/list')}}"
                        class="nav-link @if(Request::segment(2) == 'temporary_bench') active @endif">Temporary
                        Bench</a></li>
            @endif
            @if(!empty($PermissionDistrictCourt))
                <li><a href="{{url('supreme/district_court/list')}}"
                        class="nav-link @if(Request::segment(2) == 'district_court') active @endif">District
                        Court</a></li>
            @endif
        </ul>
    </li>
@endif


@if(!empty($PermissionJudge) || !empty($PermissionDistrictJudge))


            <li
                class="dropdown @if(Request::segment(2) == 'judge' || Request::segment(2) == 'district_judge') menu-is-opening menu-open @endif">
                <a href="#"
                    class="menu-toggle nav-link @if(Request::segment(2) == 'judge' || Request::segment(2) == 'district_judge') active @endif">
                    <i data-feather="users"></i><span>Judge Team</span>
                </a>
                <ul class="dropdown-menu">
                @if(!empty($PermissionJudge))

                    <li><a href="{{url('supreme/judge/list')}}"
                            class="nav-link @if(Request::segment(2) == 'judge') active @endif">Judge</a></li>
                @endif
                @if(!empty($PermissionDistrictJudge))

                    <li><a href="{{url('supreme/district_judge/list')}}"
                            class="nav-link @if(Request::segment(2) == 'district_judge') active @endif">District Judge</a></li>
                @endif
                </ul>
            </li>
@endif
  @if(!empty($PermissionCaseCategory) || !empty($PermissionCaseSubCategory) || !empty($PermissionCase))

            <li
                class="dropdown @if(Request::segment(2) == 'case_category' || Request::segment(2) == 'case_subcategory' || Request::segment(2) == 'case') menu-is-opening menu-open @endif">
                <a href="#"
                    class="menu-toggle nav-link @if(Request::segment(2) == 'case_category' || Request::segment(2) == 'case_subcategory' || Request::segment(2) == 'case') active @endif">
                    <i data-feather="file"></i><span>Case Manage</span>
                </a>
                <ul class="dropdown-menu">
                @if(!empty($PermissionCaseCategory))

                    <li><a href="{{url('supreme/case_category/list')}}"
                            class="nav-link @if(Request::segment(2) == 'case_category') active @endif">Case Category</a></li>
                @endif
                @if(!empty($PermissionCaseSubCategory))

                    <li><a href="{{url('supreme/case_subcategory/list')}}"
                            class="nav-link @if(Request::segment(2) == 'case_subcategory') active @endif">Case Sub Category</a></li>
                @endif
                @if(!empty($PermissionCase))

                    <li><a href="{{url('supreme/case/list')}}"
                            class="nav-link @if(Request::segment(2) == 'case') active @endif">Case list 
                            Court</a></li>
                @endif
                </ul>
            </li>
@endif
            
            @if(!empty($PermissionAccused) || !empty($PermissionJudgement))

<li
    class="dropdown @if(Request::segment(2) == 'accused' || Request::segment(2) == 'judgement') menu-is-opening menu-open @endif">
    <a href="#"
        class="menu-toggle nav-link @if(Request::segment(2) == 'accused' || Request::segment(2) == 'judgement') active @endif">
        <i data-feather="user"></i><span>Accused Manage</span>
    </a>
    <ul class="dropdown-menu">
    @if(!empty($PermissionAccused))

        <li><a href="{{url('supreme/accused/list')}}"
                class="nav-link @if(Request::segment(2) == 'accused') active @endif">Accused</a></li>
    @endif
    @if(!empty($PermissionJudgement))

        <li><a href="{{url('supreme/judgement/list')}}"
                class="nav-link @if(Request::segment(2) == 'judgement') active @endif">Judgement</a></li>
    @endif
   
    </ul>
</li>
@endif

@if(!empty($PermissionAccusedSlide) || !empty($PermissionCaseSlide))

<li
    class="dropdown @if(Request::segment(2) == 'accused_slide' || Request::segment(2) == 'case_slide' ) menu-is-opening menu-open @endif">
    <a href="#"
        class="menu-toggle nav-link @if(Request::segment(2) == 'accused_slide' || Request::segment(2) == 'case_slide' ) active @endif">
        <i data-feather="external-link"></i><span>Slide</span>
    </a>
    <ul class="dropdown-menu">
            @if(!empty($PermissionCaseSlide))

        <li><a href="{{url('supreme/case_slide/list')}}"
                class="nav-link @if(Request::segment(2) == 'case_slide') active @endif">Case Slide</a></li>
        @endif
    @if(!empty($PermissionAccusedSlide))

        <li><a href="{{url('supreme/accused_slide/list')}}"
                class="nav-link @if(Request::segment(2) == 'accused_slide') active @endif">Accused Slide</a></li>
    @endif
    
    
    </ul>
</li>
@endif
            @if(!empty($PermissionRole) || !empty($PermissionUser))


               <!-- Role and Permission Manage Dropdown -->
            <li
                class="dropdown @if(Request::segment(2) == 'role' || Request::segment(2) == 'user' ) menu-is-opening menu-open @endif">
                <a href="#"
                    class="menu-toggle nav-link @if(Request::segment(2) == 'role' || Request::segment(2) == 'user' ) active @endif">
                    <i data-feather="home"></i><span>Role/Permission Manage</span>
                </a>
                <ul class="dropdown-menu">
                @if(!empty($PermissionRole))

                    <li><a href="{{url('supreme/role')}}"
                            class="nav-link @if(Request::segment(2) == 'role') active @endif">Role & Permission</a></li>
                @endif
              
                @if(!empty($PermissionUser))

                    <li><a href="{{url('supreme/user/list')}}"
                            class="nav-link @if(Request::segment(2) == 'user') active @endif">User</a></li>
                @endif
               
                </ul>
            </li>
@endif

                                    @if(!empty($PermissionUserSide))

                        <li class="dropdown">
                            <a href="{{ url('supreme/userSide/list') }}"
                                class="nav-link @if(Request::is('supreme/userSide')) active @endif">
                                <i data-feather="user"></i>
                                <span>User Side</span>
                            </a>
                        </li>
                        @endif


            @if(!empty($PermissionSetting))

                <li class="dropdown">
                    <a href="{{ url('supreme/setting/index') }}"
                        class="nav-link @if(Request::is('supreme/setting/index')) active @endif">
                        <i data-feather="settings"></i>
                        <span>Setting</span>
                    </a>
                </li>
            @endif

        </ul>
    </aside>
</div>
<style>
    /* Light Blue Highlight on Active Sidebar Items */
    .sidebar-menu .nav-link.active {
        background-color: #f0f3ff;
        /* Light Blue */
        color: #6777ef;
        /* Blue text for better contrast */
    }

    .sidebar-menu .nav-link.active i {
        color: white;
        /* Icon color change when active */
    }

    /* Remove background color for active dropdown menu items */
    .sidebar-menu .dropdown-menu .nav-link.active {
        background-color: transparent;
        /* No background color */
        color: black;
        /* Keep text color black */
    }

    /* Optional: Add hover effect for better interactivity */
    .sidebar-menu .nav-link:hover {
        background-color: #f0f3ff;
        /* Slightly lighter blue for hover effect */
    }

    .sidebar-menu .dropdown-menu .nav-link:hover {
        background-color: #D3E6F5;
        /* Slightly different hover effect for dropdown items */
    }
</style>

<script>
    document.querySelectorAll('.menu-toggle').forEach(function (menu) {
        menu.addEventListener('click', function (e) {
            const currentDropdown = menu.nextElementSibling;

            // Close all other dropdowns
            document.querySelectorAll('.dropdown-menu.show').forEach(function (dropdown) {
                if (dropdown !== currentDropdown) {
                    dropdown.classList.remove('show'); // Close the dropdown
                }
            });

            // Toggle the current dropdown visibility
            if (currentDropdown && currentDropdown.classList.contains('dropdown-menu')) {
                currentDropdown.classList.toggle('show');
            }
        });
    });

    // Keep the dropdown open for active items (user or role)
    document.addEventListener('DOMContentLoaded', function () {
        // Check if the dropdown menu is active
        const activeDropdown = document.querySelector('.dropdown.menu-is-opening');
        if (activeDropdown) {
            const dropdownMenu = activeDropdown.querySelector('.dropdown-menu');
            if (dropdownMenu) {
                dropdownMenu.classList.add('show'); // Ensure the dropdown stays open
            }
        }
    });
</script>
