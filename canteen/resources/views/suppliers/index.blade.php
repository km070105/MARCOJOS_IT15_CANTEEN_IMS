{{-- resources/views/suppliers/index.blade.php --}}
{{-- Route: GET /suppliers  →  suppliers.index --}}
@extends('layouts.app')
@section('title','Suppliers — Canteen IMS')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <span>🏠</span><span class="bc-sep">›</span><span class="bc-cur">Suppliers</span>
        </div>
        <h1 class="page-title">🏭 Suppliers</h1>
        <p class="page-sub">Manage supplier companies — code, name, contact, and email.</p>
    </div>
    <div class="head-actions">
        <button class="btn btn-outline btn-sm" onclick="exportCSV('suppliers-table','suppliers')">⬇ Export</button>
        <button class="btn btn-primary" onclick="openModal('modal-create')">+ Add Supplier</button>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card" style="--tc:var(--green)">
        <span class="s-ico">🏭</span>
        <div class="s-val">{{ $suppliers->total() }}</div>
        <div class="s-lbl">Total Suppliers</div>
    </div>
    <div class="stat-card" style="--tc:var(--blue)">
        <span class="s-ico">📦</span>
        <div class="s-val">{{ $suppliers->filter(fn($s)=>$s->products->count()>0)->count() }}</div>
        <div class="s-lbl">Active Suppliers</div>
    </div>
    <div class="stat-card" style="--tc:var(--yellow)">
        <span class="s-ico">⚠️</span>
        <div class="s-val">{{ $suppliers->filter(fn($s)=>$s->products->count()===0)->count() }}</div>
        <div class="s-lbl">No Deliveries Yet</div>
    </div>
    <div class="stat-card" style="--tc:var(--purple)">
        <span class="s-ico">🔢</span>
        <div class="s-val">{{ $suppliers->sum(fn($s)=>$s->products->count()) }}</div>
        <div class="s-lbl">Total Stock Entries</div>
    </div>
</div>

<div class="toolbar">
    <form method="GET" action="{{ route('suppliers.index') }}" class="tf">
        <div class="sw"><span class="si">🔍</span>
            <input type="text" name="search" class="search-input"
                   placeholder="Search code, name, or email…" value="{{ request('search') }}" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
        @if(request('search'))
        <a href="{{ route('suppliers.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
        @endif
    </form>
    <div class="tf-r"><span class="cbadge">{{ $suppliers->total() }} record(s)</span></div>
</div>

