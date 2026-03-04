{{-- resources/views/products/index.blade.php --}}
{{-- Route: GET /products  →  products.index --}}
@extends('layouts.app')
@section('title','Products — Canteen IMS')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <span>🏠</span><span class="bc-sep">›</span><span class="bc-cur">Products</span>
        </div>
        <h1 class="page-title">🛒 Products</h1>
        <p class="page-sub">Manage canteen items — code, name, price, and stock.</p>
    </div>
    <div class="head-actions">
        <button class="btn btn-outline btn-sm" onclick="exportCSV('products-table','products')">⬇ Export</button>
        <button class="btn btn-primary" onclick="openModal('modal-create')">+ Add Product</button>
    </div>
</div>

{{-- STATS --}}
<div class="stats-row">
    <div class="stat-card" style="--tc:var(--green)">
        <span class="s-ico">🛒</span>
        <div class="s-val">{{ $products->total() }}</div>
        <div class="s-lbl">Total Products</div>
    </div>
    <div class="stat-card" style="--tc:var(--blue)">
        <span class="s-ico">📦</span>
        <div class="s-val">{{ number_format($products->sum('current_stock')) }}</div>
        <div class="s-lbl">Units in Stock</div>
    </div>
    <div class="stat-card" style="--tc:var(--red)">
        <span class="s-ico">⚠️</span>
        <div class="s-val">{{ $products->where('current_stock',0)->count() }}</div>
        <div class="s-lbl">Out of Stock</div>
    </div>
    <div class="stat-card" style="--tc:var(--purple)">
        <span class="s-ico">🏭</span>
        <div class="s-val">{{ $products->filter(fn($p)=>$p->suppliers->count()>0)->count() }}</div>
        <div class="s-lbl">Has Suppliers</div>
    </div>
</div>

{{-- TOOLBAR --}}
<div class="toolbar">
    <form method="GET" action="{{ route('products.index') }}" class="tf">
        <div class="sw"><span class="si">🔍</span>
            <input type="text" name="search" class="search-input"
                   placeholder="Search code or name…" value="{{ request('search') }}" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
        @if(request('search'))
        <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
        @endif
    </form>
    <div class="tf-r"><span class="cbadge">{{ $products->total() }} record(s)</span></div>
</div>

{{-- TABLE --}}
<div class="table-card">
    <div class="tc-head">
        <span class="tc-title">Product List</span>
        <span class="tc-meta">{{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}</span>
    </div>
    <div class="tbl-wrap">
        <table class="dtable" id="products-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Current Stock</th>
                    <th>Suppliers</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td class="td-id">{{ $p->id }}</td>
                    <td><span class="code-tag">{{ $p->product_code }}</span></td>
                    <td>
                        <a href="{{ route('products.show',$p) }}" class="row-link">{{ $p->product_name }}</a>
                    </td>
                    <td class="td-num">₱{{ number_format($p->price,2) }}</td>
                    <td>
                        @if($p->current_stock===0)
                            <span class="badge badge-red">0 units</span>
                        @elseif($p->current_stock<10)
                            <span class="badge badge-yellow">{{ $p->current_stock }} units</span>
                        @else
                            <span class="badge badge-green">{{ number_format($p->current_stock) }} units</span>
                        @endif
                    </td>
                    <td><span class="badge badge-blue">{{ $p->suppliers->count() }} supplier(s)</span></td>
                    <td class="td-muted">{{ $p->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="act-row">
                            <a href="{{ route('products.show',$p) }}" class="act-btn" title="View">👁</a>
                            <button class="act-btn act-edit" title="Edit"
                                onclick="fillEditProduct({{ $p->id }},'{{ addslashes($p->product_code) }}','{{ addslashes($p->product_name) }}','{{ $p->price }}')">✏️</button>
                            <form action="{{ route('products.destroy',$p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirmDel(event,'{{ $p->product_name }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="act-btn act-del" title="Delete">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">
                    <div class="empty">
                        <div class="e-ico">🛒</div>
                        <div class="e-title">No products found</div>
                        <div class="e-sub">{{ request('search') ? 'No results for "'.request('search').'".' : 'Add your first product.' }}</div>
                        <button class="btn btn-primary mt16" onclick="openModal('modal-create')">+ Add Product</button>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="pagi-wrap">{{ $products->appends(request()->query())->links() }}</div>
    @endif
</div>

{{-- MODAL CREATE --}}
<div class="modal-overlay" id="modal-create">
    <div class="modal">
        <div class="modal-hd">
            <h3 class="modal-title">Add New Product</h3>
            <button class="modal-x" onclick="closeModal('modal-create')">✕</button>
        </div>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="modal-bd">
                <div class="fg">
                    <label class="fl">Product Code <span class="req">*</span></label>
                    <input type="text" name="product_code" class="fc @error('product_code') is-err @enderror"
                           value="{{ old('product_code') }}" placeholder="e.g. PRD-001" required>
                    @error('product_code')<span class="ferr">{{ $message }}</span>@enderror
                    <span class="fhint">Must be unique across all products.</span>
                </div>
                <div class="fg">
                    <label class="fl">Product Name <span class="req">*</span></label>
                    <input type="text" name="product_name" class="fc @error('product_name') is-err @enderror"
                           value="{{ old('product_name') }}" placeholder="e.g. Bottled Water 500ml" required>
                    @error('product_name')<span class="ferr">{{ $message }}</span>@enderror
                </div>
                <div class="fg-row">
                    <div class="fg">
                        <label class="fl">Price (₱) <span class="req">*</span></label>
                        <input type="number" name="price" class="fc @error('price') is-err @enderror"
                               value="{{ old('price') }}" placeholder="0.00" min="0" step="0.01" required>
                        @error('price')<span class="ferr">{{ $message }}</span>@enderror
                    </div>
                    <div class="fg">
                        <label class="fl">Initial Stock</label>
                        <input type="number" name="current_stock" class="fc"
                               value="{{ old('current_stock',0) }}" min="0">
                        <span class="fhint">Default: 0</span>
                    </div>
                </div>
            </div>
            <div class="modal-ft">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-create')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <div class="modal-hd">
            <h3 class="modal-title">Edit Product</h3>
            <button class="modal-x" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form id="form-ep" method="POST">
            @csrf @method('PUT')
            <div class="modal-bd">
                <div class="fg">
                    <label class="fl">Product Code <span class="req">*</span></label>
                    <input type="text" name="product_code" id="ep-code" class="fc" required>
                    <span class="fhint">Must be unique.</span>
                </div>
                <div class="fg">
                    <label class="fl">Product Name <span class="req">*</span></label>
                    <input type="text" name="product_name" id="ep-name" class="fc" required>
                </div>
                <div class="fg">
                    <label class="fl">Price (₱) <span class="req">*</span></label>
                    <input type="number" name="price" id="ep-price" class="fc" min="0" step="0.01" required>
                </div>
            </div>
            <div class="modal-ft">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
function fillEditProduct(id,code,name,price){
    document.getElementById('ep-code').value=code;
    document.getElementById('ep-name').value=name;
    document.getElementById('ep-price').value=price;
    document.getElementById('form-ep').action=`/products/${id}`;
    openModal('modal-edit');
}
@if($errors->any()&&!old('_method'))
    document.addEventListener('DOMContentLoaded',()=>openModal('modal-create'));
@endif
</script>
@endpush