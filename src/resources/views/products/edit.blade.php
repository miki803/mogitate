@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/edit.css')}}">
@endsection

@section('content')
<div class="create-form">
    <div class="create-form__breadcrumb">
        <a href="{{ route('products.index') }}" class="create-form__breadcrumb-link">商品一覧</a>
        ><span>{{ $product->name }}</span>
    </div>
    <div class="create-form__inner">
        <form action="{{ url('/products/' . $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="create-form__group-container">

                <div class="create-form__top">
                    <div class="create-form__image-group">
                        @if ($product->image)
                            <div class="create-form__image-preview">
                                <img src="{{ asset('storage/images/' . $product->image) }}" alt="{{ $product->name }}" width="150">
                            </div>
                            <input class="create-form__input" type="file" name="image" id="image"  >
                        @endif
                        <p class="create-form__error-message">
                            @error('image')
                            {{ $message }}
                            @enderror
                        </p>
                    </div>
                </div>

                <div class="create-form__info">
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
                        <label class="create-form__label">
                            季節
                        </label>
                        <div class="create-form__season-list">
                            @foreach ($seasons as  $season)
                            <label class="create-form__season-label">
                                <input class="create-form__input" type="checkbox" name="season[]" id="season" value="{{ $season }}" {{ in_array($season, $selectedSeasons) ? 'checked' : '' }}>
                                    <span class="create-form__season-text">{{ $season }}</span>
                            </label>
                            @endforeach
                        </div>
                        <p class="create-form__error-message">
                            @error('season')
                            {{ $message }}
                            @enderror
                        </p>
                    </div>
                </div>


                <div class="create-form__description-group">
                    <label class="create-form__label" for="description">
                        商品説明
                    </label>
                    <textarea class="create-form__input" type="text" name="description">{{ old('description' ,$product->description) }}</textarea>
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
            </div>
        </form>
    </div>
</div>
@endsection