@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/purchase.css') }}">
@endsection

@section('content')
<form class="purchase" action="/purchase/{{ $item->id }}" method="POST">
    @csrf
    <div class="purchase__main">
        {{-- 商品情報 --}}
        <div class="purchase-item">
            <div class="purchase-item__image">
                @if (Str::startsWith($item->image, 'http'))
                    <img src="{{ $item->image }}" alt="{{ $item->name }}">
                @else
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                @endif
            </div>
            <div class="purchase-item__info">
                <h2>{{ $item->name }}</h2>
                <p>¥{{ number_format($item->price) }}</p>
            </div>
        </div>
        {{-- 支払い方法 --}}
        <div class="purchase-payment">
            <h3>支払い方法</h3>
            <select name="payment_method" id="payment_method">
                <option value="">選択してください</option>
                <option value="convenience"
                    {{ old('payment_method') === 'convenience' ? 'selected' : '' }}>
                    コンビニ払い
                </option>
                <option value="card"
                    {{ old('payment_method') === 'card' ? 'selected' : '' }}>
                    カード支払い</option>
            </select>
            @error('payment_method')
                <p>{{ $message }}</p>
            @enderror
        </div>
        {{-- 配送先 --}}
        <div class="purchase-address">
            <h3>配送先</h3>
            <a href="/purchase/address/{{ $item->id }}">
                変更する
            </a>
            <p>〒{{ $address['postal_code'] }}</p>
            <p>{{ $address['address'] }}</p>
            <p>{{ $address['building'] }}</p>
        </div>
    </div>
    <div class="purchase__summary">
        <div>
            <span>商品代金</span>
            <span>¥{{ number_format($item->price) }}</span>
        </div>
        <div>
            <span>支払い方法</span>
            <span id="selected-payment">未選択</span>
        </div>
        <button type="submit">
            購入する
        </button>
    </div>
</form>
<script>
    const paymentSelect = document.getElementById('payment_method');
    const selectedPayment = document.getElementById('selected-payment');

    function updatePaymentText() {
        if (paymentSelect.value === '') {
            selectedPayment.textContent = '未選択';
        } else {
            selectedPayment.textContent =
                paymentSelect.options[paymentSelect.selectedIndex].text;
        }
    }

    paymentSelect.addEventListener('change', function () {
        selectedPayment.textContent =
            paymentSelect.options[paymentSelect.selectedIndex].text;
    });
    updatePaymentText();
</script>
@endsection