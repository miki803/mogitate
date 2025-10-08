@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/edit.css')}}">
@endsection

@section('content')
<div class="create-form">
    <h2 class="create-form__heading">商品編集</h2>
    <div class="create-form__inner">
        <form action="{{ url('/products/' . $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="create-form__group">
                <label class="create-form__label" for="image">
                    商品画像
                </label>
                <input class="create-form__input" type="file" name="image" id="image"  >

                <p class="create-form__error-message">
                    @error('image')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__label" for="name">
                    商品名
                </label>
                <input class="create-form__input" type="text" name="name" value="{{ old('name',$product->name) }}">
                <p class="create-form__error-message">
                    @error('name')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__label" for="price">
                    値段
                </label>
                <input class="create-form__input" type="text" name="price"  value="{{ old('price', $product->price) }}" >
                <p class="create-form__error-message">
                    @error('price')
                    {{ $message }}
                    @enderror
                </p>
            </div>


            <div class="create-form__group">
                <select class="create-form__season-option">
                    <label class="create-form__label">
                        季節
                    </label>
                    @foreach($seasons as $season)
                    <div class="create-form__season-list">
                        @php
                            $selectedSeasons = old('season', $product->season);
                        @endphp
                        <label class="create-form__season-label">
                            <input class="create-form__input" type="checkbox" name="season" id="season" value="1" {{in_array(1,$selectedSeasons) ? 'checked' : '' }}>
                            <span class="create-form__season-text">春</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="2" {{in_array(2,$selectedSeasons)  ? 'checked' : '' }}>
                            <span class="create-form__season-text">夏</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="3" {{in_array(3,$selectedSeasons)  ? 'checked' : '' }}>
                            <span class="create-form__season-text">秋</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="4" {{in_array(4,$selectedSeasons)  ? 'checked' : '' }}>
                            <span class="create-form__season-text">冬</span>
                        </label>
                    </div>
                </select>
                <p class="create-form__error-message">
                    @error('season')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__label" for="description">
                    商品説明
                </label>
                <textarea class="create-form__input" type="text" name="description" >{{ old('description' ,$product->description) }}</textarea>
                <p class="create-form__error-message">
                    @error('description')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="create-form__btn-inner" >
                <input class="create-form__back-btn" type="submit" value="戻る" name="back">
                <input class="create-form__register-btn" type="submit" value="変更を保存" name="register">
            </div>
        </form>
    </div>
</div>
@endsection