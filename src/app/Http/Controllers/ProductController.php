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
                $query->orderBy('price', 'asc');
            }
        }

        $products = $query->paginate(6);

        return view('products.index', compact('products'));
    }


    public function create()
    {
        $seasons = ['春', '夏', '秋', '冬'];
        return view('products.create', compact('seasons'));
    }


    public function store(ProductRequest $request)
    {
        $product = new Product();

        if ($request->hasFile('image')){
            $path = $request->file('image')->store('public/images');
            $product->image = basename($path);
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;

        $product->season = json_encode($request->season);

        $product->save();

        return redirect('/products');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    //商品編集,更新処理
    public function update(Request $request, $id)
    {
        // 入力値を取得
        $data = $request->validated();

        // 商品画像の処理
        if ($request->hasFile('image')){
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // DB更新
        $product->update([
            'name' => $data['name'],
            'price' => $data['price'],
            'description' => $data['description'],
            'image' => $data['image'] ?? $product->image
        ]);

        if (isset($data['seasons'])){
            $product->seasons()->sync($data['seasons']);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
    }
}
