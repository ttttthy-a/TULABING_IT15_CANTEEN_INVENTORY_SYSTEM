@extends('layout')
@section('content')
<div class="ph">
    <div>
        <p class="ey">// new supplier</p>
        <h1 class="pt">Add <span class="a">Supplier</span></h1>
    </div>
    <a href="{{ route('suppliers.index') }}" class="btn btng btnsm">Back</a>
</div>
<div class="card" style="max-width:760px">
    <div class="ci">
        <div class="sh2"><span class="sh2l">Supplier Info</span><span class="sh2ln"></span></div>
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div class="fg">
                <div class="fgp">
                    <label>Supplier Code</label>
                    <input type="text" name="supplier_code" placeholder="SUP-001" value="{{ old('supplier_code') }}">
                    @error('supplier_code')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" placeholder="+63 9XX XXX XXXX" value="{{ old('contact_number') }}">
                    @error('contact_number')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf">
                    <label>Supplier Name</label>
                    <input type="text" name="supplier_name" placeholder="Company or person name" value="{{ old('supplier_name') }}">
                    @error('supplier_name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf">
                    <label>Contact Email</label>
                    <input type="email" name="contact_email" placeholder="email@supplier.com" value="{{ old('contact_email') }}">
                    @error('contact_email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="fgp sf" style="margin-top:8px">
                    <button type="submit" class="btn btngold btnf">Save Supplier</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection