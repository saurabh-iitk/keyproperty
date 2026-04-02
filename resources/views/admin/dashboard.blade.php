@include('admin.layout.header')
@include('admin.layout.navbar')
@include('admin.layout.mainsidebar')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" target="_blank"> <i
                                    class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>

                <div class="col-sm-6">
                    <h1 class="float-sm-right m-0">Dashboard </h1>

                </div>
            </div>
        </div>
    </div>

    <style>
        .ff_one {
            background-color: #ffffff;
            border-style: solid;
            border-width: 1px;
            border-color: rgb(235, 235, 235);
            border-radius: 8px;
            height: 150px;
            margin-bottom: 30px;
            position: relative;
            padding: 20px 20px 20px 25px;
        }

        .ff_one .icon {
            border-radius: 50%;
            background-color: rgba(29, 41, 62, 0.102);
            float: right;
            height: 98px;
            line-height: 100px;
            text-align: center;
            width: 93px;
        }

        .ff_one .icon span {
            color: #1d293e;
            font-size: 36px;
        }

        .ff_one.style2 .icon span {
            color: #9499da;
        }

        .ff_one.style3 .icon span {
            color: #70e06f;
        }

        .ff_one.style4 .icon span {
            color: #ff0000;
        }

        .ff_one .detais {
            padding-top: 25px;
        }

        .ff_one .detais .timer {
            font-size: 21px;
            font-family: "Nunito";
            color: #484848;
            line-height: 1.2;
        }

        .ff_one .detais p {
            font-size: 16px;
            font-family: "Nunito";
            color: rgb(119, 119, 119);
            margin-bottom: 0;
        }

        .ff_one.style2 .icon {
            background-color: rgba(148, 153, 218, 0.149);
        }

        .ff_one.style3 .icon {
            background-color: rgb(140 251 40 / 15%);
        }

        .ff_one.style4 .icon {
            background-color: rgba(255, 188, 125, 0.149);
        }

        .application_statics {
            border-radius: 5px;
            background-color: #ffffff;
            -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            -moz-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            padding: 30px;
            position: relative;
        }

        .application_statics h4 {
            font-family: "Nunito";
            color: #484848;
            font-weight: bold;
            line-height: 1.2;
        }

        .recent_job_activity {
            border-radius: 5px;
            background-color: #ffffff;
            -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            -moz-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            padding: 30px;
        }

        .recent_job_activity h4 {
            color: #484848;
            font-size: 18px;
            font-family: "Nunito";
            font-weight: bold;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .recent_job_activity .grid {
            margin-bottom: 25px;
        }

        .recent_job_activity .grid ul.bb_none {
            border-bottom: none;
        }

        .recent_job_activity .grid ul li:first-child {
            border-radius: 50%;
            background-color: rgb(255, 232, 233);
            height: 45px;
            line-height: 45px;
            margin-right: 15px;
            text-align: center;
            width: 45px;
        }

        .recent_job_activity .grid ul li:first-child .icon {
            color: #ff5a5f;
            font-size: 20px;
        }

        .recent_job_activity .grid ul li p {
            font-size: 14px;
            font-family: "Nunito";
            color: #484848;
            line-height: 1.714;
            margin-bottom: 0;
        }

        .dashboard_sidebar_menu {
            position: relative;
            z-index: 9999;
        }

        .sidebar-menu {
            background-color: #1d293e;
            bottom: 0;
            height: auto;
            left: 0;
            margin: 0;
            overflow-x: hidden;
            overflow-y: scroll;
            position: fixed;
            top: 0;
            width: 295px;
            z-index: 9;
        }

        .sidebar-menu::-webkit-scrollbar {
            border-radius: 6px;
            margin-top: 15px;
            margin-right: 10px;
            width: 6px;
            z-index: 3;
        }

        .sidebar-menu::-webkit-scrollbar * {
            background: transparent;
            border-radius: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background-color: #1d293e;
            border-radius: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background-color: #1d293e !important;
            border-radius: 6px;
        }

        .sidebar-menu li {
            position: relative;
            margin: 0;
            padding: 0;
        }

        .sidebar-menu li a {
            border-left: 2px solid transparent;
            color: rgb(138, 153, 179);
            display: block;
            font-size: 14px;
            font-family: "Nunito";
            line-height: 3.571;
            padding: 0 15px;
        }

        .sidebar-menu li a .fa {
            width: 20px;
        }

        .sidebar-menu li a span {
            padding-left: 10px;
        }

        .sidebar-menu li:hover a,
        .sidebar-menu li.active a {
            color: #ffffff;
            background-color: #172133;
            border-left-color: #ff5a5f;
        }

        .sidebar-menu li .treeview-menu {
            margin: 0;
            background-color: #172133;
        }

        .sidebar-menu li .label,
        .sidebar-menu li .badge {
            margin-top: 3px;
            margin-right: 5px;
        }

        .sidebar-menu li.header {
            background-color: #24324a;
            color: #ffffff;
            font-family: "Nunito";
            font-size: 28px;
            font-weight: bold;
            line-height: 1.2;
            padding: 20px 0 10px 30px;
            text-align: left;
        }

        .sidebar-menu li a .fa-angle-down {
            width: auto;
            height: auto;
            padding: 0;
            margin-right: 10px;
            margin-top: 18px;
        }

        .sidebar-menu li.active a .fa-angle-down {
            -webkit-transform: rotate(-180deg);
            -moz-transform: rotate(-180deg);
            -o-transform: rotate(-180deg);
            transform: rotate(-180deg);
        }

        .sidebar-menu li.active .treeview-menu {
            display: block;
        }

        .sidebar-menu a {
            color: #b8c7ce;
            text-decoration: none;
        }

        .sidebar-menu .treeview-menu {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu .treeview-menu .treeview-menu {
            padding-left: 20px;
        }

        .sidebar-menu .treeview-menu li {
            margin: 0;
        }

        .sidebar-menu .treeview-menu li a {
            color: rgb(138, 153, 179);
            display: block;
            font-size: 14px;
            font-family: "Nunito";
            line-height: 2.5;
            padding-left: 30px;
        }

        .sidebar-menu .treeview-menu li a .fa {
            width: 20px;
        }

        .sidebar-menu .treeview-menu li a i {
            font-size: 8px;
        }

        .sidebar-menu .treeview-menu li a .fa-angle-down,
        .sidebar-menu .treeview-menu li a .fa-angle-up {
            width: auto;
        }

        .sidebar-menu .treeview-menu li.active a,
        .sidebar-menu .treeview-menu li a:hover {
            color: #fff;
        }

        .sidebar-menu .title {
            font-size: 16px;
            font-family: "Nunito";
            color: rgb(96, 112, 140);
            line-height: 1.5;
            margin-top: 30px;
            padding-left: 15px;
        }

        /*== sidebar about widget ==*/
        .siderbar_contact_widget h4 {
            font-size: 20px;
            font-family: "Nunito SemiBold";
            color: #484848;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .siderbar_contact_widget p {
            font-size: 15px;
            font-family: "Open Sans";
            color: rgb(126, 126, 126);
            margin-bottom: 0;
            line-height: 2.667;
        }

        .siderbar_contact_widget .scw_social_icon li a {
            font-size: 16px;
            font-family: "FontAwesome";
            color: rgb(126, 126, 126);
            line-height: 1.2;
        }

        /*== Pricing SLider ==*/
        .cl_pricing_slider {
            position: relative;
            padding: 0 10px;
        }

        .cl_pricing_slider p {
            margin-bottom: 0;
        }

        .cl_pricing_slider div#slider-range {
            background-color: #dfdfdf;
            border-radius: 3px;
            height: 6px;
            margin-bottom: 25px;
            margin-top: 25px;
        }

        .cl_pricing_slider .ui-slider-range.ui-corner-all.ui-widget-header {
            background-color: #ff5a5f;
        }

        .cl_pricing_slider span.ui-slider-handle.ui-corner-all.ui-state-default {
            background-color: #fff;
            border: 2px solid #ff5a5f;
            border-radius: 50%;
            height: 18px;
            outline: none;
            top: -7px;
            width: 18px;
        }

        .cl_pricing_slider .sl_input {
            background-color: transparent;
            border: none;
            color: #221f1f;
            text-align: center;
        }

        .cl_pricing_slider .sl_input:focus {
            box-shadow: none;
            outline: none;
        }

        .cl_skill_checkbox .content.ui_kit_checkbox {
            border-radius: 6px;
            height: 250px;
            overflow: hidden scroll;
            text-align: left;
        }

        .cl_skill_checkbox .content.ui_kit_checkbox::-webkit-scrollbar {
            border-radius: 6px;
            margin-top: 15px;
            margin-right: 10px;
            width: 6px;
            z-index: 3;
        }

        .cl_skill_checkbox .content.ui_kit_checkbox::-webkit-scrollbar * {
            background: transparent;
            border-radius: 6px;
        }

        .cl_skill_checkbox .content.ui_kit_checkbox::-webkit-scrollbar-track {
            background-color: #dfdfdf;
            border-radius: 6px;
        }

        .cl_skill_checkbox .content.ui_kit_checkbox::-webkit-scrollbar-thumb {
            background-color: #a2a2a2 !important; // manage scrollbar thumb background color here
            border-radius: 6px;
        }

        /*== Profile Avatar ==*/
        .wrap-custom-file {
            position: relative;
            display: inline-block;
            width: 260px;
            height: 260px;
            text-align: center;
        }

        .wrap-custom-file input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 2px;
            height: 2px;
            overflow: hidden;
            opacity: 0;
        }

        .wrap-custom-file label {
            z-index: 1;
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            right: 0;
            width: 100%;
            overflow: hidden;
            cursor: pointer;
            background-image: url(../images/team/upload_photo.jpg);
            border-radius: 5px;
            -webkit-transition: -webkit-transform 0.4s;
            transition: -webkit-transform 0.4s;
            transition: transform 0.4s;
            transition: transform 0.4s, -webkit-transform 0.4s;
        }

        .wrap-custom-file label span {
            border-radius: 8px;
            background-color: #ffffff;
            -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            -moz-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            -o-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.09);
            bottom: 20px;
            color: #484848;
            font-size: 14px;
            font-family: "Nunito";
            line-height: 2.2;
            height: 50px;
            left: 20px;
            position: absolute;
            width: 160px;
        }

        .wrap-custom-file label i {
            color: #ff5a5f;
            display: inline-block;
            font-size: 20px;
            margin-right: 5px;
            -webkit-transform: rotate(-180deg);
            -moz-transform: rotate(-180deg);
            -o-transform: rotate(-180deg);
            transform: rotate(-180deg);
        }

        .wrap-custom-file label.file-ok {
            background-size: cover;
            background-position: center;
        }

        .wrap-custom-file label.file-ok span {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 0.3rem;
            font-size: 1.1rem;
            color: #ffffff;
            background-color: rgba(36, 65, 231, 0.9);
        }

        .wrap-custom-file label.file-ok .fa {
            display: none;
        }

        .avatar-upload {
            position: relative;
        }

        .avatar-upload .avatar-edit {
            position: absolute;
            right: 0;
            top: 0;
            width: 27%;
        }

        .avatar-upload .avatar-edit input {
            display: none;
        }

        .avatar-upload .avatar-edit input+label {
            height: 50px;
            border-radius: 8px;
            background-color: rgb(29, 41, 62);
            cursor: pointer;
            font-size: 16px;
            font-family: "Nunito";
            color: rgb(255, 255, 255);
            font-weight: bold;
            line-height: 30px;
            position: absolute;
            top: 0;
            width: 100%;
            -webkit-transition: all .3s ease-in-out;
            -moz-transition: all .3s ease-in-out;
            -o-transition: all .3s ease-in-out;
            transition: all .3s ease-in-out;
        }

        .avatar-upload .avatar-edit input+label:hover {
            background-color: #ffffff;
            border: 1px solid #ff5a5f;
        }

        .avatar-upload .avatar-edit input+label:hover:after {
            color: #ff5a5f;
        }

        .avatar-upload .avatar-edit input+label::after {
            content: "Upload";
            color: #ffffff;
            position: absolute;
            top: 10px;
            left: 0;
            right: 0;
            text-align: center;
            margin: auto;
        }

        .avatar-upload .avatar-preview {
            height: 50px;
            left: 0;
            position: absolute;
            width: 70%;
        }

        .avatar-upload #imagePreview {
            background-color: #ffffff;
            border: 1px solid #ebebeb;
            border-radius: 8px;
            height: 100%;
        }

        .portfolio_item {
            border-radius: 8px;
            background-color: rgb(247, 247, 247);
            height: 200px;
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
            width: 200px;
        }

        .portfolio_item img {
            height: 200px;
            width: 200px;
        }

        .portfolio_item .edu_stats_list {
            border-radius: 8px;
            background-color: rgb(255, 90, 95);
            cursor: pointer;
            height: 35px;
            line-height: 35px;
            position: absolute;
            right: 10px;
            text-align: center;
            top: 10px;
            width: 35px;
        }

        .portfolio_item .edu_stats_list span {
            color: rgb(255, 255, 255);
        }

        .resume_uploader .upload input[type="file"] {
            display: none;
        }

        .resume_uploader .upload-path {
            border: 1px solid #ebebeb;
            border-radius: 8px;
            flex: 1;
            height: 50px;
            margin-right: 20px;
            outline: none;
            padding-left: 20px;
            width: 70%;
        }

        .resume_uploader .upload {
            border-radius: 8px;
            border: 1px solid rgb(29, 41, 62);
            background-color: rgb(29, 41, 62);
            color: #ffffff;
            cursor: pointer;
            display: block;
            font-size: 16px;
            font-family: "Nunito";
            height: 50px;
            line-height: 50px;
            margin-top: 0;
            outline: 0;
            position: relative;
            text-align: center;
            width: 200px;
            -webkit-transition: all 0.3s ease 0s;
            -moz-transition: all 0.3s ease 0s;
            -o-transition: all 0.3s ease 0s;
            transition: all 0.3s ease 0s;
        }

        .resume_uploader .upload:hover {
            background-color: #ffffff;
            border: 1px solid #ff5a5f;
            color: #ff5a5f;
        }

        .resume_uploader .upload:active {
            background-color: #ffffff;
        }
    </style>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-info">
                        <div class="card-body">
                            @if (in_array('superadmin', Session::get('permissions')->toArray()))
                                <div class="row">
                                    <div class="col-lg-12 mb10">
                                        <div class="breadcrumb_content style2">
                                            <h2 class="breadcrumb_title">Welcome, {{ Auth::user()->name }}!</h2>
                                            <p>We are glad to see you again.!</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one">
                                            <div class="icon"><span class="flaticon-home"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $property_count }}</div>
                                                <p>All Properties</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style2">
                                            <div class="icon"><span class="flaticon-user"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $user_count }}</div>
                                                <p>All Users</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style3">
                                            <div class="icon"><span class="flaticon-user"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $paid_user_count }}</div>
                                                <p>Paid Users</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style4">
                                            <div class="icon"><span class="flaticon-heart"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $fav_count }}</div>
                                                <p>All Favorites</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @else
                                <div class="row">
                                    <div class="col-lg-12 mb10">
                                        <div class="breadcrumb_content style2">
                                            <h2 class="breadcrumb_title">Welcome, {{ Auth::user()->name }}!</h2>
                                            <p>We are glad to see you again.!</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one">
                                            <div class="icon"><span class="flaticon-home"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $listed_property }}</div>
                                                <p>Listed Properties</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style2">
                                            <div class="icon"><span class="flaticon-view"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ ucfirst($package_status) }}</div>
                                                <p>Package Status</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style3">
                                            <div class="icon"><span class="flaticon-envelope"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $my_leads }}</div>
                                                <p>My Leads</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3">
                                        <div class="ff_one style4">
                                            <div class="icon"><span class="flaticon-heart"></span></div>
                                            <div class="detais">
                                                <div class="timer">{{ $my_fav_count }}</div>
                                                <p>My Favorites</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@include('admin.layout.footer')
