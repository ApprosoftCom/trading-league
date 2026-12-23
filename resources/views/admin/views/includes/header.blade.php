<!-- partial:partials/_navbar.html -->
@php
	$displayName = (isset($pageData['userObj']['first_name'])) ? $pageData['userObj']['first_name'] : '';
	$displayName .= (isset($pageData['userObj']['last_name'])) ? ' '.$pageData['userObj']['last_name'] : '';
	
	$profileImage = (isset($pageData['userObj']['user_thumb'])) ? $pageData['userObj']['user_thumb'] : asset('admin/dist/assets/images/faces/face8.jpg');
@endphp
<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
	<div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
		<div class="me-3">
			<button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
				<span class="icon-menu"></span>
			</button>
		</div>
		<div>
			<a class="navbar-brand brand-logo" href="{{url('/trading-league')}}">
				<img src="{{ asset('admin/dist/assets/images/tots-black.png.webp') }}" alt="logo" />
			</a>
			<a class="navbar-brand brand-logo-mini" href="{{url('/trading-league')}}">
				<img src="{{ asset('admin/dist/assets/images/tots-black.png.webp') }}" alt="logo" />
			</a>
		</div>
	</div>
	<div class="navbar-menu-wrapper d-flex align-items-top">
		<ul class="navbar-nav">
			<li class="nav-item fw-semibold d-none d-lg-block ms-0">
				<h1 class="welcome-text">Good Morning, <span class="text-black fw-bold">{{$displayName}}</span></h1>
				<h3 class="welcome-sub-text">Your performance summary this week </h3>
			</li>
		</ul>
		<ul class="navbar-nav ms-auto">
			<li class="nav-item dropdown d-none d-lg-block user-dropdown">
				<a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
					<img class="img-xs rounded-circle" src="{{$profileImage}}" alt="Profile image" /> 
				</a>
				<div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
					<div class="dropdown-header text-center">
						<img class="img-md rounded-circle w-25" src="{{$profileImage}}" alt="Profile image" /> 
						<p class="mb-1 mt-3 fw-semibold">{{$displayName}}</p>
						<p class="fw-light text-muted mb-0">{{(isset($pageData['userObj']['user_email'])) ? ' '.$pageData['userObj']['user_email'] : ''}}</p>
					</div>
					<a href="{{(isset($pageData['userObj']['ID'])) ? '/admin/users/edit/'.$pageData['userObj']['ID'] : '/admin/users'}}" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i> My Profile <span class="badge badge-pill badge-danger">1</span></a>
					<a href="/admin/users" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-message-text-outline text-primary me-2"></i> Users</a>
					<a href="/admin/logout" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i>Sign Out</a>
				</div>
			</li>
		</ul>
		<button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
			<span class="mdi mdi-menu"></span>
		</button>
	</div>
</nav>
<!-- partial -->