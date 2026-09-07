<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $sections = Section::all();
        return view('products.products', ['products' => $products, 'sections' => $sections]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                'product_name' => 'required|max:255',
                'description' => 'required|max:255',
            ],
            [

                'product_name.required' => 'اسم القسم مطلوب',
                'description.required' => 'الوصف مطلوب',
            ]
        );

        Product::create([
            'product_name' => $request->product_name,
            'section_id' => $request->section_id,
            'description' => $request->description,
        ]);

        session()->flash('message', 'تم اضافة المنتج بنجاح');
        session()->flash('alert-type', 'success');
        return redirect('/products');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Validation
        $request->validate(
            [
                'product_name' => 'required|max:255',
                'description'  => 'required|max:255',
                'section_id'   => 'required|exists:sections,id'
            ],
            [
                'product_name.required' => 'اسم المنتج مطلوب',
                'description.required'  => 'الوصف مطلوب',
                'section_id.required'   => 'القسم مطلوب',
            ]
        );

        // Update
        $product->update([
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'section_id'   => $request->section_id,
        ]);

        // Redirect
        session()->flash('message', 'تم التعديل بنجاح');
        session()->flash('alert-type', 'success');
        return redirect('/products');
        }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        Product::find($id)->delete();
        session()->flash('message', 'تم حذف المنتج بنجاح');
        session()->flash('alert-type', 'danger');
        return redirect('/products');    }
}
