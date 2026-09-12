@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/address.css') }}">
@endsection

@section('content')

<div class="address-edit">
    <h1>住所の変更</h1>
    <form action="/purchase/address/{{ $item->id }}" method="POST">
        @csrf
        @method('PATCH')
        <div>
            <label for="postal_code">郵便番号</label>
            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
            @error('postal_code')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="address">住所</label>
            <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}">
            @error('address')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="building">建物名</label>
            <input type="text" name="building" id="building" value="{{ old('building', $user->building) }}">
        </div>
        <button type="submit">更新する</button>
    </form>
</div>

@endsection