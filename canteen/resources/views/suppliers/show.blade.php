{{-- resources/views/suppliers/show.blade.php --}}
{{-- Route: GET /suppliers/{supplier}  →  suppliers.show --}}
@extends('layouts.app')
@section('title',$supplier->supplier_name.' — Suppliers')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('suppliers.index') }}">🏭 Suppliers</a>
            <span class="bc-sep">›</span><span class="bc-cur">{{ $supplier->supplier_name }}</span>
        </div>
        <h1 class="page-title">{{ $supplier->supplier_name }}</h1>
        <p class="page-sub">Supplier profile — products delivered and quantities per product.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('suppliers.index') }}" class="btn btn-outline btn-sm">← Back</a>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="table-card">
            <div class="tc-head"><span class="tc-title">📋 Supplier Information</span></div>
            <div class="detail-body">
                <div class="detail-row"><span class="dr-lbl">Supplier Code</span><span class="code-tag">{{ $supplier->supplier_code }}</span></div>
                <div class="detail-row"><span class="dr-lbl">Supplier Name</span><span class="dr-val">{{ $supplier->supplier_name }}</span></div>
                <div class="detail-row"><span class="dr-lbl">Contact Email</span><span class="dr-val">{{ $supplier->contact_email }}</span></div>
                <div class="detail-row"><span class="dr-lbl">Contact Number</span><span class="dr-val">{{ $supplier->contact_number ?? '—' }}</span></div>
                <div class="detail-row"><span class="dr-lbl">Registered</span><span class="dr-val td-muted">{{ $supplier->created_at->format('M d, Y') }}</span></div>
                <div class="detail-row" style="border-bottom:none"><span class="dr-lbl">Total Products</span><span class="badge badge-blue">{{ $supplier->products->count() }} product(s)</span></div>
            </div>
        </div>
    </div>
    <div>
        <div class="table-card">
            <div class="tc-head">
                <span class="tc-title">🛒 Products Supplied &amp; Quantities</span>
                <span class="tc-meta">via withPivot()</span>
            </div>
            <div class="tbl-wrap">
                <table class="dtable">
                    <thead>
                        <tr><th>Code</th><th>Product Name</th><th>Delivery Ref</th><th>Qty Delivered</th><th>Current Stock</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                    @forelse($supplier->products as $prod)
                        <tr>
                            <td><span class="code-tag">{{ $prod->product_code }}</span></td>
                            <td><a href="{{ route('products.show',$prod) }}" class="row-link">{{ $prod->product_name }}</a></td>
                            <td><span class="code-tag">{{ $prod->pivot->delivery_reference }}</span></td>
                            <td><span class="badge badge-blue">{{ number_format($prod->pivot->quantity) }} units</span></td>
                            <td><span class="badge {{ $prod->current_stock>0?'badge-green':'badge-red' }}">{{ number_format($prod->current_stock) }} units</span></td>
                            <td class="td-muted">{{ \Carbon\Carbon::parse($prod->pivot->created_at)->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty" style="padding:32px"><div class="e-ico">🛒</div><div class="e-title">No products yet</div></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($supplier->products->count()>0)
            <div class="detail-body" style="border-top:1px solid var(--border)">
                <div class="detail-row"><span class="dr-lbl">Total Units Delivered</span><span class="dr-val td-num">{{ number_format($supplier->products->sum('pivot.quantity')) }} units</span></div>
                <div class="detail-row" style="border-bottom:none"><span class="dr-lbl">Unique Products</span><span class="dr-val">{{ $supplier->products->count() }} product(s)</span></div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection