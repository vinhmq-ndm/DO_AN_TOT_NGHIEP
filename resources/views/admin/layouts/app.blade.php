<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin • @yield('title')</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{--sidebar-bg:#0d6efd;--card-radius:12px}
    body{background:#f4f6fb}
    .sidebar{min-width:220px;max-width:220px;background:var(--sidebar-bg);color:#fff;min-height:100vh}
    .sidebar .nav-link{color:rgba(255,255,255,.95)}
    .sidebar .nav-link.active{background:rgba(255,255,255,.08);border-radius:6px}
    .topbar{background:#fff;box-shadow:0 1px 0 rgba(0,0,0,.04)}
    .card-flat{border-radius:var(--card-radius);box-shadow:0 8px 30px rgba(16,24,40,.06)}
    .badge-locked{background:#dc3545;color:#fff}
    .badge-active{background:#198754;color:#fff}
    .search-input{max-width:420px}
    a.text-muted:hover{text-decoration:underline}
    footer.small{color:#9aa3b2}
    @media (max-width:767px){.sidebar{display:none}}
  </style>

  @stack('styles')
</head>
<body>
<div class="d-flex">
  <!-- Sidebar -->
  <aside class="sidebar p-3 d-flex flex-column">
    <a href="{{ url('/') }}" class="d-flex align-items-center mb-3 text-white text-decoration-none">
      <i class="bi bi-people-fill fs-3 me-2"></i>
      <span class="fs-5 fw-semibold">Admin</span>
    </a>

    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <i class="bi bi-people me-2"></i> Khách hàng
        </a>
      </li>
      <li class="nav-item mt-2">
        <a class="nav-link text-white" href="#">
          <i class="bi bi-gear me-2"></i> Cài đặt
        </a>
      </li>
    </ul>

    <div class="mt-auto small text-white-50">
      <div>Laravel {{ app()->version() }}</div>
      <div class="mt-2">© {{ date('Y') }}</div>
    </div>
  </aside>

  <!-- Main -->
  <div class="flex-fill">
    <!-- Topbar -->
    <nav class="topbar d-flex align-items-center px-4 py-2 justify-content-between">
      <div class="d-flex align-items-center">
        <button class="btn btn-sm btn-outline-secondary d-md-none me-2" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <h6 class="mb-0">@yield('title')</h6>
      </div>
      <div class="d-flex align-items-center">
        <div class="me-3 text-muted small">Admin Panel</div>
        <a class="btn btn-sm btn-outline-primary" href="{{ url('/') }}"><i class="bi bi-house-door-fill me-1"></i> Trang chủ</a>
      </div>
    </nav>

    <main class="p-4">
      @if(session('success'))
        <div class="alert alert-success rounded-pill">{{ session('success') }}</div>
      @endif

      @yield('content')
    </main>

    <footer class="p-3 text-center small">
      <div class="container"><span class="text-muted">© {{ date('Y') }} • Admin</span></div>
    </footer>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('toggleSidebar')?.addEventListener('click', function(){
    document.querySelector('.sidebar').classList.toggle('d-none');
  });

  function confirmAction(message, form){
    if(confirm(message)) form.submit();
  }
</script>
@stack('scripts')
</body>
</html>
