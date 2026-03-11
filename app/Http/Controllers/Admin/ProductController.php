<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductVariation;
use App\Models\ProductVideo;
use App\Models\ProductVariationOption;
use App\Models\ProductSpecification;
use App\Models\HsnCode;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Support\Facades\Validator;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:Product Show', only: ['index']),
            new Middleware('permission:Product Create', only: ['basic_info_create','basic_info_process']),
            new Middleware('permission:Product Edit', only: ['basic_info_edit','basic_info_edit_process','price_edit','price_edit_process','product_images_edit','product_images_process']),
            new Middleware('permission:Product Delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $proucts = Product::all();
        return view('admin.products.index',compact('proucts'));
    }

    public function basic_info_create(){
        $categorys = Category::where('is_visible',1)->where('parent_id',null)->get();
        $brands = Brand::where('is_visible',1)->get();
        $hsnCodes = HsnCode::all();
        return view('admin.products.basic_info',compact('categorys','brands','hsnCodes'));
    }

    public function basic_info_process(Request $request){
        $request->validate([
            'product_name' => 'required|string|max:255',
            'hsn_code' => 'required',
            'brand' => 'nullable|exists:brands,id',
            'sort_description' => 'nullable',
            'long_description' => 'nullable',
            'product_type' => 'nullable|in:simple,attribute',
        ]);

        $HsnCode = HsnCode::where('hsn_code', $request->hsn_code)->first();
        $product = new Product();
        $product->name = $request->product_name;
        $product->hsn_code = $request->hsn_code;
        $product->slug = createSlug($request->product_name, Product::class);
        $product->brand_id = $request->brand;
        $product->product_type = $request->product_type ?? 'simple';
        $product->sort_description = $request->sort_description;
        $product->long_description = $request->long_description;
        $product->price = 0.00;
        $product->product_price = 0.00;
        $product->discount_rate = 0;
        $product->discount_price = 0.00;
        $product->gst_rate = $HsnCode->percentage;
        $product->gst_amount = 0.00;
        $product->total_price = 0.00;
        $product->is_special = $request->is_special;
        $product->is_home = $request->is_home;
        $product->is_featured = $request->is_featured;
        $product->is_visible = $request->is_visible;
        $res = $product->save();

        if ($request->has('categories')) {  
            $product->categories()->sync($request->categories);
        }
        

        if($res){
            if($product->product_type == 'simple'){
                return redirect(route('products.price-edit',$product->id))->with(['success'=>'Basic Information Added Successfully']);
            }
            else{
                return redirect(route('products.product-veriation-edit',$product->id))->with(['success'=>'Basic Information Added Successfully']);
            }
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function basic_info_edit(Request $request){
        $categorys = Category::where('is_visible',1)->where('parent_id',null)->get();
        $product = Product::find($request->id);
        $selectedCategories = $product->categories->pluck('id')->toArray();
        $brands = Brand::where('is_visible',1)->get();
        $hsnCodes = HsnCode::all();
        return view('admin.products.basic_info_edit',compact('categorys','product','selectedCategories','brands','hsnCodes'));
    }

    public function basic_info_edit_process(Request $request){
        $product = Product::find($request->product_id);
        if($product->name != $request->product_name){
            $product->name = $request->product_name;
            $product->slug = createSlug($request->product_name, Product::class);
        }
        $HsnCode = HsnCode::where('hsn_code', $request->hsn_code)->first();
        $product->hsn_code = $request->hsn_code;
        $product->brand_id = $request->brand;
        $product->product_type = $request->product_type;
        $product->gst_rate = $HsnCode->percentage;
        $product->sort_description = $request->sort_description;
        $product->long_description = $request->long_description;
        $product->is_special = $request->is_special;
        $product->is_home = $request->is_home;
        $product->is_featured = $request->is_featured;
        $product->is_visible = $request->is_visible;
        $res = $product->update();

        if ($request->has('categories')) {  
            $product->categories()->sync($request->categories);
        }

        if ($request->has('attribute_values')) {
            $product->filterAttributeValues()->sync($request->attribute_values);
        }

        if($res){
            // return redirect(route('products.price-edit',$product->id))->with(['success'=>'Basic Information Added Successfully']);

            if($product->product_type == 'simple'){
                return redirect(route('products.price-edit',$product->id))->with(['success'=>'Basic Information Added Successfully']);
            }
            else{
                return redirect(route('products.product-veriation-edit',$product->id))->with(['success'=>'Basic Information Added Successfully']);
            }
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function price_edit(Request $request){
        if(request()->segment(4) == ''){
			return redirect(route('products.basic-info-create'))->with(['error'=>'Please Fill Basic Information']);
		}
        $product = Product::find($request->id);
        return view('admin.products.price_edit',compact('product'));
    }

    public function price_edit_process(Request $request){
        $product = Product::find($request->product_id);
        $product->price = $request->product_price;
        $product->discount_rate = $request->discount_rate;
        // $product->discounted_price = $request->product_price - (($request->discount_rate / 100) * $request->product_price);
        $product->gst_rate = $request->gst_rate;
        $product->total_price = $request->total_price;
        // $product->gst_amount = ($request->gst_rate / 100) * $product->discounted_price;
        $product->discount_price = ($request->discount_rate / 100) * $request->product_price;
        $gstRate = $request->gst_rate/100;
        $product->gst_amount = ($request->total_price * $gstRate) / (1 + $gstRate);
        $product->product_price = $request->total_price - $product->gst_amount;
        $res = $product->update();
        if($res){
            return redirect(route('products.specification-edit',$product->id))->with(['success'=>'Price Details Updated Successfully']);
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function specification_edit(Request $request){
        if(request()->segment(4) == ''){
			return redirect(route('products.basic-info-create'))->with(['error'=>'Please Fill Basic Information']);
		}
        $product = Product::find($request->id);
        return view('admin.products.specifications_edit',compact('product'));
    }

    public function specification_edit_process(Request $request){
        $res = 2;
        if(!empty($request->title)){
            foreach($request->title as $key => $value){
                if(empty(trim($value))) {
                    continue;
                }
                $spec = new ProductSpecification();
                $spec->product_id = $request->product_id;
                $spec->title = $value;
                $spec->description = $request->description[$key];
                $spec->save();
                $res = 1;
            }
        }
        if($res == 1){
            return redirect(route('products.product-video-edit', $request->product_id))->with(['success'=>'Specifications Details Updated Successfully']);
        }elseif($res == 2){
            return redirect(route('products.product-video-edit', $request->product_id));
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function specification_delete_process($id){
        $spec = ProductSpecification::find($id);
        if($spec){
            $spec->delete();
            return redirect()->back()->with(['success'=>'Specifications Deleted Successfully']);
        }
    }

    public function product_video_edit(Request $request){
        if(request()->segment(4) == ''){
			return redirect(route('products.basic-info-create'))->with(['error'=>'Please Fill Basic Information']);
		}
        $product = Product::find($request->id);
        return view('admin.products.product_video_edit',compact('product'));
    }

    public function product_video_edit_process(Request $request){
        $res = 2;
        if(!empty($request->video_link)){
            foreach($request->video_link as $key => $value){
                if(empty(trim($value))) {
                    continue;
                }
                $spec = new ProductVideo();
                $spec->product_id = $request->product_id;
                $spec->video_link = $value;
                $spec->is_visible = 1;
                $spec->save();
                $res = 1;
            }
        }
        if($res == 1){
            return redirect(route('products.inventory-edit', $request->product_id))->with(['success'=>'Video Details Updated Successfully']);
        }elseif($res == 2){
            return redirect(route('products.inventory-edit', $request->product_id));
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function product_video_delete_process($id){
        $spec = ProductVideo::find($id);
        if($spec){
            $spec->delete();
            return redirect()->back()->with(['success'=>'Video Deleted Successfully']);
        }
    }

    public function inventory_edit(Request $request){
        if(request()->segment(4) == ''){
			return redirect(route('products.basic-info-create'))->with(['error'=>'Please Fill Basic Information']);
		}
        $data['title'] = 'Products';
        $data['product'] = Product::find($request->id);
        return view('admin.products.inventory_edit')->with($data);
    }

    public function inventory_edit_process(Request $request){ 
        $product = Product::find($request->product_id);
        $request->validate([
            'sku' => 'nullable|unique:products,sku,'.$product->id,
        ]);
        $product->sku = $request->sku;
        $product->stock	= $request->stock ?? 0;
        $res = $product->update();
        if($res){
            // return redirect(route('products.variation-edit',$product->id))->with(['success'=>'Inventory Updated Successfully']);
            return redirect(route('products.product-images-edit',$product->id))->with(['success'=>'Inventory Updated Successfully']);
        }else{
            return redirect()->back()->with(['error'=>'Some error occurs!']);
        }
    }

    public function product_images_edit(Request $request)
    {
        if(request()->segment(4) == '') {
            return redirect(route('products.basic-info-create'))->with('error','Please Fill Basic Information');
        }
        
        $product = Product::find($request->id);
        $product_images = $product->getMedia('products-media');
        $variations = $product->variations()->with('options')->get();
        
        return view('admin.products.product_images_edit', compact('product', 'product_images', 'variations'));
    }

    public function product_images_process(Request $request){
        return redirect(route('product.index'))->with(['success'=>'Updated Successfully']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function productGalleryStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $product = Product::findOrFail($request->product_id);
            
            // Get variation option info
            $optionId = $request->option_id ?? 0;
            $optionName = 'Default';
            
            if ($optionId) {
                $option = ProductVariationOption::find($optionId);
                $optionName = $option ? $option->variation_name : 'Default';
            }

            $media = $product
                ->addMedia($file)
                ->withCustomProperties([
                    'file_id' => $request->file_id,
                    'option_id' => $optionId,
                    'option_name' => $optionName,
                    'is_main' => false
                ])
                ->toMediaCollection('products-media');

            return response()->json(['success' => 'File uploaded successfully!']);
        }
        
        return response()->json(['error' => 'File not uploaded!'], 500);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function productTempImages(Request $request)
    {
        $file_id = $request->file_id;
        $product_id = $request->product_id;

        $product = Product::find($product_id);
        $mediaItems = $product->getMedia('products-media');
        $media = $mediaItems->firstWhere('custom_properties.file_id', $file_id);
        
        if ($media) {
            $optionId = $media->getCustomProperty('option_id', 0);
            $optionName = $media->getCustomProperty('option_name', 'Default');
            
            $html = '<img src="' . $media->getUrl() . '" alt="">' .
                '<a href="javascript:void(0)" class="btn-img-delete btn-delete-product-img" data-file-id="' . $media->getCustomProperty('file_id') . '" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove this Item"><i class="fa fa-trash-o text-light"></i></a>';
            if ($media->getCustomProperty('option_id')){
                $html .= '<span class="badge bg-info option-badge" style="z-index:99999999;">'. $media->getCustomProperty('option_name').'</span>';
            }
            // Check if this is the main image
            if ($media->getCustomProperty('is_main', false)) {
                $html .= '<a href="javascript:void(0)" class="float-start btn btn-success btn-sm waves-effect btn-set-image-main" style="padding: 0 4px;" data-file-id="' . $media->getCustomProperty('file_id') . '">Main</a>';
            } else {
                $html .= '<a href="javascript:void(0)" class="float-start btn btn-secondary btn-sm waves-effect btn-set-image-main" style="padding: 0 4px;" data-file-id="' . $media->getCustomProperty('file_id') . '">Main</a>';
            }

            return response()->json(['html' => $html]);
        }

        return response()->json(['error' => 'Media not found.'], 404);
    }

    public function delete_product_media(Request $request){
        $file_id=$request->file_id;
        $product_id=$request->product_id;
        $product = Product::findOrFail($product_id);
        $mediaItem = $product->getMedia('products-media')->firstWhere('custom_properties.file_id', $file_id);

        // Check if media exists
        if ($mediaItem) {
            $mediaItem->delete(); // Delete the media
            return response()->json('Media deleted successfully!');
        }
        return response()->json('Media Not Found');
    }

    public function set_main_product_image(Request $request)
    {
        $file_id = $request->file_id;
        $product_id = $request->product_id;
        $option_id = $request->option_id ?? 0;

        $product = Product::findOrFail($product_id);
        $mediaItems = $product->getMedia('products-media');

        // Reset 'is_main' for all images in the same option group
        foreach ($mediaItems as $media) {
            // $mediaOptionId = $media->getCustomProperty('option_id', 0);
            // if ($mediaOptionId == $option_id) {
                $media->setCustomProperty('is_main', false)->save();
            // }
        }

        // Set 'is_main' for the selected file
        $mainImage = $mediaItems->firstWhere('custom_properties.file_id', $file_id);
        if ($mainImage) {
            $mainImage->setCustomProperty('is_main', true)->save();
        }

        // Generate HTML for all media items
        $html = '';
        foreach ($mediaItems as $media) {
            $optionId = $media->getCustomProperty('option_id', 0);
            $optionName = $media->getCustomProperty('option_name', 'Default');
            
            $html .= '<li class="media" id="uploaderFile' . $media->getCustomProperty('file_id') . '" data-option-id="' . $optionId . '">' .
                        '<img src="' . $media->getUrl() . '" alt="">' .
                        '<a href="javascript:void(0)" class="btn-img-delete btn-delete-product-img" data-file-id="' . $media->getCustomProperty('file_id') . '" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove this Item"><i class="fa fa-trash-o text-light"></i></a>';
            if ($media->getCustomProperty('option_id')){
                $html .= '<span class="badge bg-info option-badge" style="z-index:99999999;">'. $media->getCustomProperty('option_name').'</span>';
            }
            if ($media->getCustomProperty('is_main')) {
                $html .= '<a href="javascript:void(0)" class="float-start btn btn-success btn-sm waves-effect btn-set-image-main" style="padding: 0 4px;" data-file-id="' . $media->getCustomProperty('file_id') . '">Main</a>';
            } else {
                $html .= '<a href="javascript:void(0)" class="float-start btn btn-secondary btn-sm waves-effect btn-set-image-main" style="padding: 0 4px;" data-file-id="' . $media->getCustomProperty('file_id') . '">Main</a>';
            }
            
            $html .= '</li>';
        }

        return response()->json(['html' => $html]);
    }

    public function veriation_edit(Request $request){
        if(request()->segment(4) == ''){
			return redirect(route('products.basic-info-create'))->with(['error'=>'Please Fill Basic Information']);
		}
        $product = Product::with(['variations.options'])->find($request->id);
        
        return view('admin.products.variations_edit',compact('product'));
    }

    public function storeVariation(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string'
        ]);

        $variation = ProductVariation::create([
            'product_id' => $request->product_id,
            'name' => $request->name
        ]);

        return response()->json(['success' => true, 'variation' => $variation]);
    }

    public function destroyVariation(string $id){
        $product = ProductVariation::findOrFail($id);
        if($product){
            $res = $product->delete();
            if($res){
                return back()->with('success','Deleted Successfully');
            }else{
                return back()->with('error','Not Deleted');
            }
        }else{
            return back()->with('error','Not Found');
        }
    }

    public function storeVariationOption(Request $request)
    {
        $request->validate([
            'variation_id' => 'required|exists:product_variations,id',
            'type' => 'required|in:color,image,text',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'value' => $request->type == 'image' ? 'required|image|max:2048' : 'required',
        ]);

        if ($request->type == 'image' && $request->hasFile('value')) {
            $media = $request->file('value')->store('variations', 'public');
            $value = $media;
        } else {
            $value = $request->value;
        }
    
        // Create the variation option
        $option = ProductVariationOption::create([
            'variation_id' => $request->variation_id,
            'variation_type' => $request->type,
            'variation_name' => $request->variation_name,
            'value' => $value,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);
    
        // If it's an image, use Spatie Media Library
        if ($request->hasFile('value') && $request->type == 'image') {
            $option->addMedia($request->file('value'))->toMediaCollection('variation-option');
        }
    
        return response()->json([
            'success' => true,
            'option' => [
                'id' => $option->id,
                'type' => ucfirst($option->variation_type),
                'value' => $option->type == 'image' ? $option->getFirstMediaUrl('variation-option') : $option->value,
                'price' => $option->price,
                'stock' => $option->stock,
            ],
        ]);
    }

    public function destroyVariationOption(string $id){
        $product = ProductVariationOption::findOrFail($id);
        if($product){
            $res = $product->delete();
            if($res){
                return back()->with('success','Deleted Successfully');
            }else{
                return back()->with('error','Not Deleted');
            }
        }else{
            return back()->with('error','Not Found');
        }
    }


    public function destroy(string $id){
        $product = Product::findOrFail($id);
        if($product){
            $res = $product->delete();
            if($res){
                return back()->with('success','Deleted Successfully');
            }else{
                return back()->with('error','Not Deleted');
            }
        }else{
            return back()->with('error','Not Found');
        }
    }

    public function hsn_code()
    {
        $hsnCodes = HsnCode::paginate(15)->withQueryString();
        return view('admin.hsn-code.index', compact('hsnCodes'));
    }

    public function hsn_code_create()
    {
        return view('admin.hsn-code.create');
    }

    public function hsn_code_edit($id)
    {
        $hsnCode = HsnCode::find($id);
        return view('admin.hsn-code.edit', compact('hsnCode'));
    }

    // Store & Update
    public function hsn_code_create_update(Request $request)
    {
        $request->validate([
            'hsn_code'   => 'required|string|max:20',
            'percentage' => 'required|numeric|min:0|max:100',
        ]);

        HsnCode::updateOrCreate(
            ['id' => $request->id],
            [
                'hsn_code'   => $request->hsn_code,
                'percentage' => $request->percentage
            ]
        );

        return redirect()
            ->back()
            ->with('success', 'HSN Code saved successfully.');
    }

    public function hsn_code_delete($id)
    {
        $hsnCode = HsnCode::find($id);
        $hsnCode->delete();
        return redirect()->back()->with('success', 'HSN Code Delete successfully.');
    }
}
