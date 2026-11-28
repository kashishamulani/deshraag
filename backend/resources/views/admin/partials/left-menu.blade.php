@php
    // section is open/active when the current route matches any pattern
    $on  = fn (...$p) => request()->routeIs(...$p);
    $cls = fn (...$p) => request()->routeIs(...$p) ? 'active' : '';
    $sub = fn (...$p) => request()->routeIs(...$p) ? 'current-page' : '';
    $dsp = fn (...$p) => request()->routeIs(...$p) ? 'display:block' : '';
@endphp

<div class="col-md-3 left_col">
    <div class="left_col scroll-view">

        <div class="navbar nav_title" style="border: 0;">
            <a href="{{ route('admin.dashboard') }}" class="site_title"><span>Deshraag Foundation</span></a>
        </div>

        <div class="clearfix"></div>
        <br />

        <!-- sidebar menu -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <ul class="nav side-menu">

                    <li class="{{ $cls('admin.dashboard') }}">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-tachometer" aria-hidden="true"></i> Dashboard </a>
                    </li>

                    {{-- Vacancy --}}
                    <li class="{{ $cls('admin.vacancy.*') }}">
                        <a><i class="fa fa-calendar" aria-hidden="true"></i> Vacancy Master<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.vacancy.*') }}">
                            <li class="{{ $sub('admin.vacancy.create') }}"><a href="{{ route('admin.vacancy.create') }}"> Add Vacancy </a></li>
                            <li class="{{ $sub('admin.vacancy.index', 'admin.vacancy.edit') }}"><a href="{{ route('admin.vacancy.index') }}"> View Vacancy </a></li>
                        </ul>
                    </li>

                    {{-- Project / Activity --}}
                    <li class="{{ $cls('admin.project.*') }}">
                        <a><i class="fa fa-file-photo-o" aria-hidden="true"></i> Project / Activity<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.project.*') }}">
                            <li class="{{ $sub('admin.project.create') }}"><a href="{{ route('admin.project.create') }}"> Add Project / Activity </a></li>
                            <li class="{{ $sub('admin.project.index', 'admin.project.edit', 'admin.project.photos.show') }}"><a href="{{ route('admin.project.index') }}"> View Project / Activity </a></li>
                            <li class="{{ $sub('admin.project.photos') }}"><a href="{{ route('admin.project.photos') }}"> Add Photos to Project / Activity </a></li>
                        </ul>
                    </li>

                    {{-- Activity Master (disabled in old site)
                    <li>
                        <a><i class="fa fa-file-photo-o" aria-hidden="true"></i> Activity Master<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu">
                            <li><a href="{{ url('admin/activity/create') }}"> Add Activity </a></li>
                            <li><a href="{{ url('admin/activity') }}"> View Activity </a></li>
                            <li><a href="{{ url('admin/activity/photos') }}"> Add Photos to Activity </a></li>
                        </ul>
                    </li>
                    --}}

                    {{-- Photo Gallery --}}
                    <li class="{{ $cls('admin.photogallery.*') }}">
                        <a><i class="fa fa-file-photo-o" aria-hidden="true"></i> Photo Gallery<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.photogallery.*') }}">
                            <li class="{{ $sub('admin.photogallery.create') }}"><a href="{{ route('admin.photogallery.create') }}"> Add Photos </a></li>
                            <li class="{{ $sub('admin.photogallery.index', 'admin.photogallery.show', 'admin.photogallery.edit') }}"><a href="{{ route('admin.photogallery.index') }}"> View Photos </a></li>
                        </ul>
                    </li>

                    {{-- Blogs --}}
                    <li class="{{ $cls('admin.blog.*') }}">
                        <a><i class="fa fa-pencil-square" aria-hidden="true"></i> Blogs<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.blog.*') }}">
                            <li class="{{ $sub('admin.blog.create') }}"><a href="{{ route('admin.blog.create') }}"> Add Blog </a></li>
                            <li class="{{ $sub('admin.blog.index', 'admin.blog.edit') }}"><a href="{{ route('admin.blog.index') }}"> View Blog </a></li>
                        </ul>
                    </li>

                    {{-- Videos Gallery --}}
                    <li class="{{ $cls('admin.videogallery.*') }}">
                        <a><i class="fa fa-video-camera" aria-hidden="true"></i> Videos Gallery<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.videogallery.*') }}">
                            <li class="{{ $sub('admin.videogallery.create') }}"><a href="{{ route('admin.videogallery.create') }}"> Add Videos </a></li>
                            <li class="{{ $sub('admin.videogallery.index', 'admin.videogallery.edit') }}"><a href="{{ route('admin.videogallery.index') }}"> View Videos </a></li>
                        </ul>
                    </li>

                    {{-- Events --}}
                    <li class="{{ $cls('admin.events.*') }}">
                        <a><i class="fa fa-calendar" aria-hidden="true"></i> Events<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.events.*') }}">
                            <li class="{{ $sub('admin.events.create') }}"><a href="{{ route('admin.events.create') }}"> Add Events </a></li>
                            <li class="{{ $sub('admin.events.index', 'admin.events.edit') }}"><a href="{{ route('admin.events.index') }}"> View Events </a></li>
                        </ul>
                    </li>

                    <li class="hidden">
                        <a><i class="fa fa-bullhorn" aria-hidden="true"></i> Latest News<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu">
                            <li><a href="{{ url('admin/news/create') }}"> Add News </a></li>
                            <li><a href="{{ url('admin/news') }}"> View News </a></li>
                        </ul>
                    </li>

                    {{-- Campaign --}}
                    <li class="{{ $cls('admin.campaign.*') }}">
                        <a><i class="fa fa-bullhorn" aria-hidden="true"></i> Campaign<span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="{{ $dsp('admin.campaign.*') }}">
                            <li class="{{ $sub('admin.campaign.create') }}"><a href="{{ route('admin.campaign.create') }}"> Add Campaign </a></li>
                            <li class="{{ $sub('admin.campaign.index', 'admin.campaign.edit') }}"><a href="{{ route('admin.campaign.index') }}"> All Campaign </a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
        <!-- /sidebar menu -->

    </div>
</div>