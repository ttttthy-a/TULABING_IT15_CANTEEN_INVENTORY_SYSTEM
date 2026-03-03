@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// record delivery</p>
        <h1 class="pt">Stock <span class="a">Entry</span></h1>
    </div>
    <a href="{{ route('products.index') }}" class="btn btng btnsm">Cancel</a>
</div>
<div class="card" style="max-width:760px">
    <div class="ci">
        <div class="sh2"><span class="sh2l">Delivery Details</span><span class="sh2ln"></span></div>
        <form method="POST" action="{{ route('stock-entries.store') }}">
            @csrf
            <div class="fg">
                <div class="fgp sf">
                    <label>Product</label>
                    <select name="product_id">
                        <option value="">Select a product</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                    @error('product_id')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf">
                    <label>Supplier</label>
                    <select name="supplier_id">
                        <option value="">Select a supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp">
                    <label>Quantity</label>
                    <input type="number" name="quantity" min="1" placeholder="0" value="{{ old('quantity') }}">
                    @error('quantity')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp">
                    <label>Delivery Reference</label>
                    <input type="text" name="delivery_reference" placeholder="DEL-2026-001" value="{{ old('delivery_reference') }}">
                    @error('delivery_reference')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf" style="margin-top:8px">
                    <button type="submit" class="btn btnrose btnf">Submit Stock Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection