<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Catimage;
use App\Models\CatChildrenImage;

class CategoryController extends Controller {

    public function category() {
        return view('pages.laravel-examples.add-category');
    }
    
    public function createCategory() {
        $user = auth()->user();
        //dd($user);           // Full user object
        //dd($user->role);     // User role only
        //dd(auth()->id());    // User ID

         $categories = Categorie::when(!auth()->user()->isAdmin(), function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->with([
            'catimages' => fn ($q) => $q->where('status', 'active')
        ])
        ->get();
		return view('pages.laravel-examples.dashboard-categories',compact('categories'));
	}

    public function updateCategory($id) {
        $categories = Categorie::with('catimages')->findOrFail($id);
        return view('pages.laravel-examples.update-category',compact('categories'));
    }

    public function saveCategories(Request $request) {
        $iconPath = "";
        if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
            $iconPath = $request->file('icon')->store('images', 'public');
        }
        $category = Categorie::findOrFail($request->categoryid);
        $category->name =$request->name;
        $category->fullname=$request->fullname;
        $category->status=$request->status;
        if(!empty($iconPath)) {
            $category->icon=$iconPath;
        }
        $category->save();
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public');
                Catimage::create([
                    'image_name' =>$path,
                    'category_id' =>$category->id,
                    'path' => $path,
                ]);
            }
        }
        return redirect()->route('category-management');
    }

    public function viewCategoryImage($id,$catImageId = null) {
        $category = Categorie::with('catimages')->findOrFail($id);
        $image = null;
        if($catImageId) {
            $image = Catimage::findOrFail($catImageId);
            return view('pages.laravel-examples.image-category',compact('category','image'));
        }
        return view('pages.laravel-examples.image-category',compact('category','image'));
    }

    public function saveTemple(Request $request) {
        $iconPath = "";
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
            $iconPath = $request->file('icon')->store('images', 'public');
        }

        $catId = Categorie::create([
            'name' =>$request->name,
            'fullname' =>$request->name,
            'icon' => $iconPath,
            'user_id' => auth()->id(),
            'status' => $request->status
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public');
                Catimage::create([
                    'image_name' =>$path,
                    'category_id' =>$catId->id,
                    'path' => $path,
                ]);
            }
        }
        return redirect()->route('category-management');
    }

    public function saveImageDescription(Request $request) {
        $catImageId = $request->catImageId;
        $catId = $request->catId;
        $iconPath="";
        if ($request->hasFile('images') && $request->file('images')->isValid()) {
            $path = $request->file('images')->store('images', 'public');
        }
        if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
            $iconPath = $request->file('icon')->store('images', 'public');
        }
        $postAddedDate = $request->postAddedDate ? $request->postAddedDate : null;
        if($catImageId) {
            $categoryImage = Catimage::findOrFail($catImageId);
            $categoryImage->name =$request->name;
            $categoryImage->description=$request->description;
            $categoryImage->address = $request->address;
            $categoryImage->status = $request->status;
            if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
                $categoryImage->icon = $iconPath;
            }
            $categoryImage->postAddedDate = $postAddedDate;
            $categoryImage->category_id =$catId;
            if ($request->hasFile('images') && $request->file('images')->isValid()) {
                $categoryImage->path = $path;
            }
            $categoryImage->save();
        } else {
            Catimage::create([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'status' => $request->status,
                'postAddedDate' =>$postAddedDate,
                'icon' =>$iconPath,
                'image_name'  => isset($path) ? $path : "",
                'category_id' => $catId,
                'path'        => isset($path) ? $path : "",
            ]);
        }
        return redirect()->route('view-category-image.view',['id' => $catId]);
    }

    public function destroy($id) {
        $resource = Categorie::findOrFail($id);
        $resource->delete();
        return redirect()->route('category-management')->with('success', 'Resource deleted successfully.');
    }

    public function destroyCategoryImage($id,$catImageId = null) {
        $image = Catimage::where('category_id', $id)->first();
        $resource = Catimage::findOrFail($catImageId);
        $resource->delete();
        if ($image) {
            return redirect()->route('view-category-image.view',['id' => $id])->with('success', 'Resource deleted successfully.');
        } else {
            return redirect()->route('category-management')->with('success', 'Resource deleted successfully.');
        }
    }

    public function deleteCategoryChildren($catImageId,$catChildId = null) {
        $image = CatChildrenImage::where('cat_image_id',$catImageId)->first();
        if ($image) {
            $resource = CatChildrenImage::findOrFail($catChildId);
            $resource->delete();
            return redirect()->route('add-category-children.add',['catImageId' => $catImageId])->with('success', 'Resource deleted successfully.');
        } else {
            return redirect()->route('category-management')->with('success', 'Resource deleted successfully.');
        }
    }

    public function addCategoryChildren($catImageId = null,$catChildId = null) {
        $image = Catimage::with('catChildren')->findOrFail($catImageId);
        $category = Categorie::with('catimages')->findOrFail($image->category_id);
        if($catChildId) {
            //$catChildren = CatChildrenImage::where('cat_image_id', $catImageId)->first();    
            $catChildren = CatChildrenImage::findOrFail($catChildId);
        } else {
            $catChildren="";
        }
        if($catChildren) {
            return view('pages.laravel-examples.category-children',compact('category','catChildren','image'));
        }
        return view('pages.laravel-examples.category-children',compact('category','catChildren','image'));
    }

    public function saveImageChildren(Request $request) {
        $catImageId = $request->catImageId;
        $catChildren = $request->catChildren;
        if ($request->hasFile('images') && $request->file('images')->isValid()) {
            $path = $request->file('images')->store('images', 'public');
        } else {
            $path = "";
        }
        if($catChildren) {
            $category = CatChildrenImage::findOrFail($request->catChildren);
            $category->name =$request->name;
            $category->description=$request->description;
            $category->image_name= $path;
            $category->address=$request->address;
            $category->image_name= $path;
            $category->status= $request->status;
            $category->path = $path;
            $category->save();
        } else {
            CatChildrenImage::create([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'image_name'  =>  $path,
                'cat_image_id' => $catImageId,
                'path'        => $path,
                'status' => $request->status
            ]);
        }
        return redirect()->route('add-category-children.add',['catImageId' => $catImageId])->with('success', 'Resource added successfully.');
    }


}
