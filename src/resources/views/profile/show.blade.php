@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')
<div class="profile">
    <div class="profile__header">
        <div class="profile__user">
            <div class="profile__image">
                @if ($user->image)
                    <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}">
                @endif
            </div>
            <h1>{{ $user->name }}</h1>
        </div>
        <a class="profile__edit" href="/mypage/profile">
            プロフィールを編集
        </a>
    </div>
    <div class="profile__tabs">
        <a class="{{ request('page') === 'sell' ? 'profile__tab--active' : '' }}" href="/mypage?page=sell">出品した商品</a>
        <a class="{{ request('page') === 'buy' ? 'profile__tab--active' : '' }}" href="/mypage?page=buy">購入した商品</a>
    </div>
    @if (request('page') === 'buy')
        <div class="profile__items">
            @foreach ($purchases as $purchase)
                <div class="profile__item">
                    <a href="/item/{{ $purchase->item_id }}">
                        @if (Str::startsWith($purchase->item->image, 'http'))
                            <img
                                src="{{ $purchase->item->image }}"
                                alt="{{ $purchase->item->name }}"
                            >
                        @else
                            <img
                                src="{{ asset('storage/' . $purchase->item->image) }}"
                                alt="{{ $purchase->item->name }}"
                            >
                        @endif
                        <p>{{ $purchase->item->name }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
    @if (request('page') === 'sell')
    <div class="profile__items">
        @foreach ($items as $item)
            <div class="profile__item">
                <a href="/item/{{ $item->id }}">
                    @if (Str::startsWith($item->image, 'http'))
                        <img src="{{ $item->image }}" alt="{{ $item->name }}">
                    @else
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                    @endif
                    <p>{{ $item->name }}</p>
                </a>
            </div>
        @endforeach
    </div>
    @endif
</div>
@endsection