<div class="table-card">
    <div class="tc-head">
        <span class="tc-title">Supplier List</span>
        <span class="tc-meta">{{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} of {{ $suppliers->total() }}</span>
    </div>
    <div class="tbl-wrap">
        <table class="dtable" id="suppliers-table">
            <thead>
                <tr>
                    <th>#</th><th>Supplier Code</th><th>Supplier Name</th>
                    <th>Contact Email</th><th>Contact Number</th>
                    <th>Products</th><th>Status</th><th>Created</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($suppliers as $s)
                <tr>
                    <td class="td-id">{{ $s->id }}</td>
                    <td><span class="code-tag">{{ $s->supplier_code }}</span></td>
                    <td><a href="{{ route('suppliers.show',$s) }}" class="row-link">{{ $s->supplier_name }}</a></td>
                    <td class="td-muted">{{ $s->contact_email }}</td>
                    <td class="td-muted">{{ $s->contact_number ?? '—' }}</td>
                    <td><span class="badge {{ $s->products->count()>0?'badge-green':'badge-gray' }}">{{ $s->products->count() }} product(s)</span></td>
                    <td>
                        @if($s->products->count()>0)
                            <span class="badge badge-green"><span class="dot"></span> Active</span>
                        @else
                            <span class="badge badge-yellow"><span class="dot"></span> Inactive</span>
                        @endif
                    </td>
                    <td class="td-muted">{{ $s->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="act-row">
                            <a href="{{ route('suppliers.show',$s) }}" class="act-btn" title="View">👁</a>
                            <button class="act-btn act-edit" title="Edit"
                                onclick="fillEditSupplier({{ $s->id }},'{{ addslashes($s->supplier_code) }}','{{ addslashes($s->supplier_name) }}','{{ addslashes($s->contact_email) }}','{{ addslashes($s->contact_number??'') }}')">✏️</button>
                            <form action="{{ route('suppliers.destroy',$s) }}" method="POST" class="d-inline"
                                  onsubmit="return confirmDel(event,'{{ $s->supplier_name }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="act-btn act-del" title="Delete">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">
                    <div class="empty">
                        <div class="e-ico">🏭</div>
                        <div class="e-title">No suppliers found</div>
                        <div class="e-sub">{{ request('search') ? 'No results for "'.request('search').'".' : 'Add your first supplier.' }}</div>
                        <button class="btn btn-primary mt16" onclick="openModal('modal-create')">+ Add Supplier</button>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="pagi-wrap">{{ $suppliers->appends(request()->query())->links() }}</div>
    @endif
</div>

{{-- MODAL CREATE --}}
<div class="modal-overlay" id="modal-create">
    <div class="modal">
        <div class="modal-hd">
            <h3 class="modal-title">Add New Supplier</h3>
            <button class="modal-x" onclick="closeModal('modal-create')">✕</button>
        </div>
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <div class="modal-bd">
                <div class="fg">
                    <label class="fl">Supplier Code <span class="req">*</span></label>
                    <input type="text" name="supplier_code" class="fc @error('supplier_code') is-err @enderror"
                           value="{{ old('supplier_code') }}" placeholder="e.g. SUP-001" required>
                    @error('supplier_code')<span class="ferr">{{ $message }}</span>@enderror
                    <span class="fhint">Must be unique.</span>
                </div>
                <div class="fg">
                    <label class="fl">Supplier Name <span class="req">*</span></label>
                    <input type="text" name="supplier_name" class="fc @error('supplier_name') is-err @enderror"
                           value="{{ old('supplier_name') }}" placeholder="e.g. FreshFoods Co." required>
                    @error('supplier_name')<span class="ferr">{{ $message }}</span>@enderror
                </div>
                <div class="fg">
                    <label class="fl">Contact Email <span class="req">*</span></label>
                    <input type="email" name="contact_email" class="fc @error('contact_email') is-err @enderror"
                           value="{{ old('contact_email') }}" placeholder="supplier@email.com" required>
                    @error('contact_email')<span class="ferr">{{ $message }}</span>@enderror
                    <span class="fhint">Must be unique.</span>
                </div>
                <div class="fg" style="margin-bottom:0">
                    <label class="fl">Contact Number</label>
                    <input type="text" name="contact_number" class="fc" value="{{ old('contact_number') }}" placeholder="09xx-xxx-xxxx">
                </div>
            </div>
            <div class="modal-ft">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-create')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Supplier</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <div class="modal-hd">
            <h3 class="modal-title">Edit Supplier</h3>
            <button class="modal-x" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form id="form-es" method="POST">
            @csrf @method('PUT')
            <div class="modal-bd">
                <div class="fg">
                    <label class="fl">Supplier Code <span class="req">*</span></label>
                    <input type="text" name="supplier_code" id="es-code" class="fc" required>
                    <span class="fhint">Must be unique.</span>
                </div>
                <div class="fg">
                    <label class="fl">Supplier Name <span class="req">*</span></label>
                    <input type="text" name="supplier_name" id="es-name" class="fc" required>
                </div>
                <div class="fg">
                    <label class="fl">Contact Email <span class="req">*</span></label>
                    <input type="email" name="contact_email" id="es-email" class="fc" required>
                    <span class="fhint">Must be unique.</span>
                </div>
                <div class="fg" style="margin-bottom:0">
                    <label class="fl">Contact Number</label>
                    <input type="text" name="contact_number" id="es-phone" class="fc">
                </div>
            </div>
            <div class="modal-ft">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Supplier</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
function fillEditSupplier(id,code,name,email,phone){
    document.getElementById('es-code').value=code;
    document.getElementById('es-name').value=name;
    document.getElementById('es-email').value=email;
    document.getElementById('es-phone').value=phone;
    document.getElementById('form-es').action=`/suppliers/${id}`;
    openModal('modal-edit');
}
@if($errors->any()&&!old('_method'))
    document.addEventListener('DOMContentLoaded',()=>openModal('modal-create'));
@endif
</script>
@endpush