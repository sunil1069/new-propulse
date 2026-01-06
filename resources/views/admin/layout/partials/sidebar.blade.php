<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/iconoir@7.5.0/css/iconoir.css">
<style>
.logo-box {
    padding: 0px 0;
    text-align: center;
}


.logo-box .logo-dark {
    display: flex;
}

.logo-box a {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #180b08;
    padding: 0px 25.5px;
    height: 70px;
}

html[data-menu-size=condensed] .main-nav .logo-box a{
	padding: 0px 10px;
}


.wrapper .main-nav .menu-arrow:after{
	 background-image: url("data:image/svg+xml,%3C%3Fxml version='1.0' encoding='iso-8859-1'%3F%3E%3C!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --%3E%3C!DOCTYPE svg PUBLIC '-//W3C//DTD SVG 1.1//EN' 'http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd'%3E%3Csvg fill='%23451e18' version='1.1' id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='800px' height='800px' viewBox='0 0 30.727 30.727' xml:space='preserve'%3E%3Cg%3E%3Cpath d='M29.994,10.183L15.363,24.812L0.733,10.184c-0.977-0.978-0.977-2.561,0-3.536c0.977-0.977,2.559-0.976,3.536,0 l11.095,11.093L26.461,6.647c0.977-0.976,2.559-0.976,3.535,0C30.971,7.624,30.971,9.206,29.994,10.183z'/%3E%3C/g%3E%3C/svg%3E");
	background-repeat: no-repeat no-repeat;
	background-position: center center;
	background-size: cover;
	    content: "";
    width: 11px;
    height: 11px;
}



.logo-box img.logo-sm {
    width: 100%;
    height: auto;
    margin-bottom: 0px;
    object-fit: contain;
}

.logo-box img.logo-lg {
    width: 100%;
    height: auto;
    object-fit: contain;
}

.text-center {
    background: transparent;
}

.logo-box img {
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.logo-box img:hover {
    transform: scale(1.05);
    opacity: 0.9;
}



</style>

<div class="main-nav">
    	<div class="text-center">
		<!-- Sidebar Logo -->
		<div class="logo-box d-flex flex-column align-items-center">
			<a href="{{ route('admin.dashboard') }}" class="logo-dark">
				<img src="{{ asset('/public-assets/images/japan-BNB-logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/public-assets/images/japan-BNB-logo.png') }}" class="logo-lg" alt="logo dark">
			</a>

			<!-- <a href="{{ url('home') }}" class="logo-light">
				<img src="{{ asset('/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/images/logo-light.png') }}" class="logo-lg" alt="logo light">
			</a> -->
		</div>
	</div>
    <button type="button" class="button-sm-hover">
        <i class="iconoir-fast-arrow-right fs-24"></i>
    </button>

    <div class="scrollbar" data-simplebar>
        <ul class="navbar-nav">

            <li class="menu-title">Admin Menu</li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <span class="nav-icon">
                        <i class="iconoir-home-alt"></i>
                    </span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.roles.index') }}">
                    <span class="nav-icon">
                        <i class="iconoir-community"></i>
                    </span>
                    <span class="nav-text">Roles</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.properties.index') }}">
                    <span class="nav-icon">
                        <i class="iconoir-home-simple"></i>
                    </span>
                    <span class="nav-text"> All Properties List </span>
                </a>
            </li>

        	<li class="nav-item">
				<a class="nav-link menu-arrow" href="#sidebarAgents" data-bs-toggle="collapse" role="button"
					aria-expanded="false" aria-controls="sidebarAgents">
					<span class="nav-icon">
						<i class="iconoir-community"></i>
					</span>

				
					<span class="nav-text"> {{ __('messages.sidebar.admin.user_management.title') }} </span>
				</a>
				<div class="collapse" id="sidebarAgents">
							<ul class="nav sub-navbar-nav">
							
								<li class="sub-nav-item">
									<a class="sub-nav-link" href="{{ route('admin.user.index')}}">{{ __('messages.sidebar.admin.user_management.list') }}</a>
								</li>
								
								<li class="sub-nav-item">
									<a class="sub-nav-link" href="{{ route('admin.user.create') }}">{{ __('messages.sidebar.admin.user_management.add') }}</a>
								</li>
							</ul>
						</div>
			</li>
             <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.booking.list') }}">
                            <span class="nav-icon">
                           <i class="iconoir-folder"></i>
                            </span>
                            <span class="nav-text"> All Booking List </span>
                        </a>
            </li>
              <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.transactions') }}">
                            <span class="nav-icon">
                           <i class="iconoir-folder"></i>
                            </span>
                            <span class="nav-text"> Transactions List </span>
                        </a>
            </li>
       

        </ul>
    </div>
</div>
