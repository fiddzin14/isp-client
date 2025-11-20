<div id="header" class="header navbar navbar-theme navbar-fixed-top navbar-expand-lg">
    <div class="container">
        <a href="{{ route('frontend.index')}}" class="navbar-brand">
            @if(config('main.use_logo_image'))
            <span class="brand-logo">
                <img src="{{ config('main.one.logo_image_path')}}">
            </span>
            </span>
            @else
            <span class="brand-logo"></span>
                <span class="brand-text">
                <span class="text-theme">{{config('main.app_name')}}</span>
                </span>
            @endif
        </a>
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#header-navbar">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <div class="collapse navbar-collapse" id="header-navbar">
            <ul class="nav navbar-nav navbar-right">
                <li class="nav-item"><a class="nav-link" href="#home" data-click="scroll-to-target">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="#about" data-click="scroll-to-target">ABOUT</a></li>
                <li class="nav-item"><a class="nav-link" href="#team" data-click="scroll-to-target">TEAM</a></li>
                <li class="nav-item"><a class="nav-link" href="#service" data-click="scroll-to-target">SERVICES</a></li>
                <li class="nav-item"><a class="nav-link" href="#work" data-click="scroll-to-target">WORK</a></li>
                <li class="nav-item"><a class="nav-link" href="#client" data-click="scroll-to-target">CLIENT</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing" data-click="scroll-to-target">PRICING</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact" data-click="scroll-to-target">CONTACT</a></li>
                @auth
                <li class="nav-item"><a class="nav-link" href="{{route('frontend.user.dashboard')}}">DASHBOARD</a></li>
                @else
                <li class="nav-item"><a class="nav-link" href="{{route('frontend.user.dashboard')}}">LOGIN</a></li>
                @endauth
            </ul>
        </div>
    </div>
</div>
