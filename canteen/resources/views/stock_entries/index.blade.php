{{-- resources/views/stock_entries/index.blade.php --}}
{{-- Route: GET /stock-entries  →  stock_entries.index --}}
@extends('layouts.app')
@section('title','Stock Entries — Canteen IMS')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <span>🏠</span><span class="bc-sep">›</span><span class="bc-cur">Stock Entries</span>
        </div>
        <h1 class="page-title">📦 Stock Entries</h1>
        <p class="page-sub">Record deliveries. Unique ref, qty &gt; 0, and product stock auto-increments.</p>
    </div>
    <div class="head-actions">
        <button class="btn btn-outline btn-sm" onclick="exportCSV('stock-table','stock_entries')">⬇ Export</button>
        <button class="btn btn-primary" onclick="openModal('modal-create')">+ Record Delivery</button>
    </div>
</div>

{{-- STATS --}}
<div class="stats-row">
    <div class="stat-card" style="--tc:var(--green)">
        <span class="s-ico">📦</span>
        <div class="s-val">{{ $stock_entries->total() }}</div>
        <div class="s-lbl">Total Entries</div>
    </div>
    <div class="stat-card" style="--tc:var(--blue)">
        <span class="s-ico">🔢</span>
        <div class="s-val">{{ number_format($stock_entries->sum('quantity')) }}</div>
        <div class="s-lbl">Total Units Delivered</div>
    </div>
    <div class="stat-card" style="--tc:var(--yellow)">
        <span class="s-ico">🛒</span>
        <div class="s-val">{{ $stock_entries->pluck('product_id')->unique()->count() }}</div>
        <div class="s-lbl">Unique Products</div>
    </div>
    <div class="stat-card" style="--tc:var(--purple)">
        <span class="s-ico">🏭</span>
        <div class="s-val">{{ $stock_entries->pluck('supplier_id')->unique()->count() }}</div>
        <div class="s-lbl">Active Suppliers</div>
    </div>
</div>

{{-- BUSINESS RULES NOTICE --}}
<div class="rules-notice">
    <strong>⚙️ Business Rules Enforced:</strong>
    &nbsp;① Delivery reference must be <strong>unique</strong>.
    &nbsp;② Quantity must be <strong>&gt; 0</strong>.
    &nbsp;③ On save, product <code>current_stock</code> <strong>auto-increments</strong> by quantity.
</div>

