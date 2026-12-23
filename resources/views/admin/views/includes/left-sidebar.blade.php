<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
	<ul class="nav">
		<li class="nav-item">
			<a class="nav-link" href="/admin/dashboard">
				<i class="mdi mdi-grid-large menu-icon"></i>
				<span class="menu-title">Dashboard</span>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" data-bs-toggle="collapse" href="#users" aria-expanded="false" aria-controls="users">
				<i class="menu-icon mdi mdi-account-circle-outline"></i>
				<span class="menu-title">Users</span>
				<i class="menu-arrow"></i>
			</a>
			<div class="collapse" id="users">
				<ul class="nav flex-column sub-menu">
					<li class="nav-item"> <a class="nav-link" href="/admin/users"> Users </a></li>
					<li class="nav-item"> <a class="nav-link" href="/admin/users/add"> Add User </a></li>
				</ul>
			</div>
		</li>		
		<li class="nav-item">
			<a class="nav-link" data-bs-toggle="collapse" href="#pages" aria-expanded="false" aria-controls="pages">
				<i class="menu-icon fa fa-file-text"></i>
				<span class="menu-title">Pages</span>
				<i class="menu-arrow"></i>
			</a>
			<div class="collapse" id="pages">
				<ul class="nav flex-column sub-menu">
					<li class="nav-item"> <a class="nav-link" href="/admin/pages"> Pages </a></li>
					<li class="nav-item"> <a class="nav-link" href="/admin/pages/add"> Add Page </a></li>
				</ul>
			</div>
		</li>		
		<li class="nav-item">
			<a class="nav-link" data-bs-toggle="collapse" href="#classes" aria-expanded="false" aria-controls="classes">
				<i class="menu-icon fa fa-calendar"></i>
				<span class="menu-title">Classes</span>
				<i class="menu-arrow"></i>
			</a>
			<div class="collapse" id="classes">
				<ul class="nav flex-column sub-menu">
					<li class="nav-item"> <a class="nav-link" href="/admin/classes"> Classes </a></li>
					<li class="nav-item"> <a class="nav-link" href="/admin/classes/add"> Add Class </a></li>
					<li class="nav-item"> <a class="nav-link" href="/admin/classes/categories"> Categories </a></li>
					<li class="nav-item"> <a class="nav-link" href="/admin/classes/categories/add"> Add Class Category </a></li>
				</ul>
			</div>
		</li>
	</ul>
</nav>
<!-- partial -->