@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// supply chain</p>
        <h1 class="pt">All <span class="a">Suppliers</span></h1>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btngold">+ New Supplier</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>#</th><th>Code</th><th>Supplier Name</th><th>Email</th><th>Contact</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($suppliers as $i => $supplier)
            <tr>
                <td class="tm">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</td>
                <td><span class="badge bgold">{{ $supplier->supplier_code }}</span></td>
                <td class="tp">{{ $supplier->supplier_name }}</td>
                <td style="color:var(--ink2)">{{ $supplier->contact_email }}</td>
                <td class="tm">{{ $supplier->contact_number }}</td>
                <td style="text-align:right"><a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btnsm">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="et">No suppliers added yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection