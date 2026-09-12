@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="tab">
    <a class="tab__item {{ request('tab') !== 'mylist' ? 'tab__item--active' : '' }}" href="/?keyword={{ request('keyword') }}">
        おすすめ
    </a>
    <a class="tab__item {{ request('tab') === 'mylist' ? 'tab__item--active' : '' }}" href="/?tab=mylist&keyword={{ request('keyword') }}">
        マイリスト
    </a>
</div>
<div class="item-list">
    @foreach ($items as $item)
    <a href="/item/{{ $item->id }}">
        <div class="item-card">
            <div class="item-card__image">
                @if (Str::startsWith($item->image, 'http'))
                    <img src="{{ $item->image }}" alt="{{ $item->name }}">
                @else
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                @endif
            </div>
            @if ($item->purchase)
                <span class="sold">Sold</span>
            @endif
            <p>{{ $item->name }}</p>
        </div>
    </a>
    @endforeach
</div>


@endsection
