@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/sell.css') }}">
@endsection

@section('content')

<form class="sell-form" action="/sell" method="POST" enctype="multipart/form-data">
    @csrf
    <h1>商品の出品</h1>
    <div class="sell-form__image">
        <label class="sell-form__image-label">
            商品画像
        </label>
        <div class="sell-form__image-box">
            <label class="sell-form__image-button" for="image">
                画像を選択する
            </label>
            <input id="image" type="file" name="image" accept=".jpeg,.jpg,.png">
        </div>
        @error('image')
            <p class="sell-form__error">
                {{ $message }}
            </p>
        @enderror
    </div>
    <div class="sell-form__section">
        <h2 class="sell-form__section-title">
            商品の詳細
        </h2>
        <div class="sell-form__group">
            <label>カテゴリー</label>
            <div class="sell-form__categories">
                @foreach ($categories as $category)
                    <label class="sell-form__category">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                            {{ in_array(
                                $category->id,
                                old('categories', [])
                            ) ? 'checked' : '' }}>
                        <span>
                            {{ $category->name }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('categories')
                <p class="sell-form__error">
                    {{ $message }}
                </p>
            @enderror
        </div>
        <div class="sell-form__group">
            <label for="condition_id">
                商品の状態
            </label>
            <select class="sell-form__select" name="condition_id" id="condition_id">
                <option value="">
                    選択してください
                </option>
                @foreach ($conditions as $condition)
                    <option value="{{ $condition->id }}"
                        {{ old('condition_id') == $condition->id
                            ? 'selected'
                            : '' }}>
                        {{ $condition->name }}
                    </option>
                @endforeach
            </select>
            @error('condition_id')
                <p class="sell-form__error">
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
    <div class="sell-form__section">
        <h2 class="sell-form__section-title">
            商品名と説明
        </h2>
        <div class="sell-form__group">
            <label for="name">
                商品名
            </label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}">
            @error('name')
                <p class="sell-form__error">
                    {{ $message }}
                </p>
            @enderror
        </div>
        <div class="sell-form__group">
            <label for="brand">
                ブランド名
            </label>
            <input id="brand" type="text" name="brand" value="{{ old('brand') }}">
        </div>
        <div class="sell-form__group">
            <label for="description">
                商品の説明
            </label>
            <textarea
                id="description"
                name="description"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="sell-form__error">
                    {{ $message }}
                </p>
            @enderror
        </div>
        <div class="sell-form__group sell-form__price">
            <label for="price">
                販売価格
            </label>
            <input id="price" type="number" name="price" value="{{ old('price') }}">
            @error('price')
                <p class="sell-form__error">
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
    <button class="sell-form__button" type="submit">
        出品する
    </button>
</form>

@endsection