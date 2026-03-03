@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// supplier profile</p>
        <h1 class="pt">{{ $supplier->supplier_name }}</h1>
    </div>
    <a href="{{ route('suppliers.index') }}" class="btn btng btnsm">Back</a>
</div>
<div class="sr">
    <div class="sb" style="background:var(--goldl);border-color:var(--gold)">
        <div class="sbl">Supplier Code</div>
        <div class="sbv"><span class="badge bgold">{{ $supplier->supplier_code }}</span></div>
    </div>
    <div class="sb">
        <div class="sbl">Email</div>
        <div class="sbv" style="font-size:.82rem;font-family:'Space Grotesk',sans-serif">{{ $supplier->contact_email }}</div>
    </div>
    <div class="sb" style="background:var(--peach)">
        <div class="sbl">Contact Number</div>
        <div class="sbv" style="font-size:.95rem">{{ $supplier->contact_number }}</div>
    </div>
</div>
<div class="sh2"><span class="sh2l">Products Supplied</span><span class="sh2ln"></span></div>
<div class="card">
    <table>
        <thead><tr><th>Product</th><th>Qty Delivered</th><th>Delivery Ref</th></tr></thead>
        <tbody>
            @forelse($supplier->products as $product)
            <tr>
                <td class="tp">{{ $product->product_name }}</td>
                <td class="ta">{{ $product->pivot->quantity }}</td>
                <td><span class="badge blav">{{ $product->pivot->delivery_reference }}</span></td>
            </tr>
            @empty
            <tr><td colspan="3" class="et">No deliveries recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection