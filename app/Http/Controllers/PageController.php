<?php

namespace App\Http\Controllers;

use App\Category;
use App\Http\Resources\ProductResource;
use App\Product;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function index()
    {
        return view('main');
    }

    public function about()
    {
        return view('about');
    }

    public function category($category_slug)
    {
        $category = Category::query()->where('slug', $category_slug)->first();
        if (!$category) {
            abort(404);
        }

        $products = Product::query()->where('category_id', $category->id)->paginate(6);

        foreach ($products as &$product) {
            $isImageExists = File::exists(public_path($product->image));
            $image = $isImageExists ? "/$product->image" : "/images/no_image.jpg";
            $product->image = $image;
        }

        return view('category', [
            'category' => $category,
            'products' => $products,
        ]);
    }

    public function categoryProduct($category_slug, $product_slug)
    {
        $category = Category::query()->where('slug', $category_slug)->first();
        if (!$category) {
            abort(404);
        }

        $product = Product::query()->where('category_id', $category->id)->where('slug', $product_slug)->first();
        if (!$product) {
            abort(404);
        }

        $isImageExists = File::exists(public_path($product->image));
        $image = $isImageExists ? "/$product->image" : "/images/no_image.jpg";
        $product->image = $image;

        return view('product', [
            'category' => $category,
            'product' => $product,
        ]);
    }
}
