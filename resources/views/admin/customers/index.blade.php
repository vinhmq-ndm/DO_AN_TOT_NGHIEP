@extends('admin.layouts.app')

@section('title','Danh sách khách hàng')

@section('content')
<div class="card card-flat p-3 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="mb-0">Quản lý khách hàng</h5>
      <div class="small text-muted">Xem, tìm kiếm và quản lý tài khoản khách hàng.</div>
    </div>

    <form class="d-flex align-items-center" method="GET" action="{{ route('admin.customers.index') }}">
      <input name="q" value="{{ request('q') }}" class="form-control form-control-sm me-2 search-input" placeholder="Tìm theo tên, email, số điện thoại">
      <select name="status" class="form-select form-select-sm me-2">
        <option value="">Tất cả</option>
        <option value="unlocked" {{ request('status')=='unlocked' ? 'selected' : '' }}>Mở</option>
        <option value="locked" {{ request('status')=='locked' ? 'selected' : '' }}>Khóa</option>
      </select>
      <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Tìm</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="text-muted small">
        <tr>
          <th style="width:60px">#</th>
          <th>Tên</th>
          <th>Email</th>
          <th style="width:140px">SĐT</th>
          <th style="width:110px">Trạng thái</th>
          <th style="width:160px">Đăng ký</th>
          <th style="width:230px" class="text-end">Hành động</th>
        </tr>
      </thead>
      <tbody>
        @forelse($customers as $cust)
        <tr>
          <td><strong>{{ $cust->id }}</strong></td>
          <td>{{ $cust->name }}</td>
          <td class="text-break">{{ $cust->email }}</td>
          <td>{{ $cust->phone }}</td>
          <td>
            @if($cust->is_locked)
              <span class="badge badge-locked">Đã khóa</span>
            @else
              <span class="badge badge-active">Hoạt động</span>
            @endif
          </td>
          <td>{{ $cust->created_at->format('d/m/Y') }}</td>
          <td class="text-end">
            <a href="{{ route('admin.customers.show', $cust) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i> Xem</a>

            <form action="{{ route('admin.customers.toggleLock', $cust) }}" method="POST" class="d-inline-block" onsubmit="event.preventDefault(); confirmAction('{{ $cust->is_locked ? 'Mở' : 'Khóa' }} tài khoản này?', this);">
              @csrf
              <button class="btn btn-sm btn-{{ $cust->is_locked ? 'success' : 'warning' }}" type="button">
                <i class="bi {{ $cust->is_locked ? 'bi-unlock' : 'bi-lock' }}"></i> {{ $cust->is_locked ? 'Mở' : 'Khóa' }}
              </button>
            </form>

            <form action="{{ route('admin.customers.destroy', $cust) }}" method="POST" class="d-inline-block" onsubmit="event.preventDefault(); if(confirm('Xóa khách hàng này?')) this.submit();">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Xóa</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Chưa có khách hàng</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3 d-flex justify-content-between align-items-center">
    <div class="small text-muted">Hiển thị {{ $customers->firstItem() ?? 0 }} - {{ $customers->lastItem() ?? 0 }} trên {{ $customers->total() }} khách hàng</div>
    <div>{{ $customers->withQueryString()->links() }}</div>
  </div>
</div>
@endsection
