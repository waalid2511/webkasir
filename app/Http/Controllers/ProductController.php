<?php

namespace App\Http\Controllers;

//import model product
use App\Models\Product; 

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\Request;

//import Http Request
use Illuminate\Http\RedirectResponse;

//import Facades Storage
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index() : View
    {
        //get all products
        $products = Product::latest()->paginate(10);

        //render view with products
        return view('products.index', compact('products'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            //validate form
            $validated = $request->validate([
                'image'         => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
                'title'         => 'required|min:3',
                'description'   => 'required|min:5',
                'price'         => 'required|numeric|min:0',
                'stock'         => 'required|numeric|min:0'
            ]);

            //upload image
            if (!$request->hasFile('image')) {
                return redirect()->back()->withErrors(['image' => 'Gambar wajib diupload.'])->withInput();
            }

            $image = $request->file('image');
            $imageName = $image->hashName();
            
            // Ensure directory exists
            $directory = storage_path('app/public/products');
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Store image using Storage facade (more reliable)
            $stored = Storage::disk('public')->putFileAs('products', $image, $imageName);
            
            if (!$stored) {
                return redirect()->back()->withErrors(['image' => 'Gagal menyimpan gambar.'])->withInput();
            }

            //create product
            Product::create([
                'image'         => $imageName,
                'title'         => $validated['title'],
                'description'   => $validated['description'],
                'price'         => $validated['price'],
                'stock'         => $validated['stock']
            ]);

            //redirect to index
            return redirect()->route('products.index')->with(['success' => 'Data Berhasil Disimpan!']);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error storing product: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }
    
    /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function show(string $id): View
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //render view with product
        return view('products.show', compact('product'));
    }
    
    /**
     * edit
     *
     * @param  mixed $id
     * @return View
     */
    public function edit(string $id): View
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //render view with product
        return view('products.edit', compact('product'));
    }
        
    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'image'         => 'image|mimes:jpeg,jpg,png|max:2048',
            'title'         => 'required|min:5',
            'description'   => 'required|min:10',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric'
        ]);

        //get product by ID
        $product = Product::findOrFail($id);

        //check if image is uploaded
        if ($request->hasFile('image')) {
            try {
                //delete old image if exists
                if ($product->image && Storage::disk('public')->exists('products/' . $product->image)) {
                    Storage::disk('public')->delete('products/' . $product->image);
                }

                //upload new image
                $image = $request->file('image');
                $imageName = $image->hashName();
                
                // Store using Storage facade
                $stored = Storage::disk('public')->putFileAs('products', $image, $imageName);
                
                if (!$stored) {
                    return redirect()->back()->withErrors(['image' => 'Gagal menyimpan gambar.'])->withInput();
                }

                //update product with new image
                $product->update([
                    'image'         => $imageName,
                    'title'         => $request->title,
                    'description'   => $request->description,
                    'price'         => $request->price,
                    'stock'         => $request->stock
                ]);
            } catch (\Exception $e) {
                \Log::error('Error updating product image: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'Gagal mengupload gambar: ' . $e->getMessage()])->withInput();
            }

        } else {

            //update product without image
            $product->update([
                'title'         => $request->title,
                'description'   => $request->description,
                'price'         => $request->price,
                'stock'         => $request->stock
            ]);
        }

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Diubah!']);
    }
    
    /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //delete image
        Storage::delete('public/products/'. $product->image);

        //delete product
        $product->delete();

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}