@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

@section('content')
<div class="item-detail">
    <div class="item-detail__image">
    @if (Str::startsWith($item->image, 'http'))
        <img src="{{ $item->image }}" alt="{{ $item->name }}">
    @else
        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
    @endif
</div>
    <div class="item-detail__content">
        <div class="item-detail__heading">
            <h1>{{ $item->name }}</h1>
            <p>{{ $item->brand }}</p>
            <p>¥{{ number_format($item->price) }}(税込)</p>
        </div>
        <div class="item-detail__actions">
            <div class="item-detail__like">
                <form action="/item/{{$item->id}}/like" method="POST">
                    @csrf

                    @if (Auth::check() && $item->likes->where('user_id', Auth::id())->isNotEmpty())
                        <button type="submit">
                            <img src="{{ asset('images/Heart Duck Icon (2).png') }}" alt="いいね">
                        </button>
                    @else
                        <button type="submit">
                            <img src="{{ asset('images/Heart Duck Icon (1).png') }}" alt="いいね">
                        </button>
                    @endif
                </form>
                <span>{{ $item->likes->count() }}</span>
            </div>
            <div class="item-detail__comment-count">
                <img src="{{ asset('images/ふきだしのアイコン from estra via Slack.png') }}" alt="コメント">
                <span>{{ $item->comments->count() }}</span>
            </div>
        </div>
        <div class="item-detail__purchase">
            @if ($item->purchase)
                <span>Sold</span>
            @else
                <a href="/purchase/{{ $item->id }}">
                    購入手続きへ
                </a>
            @endif
        </div>
        <div class="item-detail__description">
            <h2>商品説明</h2>
            <p>{{ $item->description }}</p>
        </div>
        <div class="item-detail__information">
            <h2>商品の情報</h2>
            <div class="item-detail__info-row">
                <span class="item-detail__info-label">カテゴリー</span>
                <div class="item-detail__categories">
                    @foreach ($item->categories as $category)
                        <span class="item-detail__category">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div class="item-detail__info-row">
                <span class="item-detail__info-label">商品の状態</span>
                <span>{{ $item->condition->name }}</span>
            </div>
        </div>
        <div class="item-detail__comments">
            <h2 class="comment__title">コメント({{ $item->comments->count() }})</h2>
            @foreach($item->comments as $comment)
                <div class="comment-list__item">
                    <div class="comment-list__user">
                        <div class="comment-list__icon">
                            @if ($comment->user->image)
                                <img src="{{ asset('storage/' . $comment->user->image) }}" alt="{{ $comment->user->name }}">
                            @endif
                        </div>
                        <p>{{ $comment->user->name }}</p>
                    </div>
                    <div class="comment-list__text">
                        {{ $comment->comment }}
                    </div>
                </div>
            @endforeach
            <form class="comment-form" action="/item/{{ $item->id }}" method="POST">
                @csrf
                <label class="comment-form__label" for="comment">商品へのコメント</label>
                <textarea class="comment-form__textarea" name="comment" id="comment" maxlength="255">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="comment-form__error">{{ $message }}</p>
                @enderror
                <button class="comment-form__button" type="submit">コメントを送信する</button>
            </form>
        </div>
    </div>
</div>
@endsection