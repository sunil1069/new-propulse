<!-- Iconoir Icons -->



<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/iconoir@7.5.0/css/iconoir.css">
<style>











</style>

<div class="main-nav">
	<div class="text-center">
		<!-- Sidebar Logo -->
		<div class="logo-box">
			<a href="{{ url('home') }}" class="logo-dark">
				<img src="{{ asset('/public-assets/images/japan-BNB-logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/public-assets/images/japan-BNB-logo.png') }}" class="logo-lg" alt="logo dark">
			</a>

			<!-- <a href="{{ url('home') }}" class="logo-light">
				<img src="{{ asset('/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/images/logo-light.png') }}" class="logo-lg" alt="logo light">
			</a> -->
		</div>
	</div>
  
    <!-- Menu Toggle Button (sm-hover) -->
    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <i class="iconoir-fast-arrow-right fs-24 button-sm-hover-icon"></i>
    </button>

    <div class="scrollbar" data-simplebar>

        <ul class="navbar-nav" id="navbar-nav">

            <li class="menu-title">Menu</li>
            
		@if (Auth::guard('customer')->check())
		@if(auth('customer')->user()->hasPermission('dashboard'))
            <li class="nav-item">
                <a class="nav-link" href="{{url('customer/dashboard')}}">
                    <span class="nav-icon"><i class="icon-dashboard"></i></span>
                    <span class="nav-text">Dashboard  </span>
                    <!-- {{ __('messages.sidebar.customer.dashboards') }} -->
                </a>
            </li>
		@endif
		@if(auth('customer')->user()->hasPermission('property.list'))
		<li class="nav-item">
			<a class="nav-link menu-arrow" href="#sidebarProperty" data-bs-toggle="collapse" role="button"
				aria-expanded="false" aria-controls="sidebarProperty">
				<span class="nav-icon">
					<i class="iconoir-building"></i>
				</span>
				<span class="nav-text">{{ __('messages.sidebar.customer.property.title') }}  </span>
			</a>
			<div class="collapse" id="sidebarProperty">
				<ul class="nav sub-navbar-nav">
					
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties') }}">{{ __('messages.sidebar.customer.property.list') }}</a>
					</li>
					<!--<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties-grid') }}">Property Grid</a>
					</li>
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="#">Property
							Details</a>
					</li>-->
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties/create') }}">{{ __('messages.sidebar.customer.property.add') }} </a>
					</li>
					
					</ul>
			</div>
		</li>
		<!-- <li class="nav-item">
                <a class="nav-link" href="{{url('/customer/leads')}}">
                    <span class="nav-icon">
                        <i class="iconoir-group"></i>
                    </span>
                    <span class="nav-text"> {{ __('messages.sidebar.customer.leads') }}</span>
                </a>
			</li> -->
		@endif
		@else
	@if(auth()->guard('admin')->check() || auth()->user()->hasPermission('dashboard'))
    <li class="nav-item">
        <a class="nav-link" href="{{ url('home') }}">
            <span class="nav-icon"><i class="icon-dashboard"></i></span>
            <span class="nav-text"> {{ __('messages.sidebar.admin.dashboard') }} </span>
        </a>
    </li>
@endif
		
		
	@if(auth()->user()->hasPermission('property.list'))
    <li class="nav-item">
        <a class="nav-link menu-arrow" href="#sidebarProperty" data-bs-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="sidebarProperty">
            <span class="nav-icon"><i class="icon-home"></i></span>
            <span class="nav-text"> {{ __('messages.sidebar.admin.property.title') }}  </span>
        </a>
        <div class="collapse" id="sidebarProperty">
            <ul class="nav sub-navbar-nav">
                
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/properties') }}">{{ __('messages.sidebar.admin.property.list') }} </a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/properties-grid') }}">{{ __('messages.sidebar.admin.property.grid') }} </a>
                </li>
                <!--<li class="sub-nav-item">
                    <a class="sub-nav-link" href="#">Property
                        Details</a>
                </li>-->
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/listings/create/step-1') }}">{{ __('messages.sidebar.admin.property.add') }}</a>
                </li>
				
				</ul>
        </div>
    </li>
	@endif

	@if(auth()->user()->hasPermission('property_asset.list'))
 <li class="nav-item">
        <a class="nav-link menu-arrow" href="#property_asset" data-bs-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="property_asset">
            <span class="nav-icon">
                <i class="iconoir-building"></i>
            </span>
            <span class="nav-text">{{ __('messages.sidebar.admin.property_manage.title') }} </span>
        </a>
        <div class="collapse" id="property_asset">
            <ul class="nav sub-navbar-nav">
               
				
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/property_types') }}">{{ __('messages.sidebar.admin.property_manage.types') }}</a>
                </li>
				
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/additional_features') }}">{{ __('messages.sidebar.admin.property_manage.features') }}</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/amenities') }}">{{ __('messages.sidebar.admin.property_manage.amenities') }}</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/availability_statuses') }}">{{ __('messages.sidebar.admin.property_manage.availability') }}</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/utilities') }}">{{ __('messages.sidebar.admin.property_manage.utilities') }}</a>
                </li>
			
				</ul>
        </div>
    </li>
	@endif
			@if(auth()->user()->hasPermission('agent.list'))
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
									<a class="sub-nav-link" href="{{ route('agents.index')}}">{{ __('messages.sidebar.admin.user_management.list') }}</a>
								</li>
								
								<li class="sub-nav-item">
									<a class="sub-nav-link" href="{{ route('agents.create') }}">{{ __('messages.sidebar.admin.user_management.add') }}</a>
								</li>
							</ul>
						</div>
			</li>
			@endif
			@if(auth()->user()->hasPermission('customer.list'))
			<li class="nav-item">
				<a class="nav-link" href="{{ route('customers.index') }}">
					<span class="nav-icon">
						<i class="icon-customer"></i>
					</span>
					<span class="nav-text">{{ __('messages.sidebar.admin.customers.title') }}  </span>
				</a>
				
			</li>
			@endif 
                @if(auth()->user()->hasPermission('booking.list'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('orders')}}">
                            <span class="nav-icon">
                           <i class="iconoir-folder"></i>
                            </span>
                            <span class="nav-text"> Orders </span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('messages.list'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('messages') }}">
                            <span class="nav-icon">
                               <i class="iconoir-message-text"></i>
                            </span>
                            <span class="nav-text"> Messages</span>
                        </a>
                    </li>
                    @endif

                    @if(auth()->user()->hasPermission('account.personal'))
					<li class="nav-item">
					    <a class="nav-link" href="{{ route('account.personal.edit') }}">
					        <span class="nav-icon">
					            <i class="iconoir-settings"></i>
					        </span>
					        <span class="nav-text">Account Settings</span>
					    </a>
					</li>
					@endif

                 @if(auth()->user()->hasPermission('calendar.data'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('calendar') }}">
                            <span class="nav-icon">
                               <i class="icon-side-calendar"></i>
                            </span>
                            <span class="nav-text"> Calendar</span>
                        </a>
                    </li>
                    @endif

                     
                
                
			
			@endif
		
			
			@if(Auth::guard('web')->check())
			
			<li class="nav-item">
                <a class="nav-link" href="{{url('/contact-us-listing')}}">
                    <span class="nav-icon">
                        <i class="icon-contact-us"></i>
                    </span>
                    <span class="nav-text"> {{ __('messages.sidebar.admin.contact_us') }}</span>
                </a>
			</li>
			@endif


              

    </ul>
</div>
</div>
