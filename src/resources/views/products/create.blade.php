@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/create.css')}}">
@endsection

@section('create')
<div class="create-form">
    <h2 class="create-form__heading">商品登録</h2>
    <div class="create-form__inner">
        <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="create-form__group">
                <label class="create-form__name" for="name">
                    商品名<span class="create-form__required">必須</span>
                </label>
                <input class="create-form__input" type="text" name="name" id="name" value="{{ old('name') }}" placeholder="商品名を入力">
                <p class="create-form__error-message">
                    @error('name')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__price" for="price">
                    値段<span class="create-form__required">必須</span>
                </label>
                <input class="create-form__input" type="text" name="price" id="price" value="{{ old('price') }}" placeholder="値段を入力">
                <p class="create-form__error-message">
                    @error('price')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__image" for="image">
                    商品画像<span class="create-form__required">必須</span>
                </label>
                <input class="create-form__input" type="file" name="image" id="image"  placeholder="ファイルを選択">

                <p class="create-form__error-message">
                    @error('image')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <div class="create-form__season-option">
                    <label class="create-form__season">
                        季節<span class="create-form__required">必須</span>
                        <span class="create-form__multiple">複数選択可</span>
                    </label>
                    <div class="create-form__season-list">
                        @foreach (['春', '夏', '秋', '冬'] as $index => $season)
                            <label class="create-form__season-label">
                                <input class="create-form__season-input" type="checkbox" name="season[]" id="season" value="{{ $season }}"{{ is_array(old('season')) && in_array($season, old('season')) ? 'checked' : '' }}>
                                <span class="create-form__season-text">{{ $season }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <p class="create-form__error-message">
                    @error('season')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__description" for="description">
                    商品説明<span class="create-form__required">必須</span>
                </label>
                <textarea class="create-form__input" type="text" name="description" id="description" value="{{ old('description') }}" placeholder="商品の説明を入力"></textarea>
                <p class="create-form__error-message">
                    @error('description')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__btn-inner" >
                <input class="create-form__register-btn" type="submit" value="戻る" name="register"onclick="window.location='{{ route('products.index') }}'">
                <input class="create-form__register-btn" type="submit" value="登録" name="register">
            </div>
        </form>
    </div>
</div>
@endsection