{{-- TOOLBAR --}}
<div class="toolbar">
    <form method="GET" action="{{ route('stock_entries.index') }}" class="tf">
        <div class="sw"><span class="si">🔍</span>
            <input type="text" name="search" class="search-input"
                   placeholder="Search delivery reference…" value="{{ request('search') }}" autocomplete="off">
        </div>
        <select name="supplier_id" class="filter-select" onchange="this.form.submit()">
            <option value="">All Suppliers</option>
            @foreach($suppliers as $sup)
                <option value="{{ $sup->id }}" {{ request('supplier_id')==$sup->id?'selected':'' }}>{{ $sup->supplier_name }}</option>
            @endforeach
        </select>
        <select name="product_id" class="filter-select" onchange="this.form.submit()">
            <option value="">All Products</option>
            @foreach($products as $prod)
                <option value="{{ $prod->id }}" {{ request('product_id')==$prod->id?'selected':'' }}>{{ $prod->product_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        @if(request('search')||request('supplier_id')||request('product_id'))
        <a href="{{ route('stock_entries.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
        @endif
    </form>
    <div class="tf-r"><span class="cbadge">{{ $stock_entries->total() }} record(s)</span></div>
</div>

{{-- TABLE --}}
<div class="table-card">
    <div class="tc-head">
        <span class="tc-title">Delivery Records</span>
        <span class="tc-meta">{{ $stock_entries->firstItem() }}–{{ $stock_entries->lastItem() }} of {{ $stock_entries->total() }}</span>
    </div>
    <div class="tbl-wrap">
        <table class="dtable" id="stock-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Delivery Reference</th>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Product Stock (Now)</th>
                    <th>Recorded At</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            @forelse($stock_entries as $e)
                <tr>
                    <td class="td-id">{{ $e->id }}</td>
                    <td><span class="code-tag">{{ $e->delivery_reference }}</span></td>
                    <td>
                        <a href="{{ route('products.show',$e->product) }}" class="row-link">{{ $e->product->product_name }}</a>
                        <div class="td-sub">{{ $e->product->product_code }}</div>
                    </td>
                    <td>
                        <a href="{{ route('suppliers.show',$e->supplier) }}" class="row-link">{{ $e->supplier->supplier_name }}</a>
                        <div class="td-sub">{{ $e->supplier->supplier_code }}</div>
                    </td>
                    <td>
                        @php $q=$e->quantity; @endphp
                        <span class="badge {{ $q>=100?'badge-green':($q>=10?'badge-blue':'badge-yellow') }}">{{ number_format($q) }} units</span>
                    </td>
                    <td>
                        <span class="badge {{ $e->product->current_stock>0?'badge-green':'badge-red' }}">{{ number_format($e->product->current_stock) }} units</span>
                    </td>
                    <td class="td-muted">{{ $e->created_at->format('M d, Y h:i A') }}</td>
                    <td>
                        <form action="{{ route('stock_entries.destroy',$e) }}" method="POST" class="d-inline"
                              onsubmit="return confirmDel(event,'{{ $e->delivery_reference }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-btn act-del" title="Delete">🗑</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">
                    <div class="empty">
                        <div class="e-ico">📦</div>
                        <div class="e-title">No stock entries found</div>
                        <div class="e-sub">{{ (request('search')||request('supplier_id')||request('product_id')) ? 'No results for current filters.' : 'Record your first delivery.' }}</div>
                        <button class="btn btn-primary mt16" onclick="openModal('modal-create')">+ Record Delivery</button>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($stock_entries->hasPages())
    <div class="pagi-wrap">{{ $stock_entries->appends(request()->query())->links() }}</div>
    @endif
</div>

{{-- MODAL CREATE --}}
<div class="modal-overlay" id="modal-create">
    <div class="modal">
        <div class="modal-hd">
            <h3 class="modal-title">Record New Delivery</h3>
            <button class="modal-x" onclick="closeModal('modal-create')">✕</button>
        </div>
        <form action="{{ route('stock_entries.store') }}" method="POST">
            @csrf
            <div class="modal-bd">
                <div class="rule-box">
                    ⚠️ Delivery reference must be <strong>unique</strong>. Quantity must be <strong>&gt; 0</strong>.
                    Product <code>current_stock</code> will <strong>auto-increase</strong> by quantity on save.
                </div>

                <div class="fg">
                    <label class="fl">Delivery Reference <span class="req">*</span></label>
                    <input type="text" name="delivery_reference"
                           class="fc @error('delivery_reference') is-err @enderror"
                           value="{{ old('delivery_reference') }}"
                           placeholder="e.g. DEL-2024-001" required>
                    @error('delivery_reference')<span class="ferr">{{ $message }}</span>@enderror
                    <span class="fhint">Must be globally unique — cannot be reused.</span>
                </div>

                <div class="fg">
                    <label class="fl">Product <span class="req">*</span></label>
                    <select name="product_id" class="fc @error('product_id') is-err @enderror" required>
                        <option value="">— Select Product —</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ old('product_id')==$prod->id?'selected':'' }}>
                                [{{ $prod->product_code }}] {{ $prod->product_name }} — Stock: {{ $prod->current_stock }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')<span class="ferr">{{ $message }}</span>@enderror
                </div>

                <div class="fg">
                    <label class="fl">Supplier <span class="req">*</span></label>
                    <select name="supplier_id" class="fc @error('supplier_id') is-err @enderror" required>
                        <option value="">— Select Supplier —</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id')==$sup->id?'selected':'' }}>
                                [{{ $sup->supplier_code }}] {{ $sup->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')<span class="ferr">{{ $message }}</span>@enderror
                </div>

                <div class="fg" style="margin-bottom:0">
                    <label class="fl">Quantity <span class="req">*</span></label>
                    <input type="number" name="quantity"
                           class="fc @error('quantity') is-err @enderror"
                           value="{{ old('quantity') }}"
                           placeholder="e.g. 100" min="1" required>
                    @error('quantity')<span class="ferr">{{ $message }}</span>@enderror
                    <span class="fhint">Must be &gt; 0. Adds to product's current_stock automatically.</span>
                </div>
            </div>
            <div class="modal-ft">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-create')">Cancel</button>
                <button type="submit" class="btn btn-primary">💾 Save Entry</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
@if($errors->any())
    document.addEventListener('DOMContentLoaded',()=>openModal('modal-create'));
@endif
</script>
@endpush