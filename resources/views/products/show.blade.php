@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// product detail</p>
        <h1 class="pt">{{ $product->product_name }}</h1>
    </div>
    <a href="{{ route('products.index') }}" class="btn btng btnsm">Back</a>
</div>
<div class="sr">
    <div class="sb">
        <div class="sbl">Product Code</div>
        <div class="sbv"><span class="badge blav">{{ $product->product_code }}</span></div>
    </div>
    <div class="sb" style="background:var(--goldl);border-color:var(--gold)">
        <div class="sbl">Price</div>
        <div class="sbv gold">{{ $product->price }}</div>
    </div>
    <div class="sb" style="background:var(--peach)">
        <div class="sbl">Current Stock</div>
        <div class="sbv">{{ $product->current_stock }} <span style="font-size:.75rem;color:var(--ink3);font-weight:400">units</span></div>
    </div>
</div>
<div class="sh2"><span class="sh2l">Delivery History</span><span class="sh2ln"></span></div>
<div class="card">
    <table>
        <thead><tr><th>Supplier</th><th>Qty</th><th>Delivery Ref</th><th>Date</th></tr></thead>
        <tbody>
            @forelse($product->suppliers as $supplier)
            <tr>
                <td class="tp">{{ $supplier->supplier_name }}</td>
                <td class="ta">{{ $supplier->pivot->quantity }}</td>
                <td><span class="badge bgold">{{ $supplier->pivot->delivery_reference }}</span></td>
                <td class="tm">{{ $supplier->pivot->created_at }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="et">No stock entries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection