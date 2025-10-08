@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/create.css')}}">
@endsection

@section('content')
<div class="create-form">
    <h2 class="create-form__heading">商品登録</h2>
    <div class="create-form__inner">
        <form action="" method="post">
            @csrf

            <div class="create-form__group">
                <label class="create-form__label" for="name">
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
                <label class="create-form__label" for="price">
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
                <label class="create-form__label" for="image">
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
                    <label class="create-form__label">
                        季節<span class="create-form__required">必須</span>
                    </label>
                    <div class="create-form__season-list">
                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="1" {{old('season')==1 ? 'checked' : '' }}>
                            <span class="create-form__season-text">春</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="2" {{old('season')==2  ? 'checked' : '' }}>
                            <span class="create-form__season-text">夏</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="3" {{old('season')==3  ? 'checked' : '' }}>
                            <span class="create-form__season-text">秋</span>
                        </label>

                        <label class="create-form__season-label">
                            <input class="create-form__input" type="radio" name="season" id="season" value="4" {{old('season')==4  ? 'checked' : '' }}>
                            <span class="create-form__season-text">冬</span>
                        </label>
                    </div>
                </div>
                <p class="create-form__error-message">
                    @error('season')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="create-form__group">
                <label class="create-form__label" for="description">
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
                <input class="create-form__back-btn" type="submit" value="戻る" name="back">
                <input class="create-form__register-btn" type="submit" value="登録" name="register">
            </div>
        </form>
    </div>
</div>
@endsection