@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// new product</p>
        <h1 class="pt">Add <span class="a">Product</span></h1>
    </div>
    <a href="{{ route('products.index') }}" class="btn btng btnsm">Back</a>
</div>
<div class="card" style="max-width:760px">
    <div class="ci">
        <div class="sh2"><span class="sh2l">Product Info</span><span class="sh2ln"></span></div>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="fg">
                <div class="fgp">
                    <label>Product Code</label>
                    <input type="text" name="product_code" placeholder="PRD-001" value="{{ old('product_code') }}">
                    @error('product_code')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp">
                    <label>Price (PHP)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" value="{{ old('price') }}">
                    @error('price')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf">
                    <label>Product Name</label>
                    <input type="text" name="product_name" placeholder="e.g. Bottled Water 500ml" value="{{ old('product_name') }}">
                    @error('product_name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf" style="margin-top:8px">
                    <button type="submit" class="btn btnrose btnf">Save Product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection