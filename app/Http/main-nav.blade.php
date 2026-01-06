<!-- Iconoir Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/iconoir@7.5.0/css/iconoir.css">


<div class="main-nav">
	<div class="text-center">
		<!-- Sidebar Logo -->
		<div class="logo-box d-flex flex-column align-items-center">
			<a href="{{ url('home') }}" class="logo-dark">
				<img src="{{ asset('/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/public-assets/images/propPulse-logo.png') }}" class="logo-lg" alt="logo dark">
			</a>

			<a href="{{ url('home') }}" class="logo-light">
				<img src="{{ asset('/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
				<img src="{{ asset('/images/logo-light.png') }}" class="logo-lg" alt="logo light">
			</a>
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
                    <span class="nav-icon">
                        <i class="iconoir-home-alt"></i>
                    </span>
                    <span class="nav-text"> Dashboards  </span>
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
				<span class="nav-text"> Property </span>
			</a>
			<div class="collapse" id="sidebarProperty">
				<ul class="nav sub-navbar-nav">
					
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties') }}">Property List</a>
					</li>
					<!--<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties-grid') }}">Property Grid</a>
					</li>
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="#">Property
							Details</a>
					</li>-->
					<li class="sub-nav-item">
						<a class="sub-nav-link" href="{{ url('/customer/properties/create') }}">Add Property</a>
					</li>
					
					</ul>
			</div>
		</li>
		
		@endif
		@else
		@if(auth()->user()->hasPermission('dashboard'))
            <li class="nav-item">
                <a class="nav-link" href="{{url('home')}}">
                    <span class="nav-icon">
                        <i class="iconoir-home-alt"></i>
                    </span>
                    <span class="nav-text"> Dashboard  </span>
                </a>
            </li>
		@endif
		
		
	@if(auth()->user()->hasPermission('property.list'))
    <li class="nav-item">
        <a class="nav-link menu-arrow" href="#sidebarProperty" data-bs-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="sidebarProperty">
            <span class="nav-icon">
                <i class="iconoir-home"></i>
            </span>
            <span class="nav-text"> Property </span>
        </a>
        <div class="collapse" id="sidebarProperty">
            <ul class="nav sub-navbar-nav">
                
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/properties') }}">Property List</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/properties-grid') }}">Property Grid</a>
                </li>
                <!--<li class="sub-nav-item">
                    <a class="sub-nav-link" href="#">Property
                        Details</a>
                </li>-->
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/properties/create') }}">Add Property</a>
                </li>
				
				</ul>
        </div>
    </li>
	@endif
	@if(auth()->user()->hasPermission('property.list'))
	@if(auth()->user()->type === 'admin')
    <li class="nav-item">
        <a class="nav-link menu-arrow" href="#sidebarProject" data-bs-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="sidebarProject">
            <span class="nav-icon">
                <i class="iconoir-city"></i>
            </span>
            <span class="nav-text"> Projects </span>
        </a>
        <div class="collapse" id="sidebarProject">
            <ul class="nav sub-navbar-nav">
                
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/projects') }}">Projects List</a>
                </li>
				
                <li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/projects/create') }}">Add Project</a>
                </li>
				
				</ul>
        </div>
    </li>
	@endif
	@endif
	@if(auth()->user()->hasPermission('property_asset.list'))
 <li class="nav-item">
        <a class="nav-link menu-arrow" href="#property_asset" data-bs-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="property_asset">
            <span class="nav-icon">
                <i class="iconoir-building"></i>
            </span>
            <span class="nav-text">Property Management</span>
        </a>
        <div class="collapse" id="property_asset">
            <ul class="nav sub-navbar-nav">
               
				
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/property_types') }}">Property Types</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/sub_property_types') }}">Sub Property Type</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/additional_features') }}">Additional Feature</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/amenities') }}">Property Amenity</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/availability_statuses') }}">Availability Status</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/commercial_types') }}">Commercial Type</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/property_listing_types') }}">Property Listing Type</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/zonings') }}">Property Zoning</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/utilities') }}">Property Utility</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/countries') }}">Country</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/districts') }}">District</a>
                </li>
				<li class="sub-nav-item">
                    <a class="sub-nav-link" href="{{ url('/property-settings/ownership_types') }}">Ownership Type</a>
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
					<span class="nav-text"> User Management </span>
				</a>
				<div class="collapse" id="sidebarAgents">
							<ul class="nav sub-navbar-nav">
							
								<li class="sub-nav-item">
									<a class="sub-nav-link" href="{{ route('agents.index')}}">List View</a>
								</li>
								
								<li class="sub-nav-item">
									<a class="sub-nav-link" href="{{ route('agents.create') }}">Add Agent</a>
								</li>
							</ul>
						</div>
			</li>
			@endif
			@if(auth()->user()->hasPermission('customer.list'))
			<li class="nav-item">
				<a class="nav-link menu-arrow" href="#sidebarCustomers" data-bs-toggle="collapse" role="button"
					aria-expanded="false" aria-controls="sidebarCustomers">
					<span class="nav-icon">
						<i class="iconoir-community"></i>
					</span>
					<span class="nav-text"> Customers </span>
				</a>
				<div class="collapse" id="sidebarCustomers">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('customers.index') }}">List View</a>
                        </li>
                       
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('customers.create') }}">Add Customer</a>
                        </li>
                    </ul>
                </div>
			</li>
			@endif 
		
			
			@if(auth()->user()->hasPermission('developer.list'))
			<li class="nav-item">
                <a class="nav-link" href="{{url('/developers')}}">
                    <span class="nav-icon">
                        <i class="iconoir-community"></i>
                    </span>
                    <span class="nav-text"> Developers</span>
                </a>
            </li>
			@endif
		
			@if(auth()->user()->type == 'admin')
			<li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarServices" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarServices">
                    <span class="nav-icon">
                        <i class="iconoir-settings"></i>
                    </span>
                    <span class="nav-text"> Services</span>
                </a>
                <div class="collapse" id="sidebarServices">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ url('services') }}">Services List</a>
                        </li>
						 <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ url('service-packages') }}">Service Packages</a>
                        </li>
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ url('ads') }}">Advertisements</a>
                        </li>
                    </ul>
                </div>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="{{url('/contact-us-listing')}}">
                    <span class="nav-icon">
                        <i class="iconoir-group"></i>
                    </span>
                    <span class="nav-text"> Contact Us</span>
                </a>
			</li>
			@endif
			<!-- <li class="nav-item">
                <a class="nav-link" href="{{url('/service-lists')}}">
                    <span class="nav-icon">
                        <i class="iconoir-shopping-bag"></i>
                    </span>
                    <span class="nav-text"> Plans & Services</span>
                </a>
			</li>
			<li class="nav-item">
                <a class="nav-link" href="{{url('/purchased-services')}}">
                    <span class="nav-icon">
                        <i class="iconoir-package"></i>
                    </span>
                    <span class="nav-text"> Purchased Services</span>
                </a>
			</li> -->
			
			<li class="nav-item">
                <a class="nav-link" href="{{url('/leads')}}">
                    <span class="nav-icon">
                        <i class="iconoir-group"></i>
                    </span>
                    <span class="nav-text"> Leads</span>
                </a>
			</li>
			
		<li class="nav-item">
                <a class="nav-link" href="{{url('/searches')}}">
                    <span class="nav-icon">
                        <i class="iconoir-search"></i>
                    </span>
                    <span class="nav-text"> Search List</span>
                </a>
        </li>
		@endif
		
		
    </ul>
</div>
</div>
