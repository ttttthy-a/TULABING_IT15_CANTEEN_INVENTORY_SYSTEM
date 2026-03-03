@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// inventory</p>
        <h1 class="pt">All <span class="a">Products</span></h1>
    </div>
    <a href="{{ route('products.create') }}" class="btn btnrose">+ New Product</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>#</th><th>Code</th><th>Product Name</th><th>Price</th><th>Stock</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($products as $i => $product)
            <tr>
                <td class="tm">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</td>
                <td><span class="badge blav">{{ $product->product_code }}</span></td>
                <td class="tp">{{ $product->product_name }}</td>
                <td class="ta">{{ $product->price }}</td>
                <td><span class="badge {{ $product->current_stock < 10 ? 'bred' : 'brose' }}">{{ $product->current_stock }} units</span></td>
                <td style="text-align:right"><a href="{{ route('products.show', $product->id) }}" class="btn btnsm">View &rarr;</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="et">No products yet. Add your first one.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection