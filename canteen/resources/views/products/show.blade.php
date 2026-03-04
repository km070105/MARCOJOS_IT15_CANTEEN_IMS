{{-- resources/views/products/show.blade.php --}}
{{-- Route: GET /products/{product}  →  products.show --}}
{{-- Controller passes: $product (with suppliers via withPivot) --}}
@extends('layouts.app')
@section('title',$product->product_name.' — Products')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('products.index') }}">🛒 Products</a>
            <span class="bc-sep">›</span>
            <span class="bc-cur">{{ $product->product_name }}</span>
        </div>
        <h1 class="page-title">{{ $product->product_name }}</h1>
        <p class="page-sub">Product detail — suppliers, stock history, and info.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">← Back</a>
    </div>
</div>

<div class="detail-grid">

    {{-- LEFT: Product Info --}}
    <div>
        <div class="table-card mb20">
            <div class="tc-head"><span class="tc-title">📋 Product Information</span></div>
            <div class="detail-body">
                <div class="detail-row">
                    <span class="dr-lbl">Product Code</span>
                    <span class="code-tag">{{ $product->product_code }}</span>
                </div>
                <div class="detail-row">
                    <span class="dr-lbl">Product Name</span>
                    <span class="dr-val">{{ $product->product_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="dr-lbl">Price</span>
                    <span class="dr-val td-num">₱{{ number_format($product->price, 2) }}</span>
                </div>
                <div class="detail-row">
                    <span class="dr-lbl">Current Stock</span>
                    @if($product->current_stock === 0)
                        <span class="badge badge-red">0 units</span>
                    @elseif($product->current_stock < 10)
                        <span class="badge badge-yellow">{{ $product->current_stock }} units</span>
                    @else
                        <span class="badge badge-green">{{ number_format($product->current_stock) }} units</span>
                    @endif
                </div>
                <div class="detail-row">
                    <span class="dr-lbl">Created At</span>
                    <span class="dr-val td-muted">{{ $product->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="detail-row" style="border-bottom:none">
                    <span class="dr-lbl">Last Updated</span>
                    <span class="dr-val td-muted">{{ $product->updated_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Suppliers + Stock History --}}
    <div>

        {{-- All suppliers that delivered this product --}}
        <div class="table-card mb20">
            <div class="tc-head">
                <span class="tc-title">🏭 Suppliers That Delivered This Product</span>
                <span class="tc-meta">{{ $product->suppliers->count() }} supplier(s)</span>
            </div>
            <div class="tbl-wrap">
                <table class="dtable">
                    <thead>
                        <tr>
                            <th>Supplier Code</th>
                            <th>Supplier Name</th>
                            <th>Delivery Ref</th>
                            <th>Qty Delivered</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($product->suppliers as $supplier)
                        <tr>
                            <td><span class="code-tag">{{ $supplier->supplier_code }}</span></td>
                            <td>
                                <a href="{{ route('suppliers.show',$supplier) }}" class="row-link">
                                    {{ $supplier->supplier_name }}
                                </a>
                            </td>
                            <td><span class="code-tag">{{ $supplier->pivot->delivery_reference }}</span></td>
                            <td><span class="badge badge-blue">{{ number_format($supplier->pivot->quantity) }} units</span></td>
                            <td class="td-muted">{{ \Carbon\Carbon::parse($supplier->pivot->created_at)->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">
                            <div class="empty" style="padding:32px">
                                <div class="e-ico">🏭</div>
                                <div class="e-title">No deliveries yet</div>
                                <div class="e-sub">No stock entries for this product.</div>
                            </div>
                        </td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Total stock history summary --}}
        <div class="table-card">
            <div class="tc-head"><span class="tc-title">📊 Stock History Summary</span></div>
            <div class="detail-body">
                <div class="detail-row">
                    <span class="dr-lbl">Total Deliveries</span>
                    <span class="dr-val">{{ $product->suppliers->count() }} entries</span>
                </div>
                <div class="detail-row">
                    <span class="dr-lbl">Total Units Received</span>
                    <span class="dr-val td-num">
                        {{ number_format($product->suppliers->sum('pivot.quantity')) }} units
                    </span>
                </div>
                <div class="detail-row" style="border-bottom:none">
                    <span class="dr-lbl">Current Stock</span>
                    <span class="dr-val">
                        <span class="badge {{ $product->current_stock > 0 ? 'badge-green' : 'badge-red' }}">
                            {{ number_format($product->current_stock) }} units
                        </span>
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection