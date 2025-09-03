<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */

    'title' => 'MUST SARIS',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */

    'use_ico_only' => false,
    'use_full_favicon' => true,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    */

    'logo' => '<b>MUST</b> Saris',
    'logo_img' => 'img/must_logo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'MUST Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => true,
        'img' => [
            'path' => 'img/must_logo.png',
            'alt' => 'MUST Logo',
            'class' => '',
            'width' => 120,
            'height' => 120,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'img/must_logo.png',
            'alt' => 'MUST Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout & Other Settings
    |--------------------------------------------------------------------------
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    */
    
    'menu' => [
        // Sidebar Menu Items
        ['header' => 'MAIN NAVIGATION'],

        // ADMIN MENU
        ['text' => 'Admin Dashboard', 'route'  => 'admin.dashboard', 'icon' => 'fas fa-fw fa-tachometer-alt', 'can' => 'is_admin'],
        [
            'text' => 'Manage Students',
            'route'  => 'admin.students.index',
            'icon' => 'fas fa-fw fa-users-cog',
            'can' => 'is_admin',
        ],
        // ADDED: Admin Financials Link
        [
            'text' => 'Financials',
            'route'  => 'admin.financials.index',
            'icon' => 'fas fa-fw fa-file-invoice-dollar',
            'can' => 'is_admin',
        ],
        [
            'text' => 'Manage Announcements',
            'route'  => 'admin.announcements.index',
            'icon' => 'fas fa-fw fa-bullhorn',
            'can' => 'is_admin',
        ],
        ['text' => 'Manage Modules', 'route'  => 'admin.modules.index', 'icon' => 'fas fa-fw fa-book', 'can' => 'is_admin'],
        ['text' => 'Add New Grade', 'route'  => 'admin.grades.create', 'icon' => 'fas fa-fw fa-plus-circle', 'can' => 'is_admin'],
        ['text' => 'Registration Control', 'route' => 'admin.registration.control', 'icon' => 'fas fa-fw fa-toggle-on', 'can' => 'is_admin'],
        ['text' => 'Results Control', 'route' => 'admin.results.control', 'icon' => 'fas fa-fw fa-poll', 'can' => 'is_admin'],

        // STUDENT MENU
        ['text' => 'My Dashboard', 'route'  => 'student.dashboard', 'icon' => 'fas fa-fw fa-user-graduate', 'can' => 'is_student'],
        ['text' => 'Module Registration', 'route'  => 'student.modules.register.index', 'icon' => 'fas fa-fw fa-edit', 'can' => 'is_student'],
        // ADDED: Student Fee Statement Link
        [
            'text' => 'My Fee Statement',
            'route'  => 'student.financials.show',
            'icon' => 'fas fa-fw fa-dollar-sign',
            'can' => 'is_student',
        ],

        // COMMON ACCOUNT SETTINGS
        ['header' => 'ACCOUNT SETTINGS'],
        ['text' => 'Profile', 'route'  => 'profile.edit', 'icon' => 'fas fa-fw fa-user-cog'],
        ['text' => 'Logout', 'route'  => 'logout', 'icon'  => 'fas fa-fw fa-sign-out-alt', 'method' => 'POST'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    */
    
    'plugins' => [
        'Datatables' => ['active' => false, 'files' => []],
        'Select2' => ['active' => false, 'files' => []],
        'Chartjs' => ['active' => false, 'files' => []],
        'Sweetalert2' => ['active' => false, 'files' => []],
        'Pace' => ['active' => false, 'files' => []],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    */
    
    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */
    
    'livewire' => false,
];