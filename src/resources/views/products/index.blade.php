@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css')}}">
@endsection

@section('content')
<div class="create-form">

    <div class="create-form__heading">
        <h2 class="create-form__heading-inner">商品一覧</h2>
        <button class="create-form__heading-btn" type="button" onclick="location.href='{{ route('products.create') }}'">+商品を追加</button>
    </div>

    <div class="create-form__inner">

        <form class="create-form__keyword" action="{{ route('products.index') }}" method="GET" class="search-area">
            <input class="create-form__keyword-input" type="text" name="keyword" value="{{ request('keyword') }}" placeholder="商品名を検索" class="search-input">
            <button type="submit" class="btn">検索</button>

            <select name="sort" onchange="this.form.submit()" class="sort-select">

                <option value="">価格順で表示</option>
                <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>高い順</option>
                <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>安い順</option>
            </select>
        </form>

        <div class="product-area">
            <div class="product-grid">
                @foreach ($products as $product)
                <div class="product-card">
                    <a href="{{ route('products.edit', $product->id) }}">
                        <img src="{{ asset('storage/images/' . $product->image) }}" alt="{{ $product->name }}">
                    </a>
                    <p class="name">{{ $product->name }}</p>
                    <p class="price">¥{{ number_format($product->price) }}</p>
                </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection


