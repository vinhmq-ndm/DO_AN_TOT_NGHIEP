@extends('admin.layouts.app')

@section('title','Chi tiết khách hàng')

@section('content')
@php
    // tính toán tóm tắt dựa trên page hiện tại của $purchases
    $totalOrders = $purchases->total() ?? 0; // tổng tất cả orders (paginator.total())
    // tổng tiền của page hiện tại
    $pageTotal = collect($purchases->items())->sum(function($p){ return (float) $p['total'] ?? 0; });
    $avg = $purchases->count() ? $pageTotal / $purchases->count() : 0;
@endphp

<div class="card card-flat p-4 mb-4">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h4 class="mb-1">{{ $customer->name }} @if($customer->is_locked) <span class="badge badge-locked ms-2">Đã khóa</span> @endif</h4>
      <div class="text-muted">{{ $customer->email }} · {{ $customer->phone }}</div>
    </div>

    <div class="text-end">
      <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>
      <form action="{{ route('admin.customers.toggleLock', $customer) }}" method="POST" class="d-inline-block ms-2" onsubmit="event.preventDefault(); if(confirm('{{ $customer->is_locked ? 'Mở' : 'Khóa' }} tài khoản này?')) this.submit();">
        @csrf
        <button class="btn btn-sm btn-{{ $customer->is_locked ? 'success' : 'warning' }}">
          <i class="bi {{ $customer->is_locked ? 'bi-unlock' : 'bi-lock' }}"></i> {{ $customer->is_locked ? 'Mở' : 'Khóa' }}
        </button>
      </form>
      <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline-block ms-2" onsubmit="event.preventDefault(); if(confirm('Xóa khách hàng này?')) this.submit();">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Xóa</button>
      </form>
    </div>
  </div>

  {{-- Summary cards --}}
  <div class="row mb-4 gx-3">
    <div class="col-md-4 col-sm-6 mb-2">
      <div class="card p-3 h-100">
        <div class="small text-muted">Tổng đơn (tất cả trang)</div>
        <div class="fs-5 fw-bold">{{ number_format($totalOrders) }}</div>
      </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-2">
      <div class="card p-3 h-100">
        <div class="small text-muted">Tổng (trên trang này)</div>
        <div class="fs-5 fw-bold">{{ number_format($pageTotal, 0, ',', '.') }} đ</div>
      </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-2">
      <div class="card p-3 h-100">
        <div class="small text-muted">Giá trung bình/đơn (trang này)</div>
        <div class="fs-5 fw-bold">{{ number_format($avg, 0, ',', '.') }} đ</div>
      </div>
    </div>
  </div>

  {{-- Lịch sử mua hàng header (Export/Filters) --}}
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0">Lịch sử mua hàng</h6>
    <div class="d-flex align-items-center gap-2">
      <!-- Export CSV (xuất page hiện tại) -->
      <button id="exportCsvBtn" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> Xuất CSV</button>
      <!-- Input quick filter order number -->
      <input id="quickFilter" class="form-control form-control-sm" style="width:200px" placeholder="Lọc theo đơn (mã)">
    </div>
  </div>

  {{-- Table --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light small">
        <tr>
          <th style="width:150px">Đơn hàng</th>
          <th>Sản phẩm</th>
          <th style="width:160px">Tổng</th>
          <th style="width:180px">Ngày</th>
          <th style="width:120px" class="text-end">Hành động</th>
        </tr>
      </thead>
      <tbody id="purchasesTable">
        @forelse($purchases as $p)
        @php
          // đảm bảo items là array
          $items = is_array($p->items) ? $p->items : (is_string($p->items) ? json_decode($p->items, true) : (array)$p->items);
          $items = (array) $items;
        @endphp
        <tr data-order="{{ $p->order_number }}" data-items='@json($items)' data-total="{{ $p->total }}" data-date="{{ $p->created_at->format('d/m/Y H:i') }}">
          <td class="fw-semibold">{{ $p->order_number }}</td>
          <td>
            @if(count($items))
              <div class="small text-muted">{{ $items[0]['name'] ?? json_encode($items[0]) }} @if(isset($items[0]['qty'])) x{{ $items[0]['qty'] }}@endif</div>
            @else
              <div class="text-muted small">-</div>
            @endif
          </td>
          <td class="fw-semibold">{{ number_format($p->total,0,',','.') }} đ</td>
          <td class="text-muted">{{ $p->created_at->format('d/m/Y H:i') }}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary btn-view-detail" type="button"><i class="bi bi-eye"></i> Xem</button>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center text-muted py-4">Chưa có lịch sử mua hàng</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="mt-3 d-flex justify-content-end">
    {{ $purchases->withQueryString()->links() }}
  </div>
</div>

<!-- Modal show order detail -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chi tiết đơn hàng <span id="modalOrderId" class="fw-semibold"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <div id="modalItems" class="mb-3"></div>
        <div class="d-flex justify-content-between pt-3 border-top">
          <div class="small text-muted">Ngày: <span id="modalDate"></span></div>
          <div class="fw-bold">Tổng: <span id="modalTotal"></span> đ</div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
        <button class="btn btn-outline-primary btn-sm" id="copyOrderBtn">Sao chép chi tiết</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  // modal instance
  const orderModalEl = document.getElementById('orderDetailModal');
  const orderModal = new bootstrap.Modal(orderModalEl);

  // handle view detail click
  document.querySelectorAll('.btn-view-detail').forEach(btn => {
    btn.addEventListener('click', function(){
      const tr = this.closest('tr');
      const orderId = tr.dataset.order;
      const items = JSON.parse(tr.dataset.items || '[]');
      const total = tr.dataset.total || '0';
      const date = tr.dataset.date || '';
      // populate modal
      document.getElementById('modalOrderId').textContent = orderId;
      document.getElementById('modalDate').textContent = date;
      document.getElementById('modalTotal').textContent = Number(total).toLocaleString('vi-VN');
      // items html
      const holder = document.getElementById('modalItems');
      holder.innerHTML = '';
      if(items && items.length){
        const list = document.createElement('div');
        list.className = 'list-group';
        items.forEach(it => {
          const itName = it.name ?? JSON.stringify(it);
          const qty = it.qty ?? 1;
          const priceText = it.price ? (' - ' + Number(it.price).toLocaleString('vi-VN') + ' đ') : '';
          const el = document.createElement('div');
          el.className = 'list-group-item d-flex justify-content-between align-items-start';
          el.innerHTML = `<div><div class="fw-semibold">${itName}</div><div class="small text-muted">Số lượng: ${qty}</div></div><div class="small text-muted">${priceText}</div>`;
          list.appendChild(el);
        });
        holder.appendChild(list);
      } else {
        holder.innerHTML = '<div class="text-muted">Không có thông tin sản phẩm chi tiết</div>';
      }

      // show modal
      orderModal.show();

      // copy button
      document.getElementById('copyOrderBtn').onclick = function(){
        let text = `Đơn: ${orderId}\\nNgày: ${date}\\nTổng: ${Number(total).toLocaleString('vi-VN')} đ\\nSản phẩm:\\n`;
        items.forEach(it => text += ` - ${it.name ?? JSON.stringify(it)} x${it.qty ?? 1}\\n`);
        navigator.clipboard.writeText(text).then(()=> alert('Đã sao chép!'));
      };
    });
  });

  // Quick client-side filter by order id (input #quickFilter)
  document.getElementById('quickFilter').addEventListener('input', function(){
    const v = this.value.trim().toLowerCase();
    document.querySelectorAll('#purchasesTable tr').forEach(tr => {
      const order = (tr.dataset.order || '').toLowerCase();
      if(!order) return;
      tr.style.display = order.includes(v) ? '' : 'none';
    });
  });

  // Export CSV (current visible rows)
  document.getElementById('exportCsvBtn').addEventListener('click', function(){
    const rows = Array.from(document.querySelectorAll('#purchasesTable tr')).filter(tr => tr.style.display !== 'none' && tr.dataset.order);
    if(!rows.length){ alert('Không có dữ liệu để xuất'); return; }

    const header = ['order_number','total','date','items'];
    const lines = [header.join(',')];

    rows.forEach(tr => {
      const order = tr.dataset.order;
      const total = tr.dataset.total;
      const date = tr.dataset.date;
      const items = JSON.parse(tr.dataset.items || '[]');
      const itemsText = items.map(it => `${it.name ?? ''} x${it.qty ?? 1}`).join(' | ');
      // escape double quotes and wrap with quotes
      const row = [`"${order.replace(/"/g,'""')}"`, `"${total}"`, `"${date}"`, `"${itemsText.replace(/"/g,'""')}"`];
      lines.push(row.join(','));
    });

    const csv = lines.join('\\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `purchases_{{ $customer->id }}_page{{ $purchases->currentPage() }}.csv`;
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  });
</script>
@endpush
@endsection

