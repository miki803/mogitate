<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //商品一覧
    public function index(Request $request)
    {
        $query = Product::query();

        // 検索処理
        if ($request->filled('keyword')){
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        //並び替え処理
        if ($request->filled('sort')){
            if ($request->sort === 'high'){
                $query->orderBy('price', 'desc');
            }elseif ($request->sort === 'low'){
                $query->orderBy('price', 'desc');
            }
        }

        $products = $query->paginate(6);

        return view('products.index', compact('products'));
    }


    // 商品登録フォーム
    public function create()
    {
        $seasons = ['春', '夏', '秋', '冬'];
        return view('products.create', compact('seasons'));
    }


    // 商品登録処理
    public function store(ProductRequest $request)
    {
        $product = new Product();

        if ($request->hasFile('image')){
            $path = $request->file('image')->store('public/images');
            $product->image = basename($path);
        }

        $product = Product::create([
            'name'=> $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $request->file('image')->store('public/images'),
        ]);

        $seasonIds = Season::whereIn('name', $request->season)->pluck('id')->toArray();
        $product->seasons()->sync($seasonIds);

        return redirect()->route('products.index');
    }


    // 商品詳細
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $seasons = $product->seasons;
        return view('products.show', compact('product', 'seasons'));
    }

    // 商品編集
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $seasons = ['春', '夏', '秋', '冬'];
        $selectedSeasons = $product->seasons->pluck('name')->toArray();
        return view('products.edit', compact('product', 'seasons','selectedSeasons'));
    }

    // 商品更新
    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validated();

        // 商品画像の処理
        if ($request->hasFile('image')){
            $path = $request->file('image')->store('public/images');
            $product->image = basename($path);
        }

        $product->name = $data['name'];
        $product->price = $data['price'];
        $product->season = json_encode($data['season']);
        $product->save();

        $seasonIds = Season::whereIn('name', $data['season'])->pluck('id')->toArray();
        $product->seasons()->sync($seasonIds);

        return redirect()->route('products.index');
    }



    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();
        return redirect('/products');
    }
}
