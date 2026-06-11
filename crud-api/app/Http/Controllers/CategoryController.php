<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Unique;

class CategoryController extends Controller
{
    // 1. GET ALL CATEGORIES (GET /api/categories)
    public function index()
    {
        return response()->json(Category::all(), 200);
    }

    // 2. CREATE A NEW CATEGORY (POST /api/categories)
    public function store(Request $request)
    {
        // Enforce the required fields shown on page 6 of your homework 
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:categories,name',
            'description' => 'required|string',
            'is_active' => 'sometimes|boolean'
        ], [
            // These messages match your assignment instructions perfectly 
            'name.required' => 'The name field is required.',
            'name,unique' => 'The category name has already been taken',
            'description.required' => 'The description field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $category = Category::create($request->all());
        return response()->json($category, 201);
    }
   
    // 3. READ A SINGLE CATEGORY BY ID (GET /api/categories/{id})
    public function show($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        return response()->json($category, 200);
    }

    // 4. UPDATE AN EXISTING CATEGORY (PUT /api/categories/{id})
    public function update(Request $request, mixed $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:categories,name,' . $id,
            'description' => 'required|string',
            'is_active' => 'sometimes|boolean'
        ], [
            'name.required' => 'The name field is required.',
            'name.unique'=> 'The category name has already been taken',
            'description.required' => 'The description field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $category->update($request->all());
        return response()->json($category, 200);
    }


    // 5. DELETE A CATEGORY (DELETE /api/categories/{id})
    public function destroy($id)
    {
        // ១. ស្វែងរក Category តាមរយៈ ID ជាមុនសិន
        $category = Category::find($id);

        // ២. បើស្វែងរកមិនឃើញ (ID មិនមានក្នុង DB) បោះសារប្រាប់ថា Not Found
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Category with ID {$id} not found."
            ], 404);
        }

        // ៣. រក្សាទុកព័ត៌មាន (ID និង Name) ទុកជាមុន មុននឹងបញ្ជាលុបវាចេញពី Database
        $deletedId = $category->id;
        $deletedName = $category->name;

        // ៤. ធ្វើការលុប Category នេះចេញ
        $category->delete();

        // ៥. បោះសារត្រឡប់ទៅវិញយ៉ាងលម្អិត (បង្ហាញទាំង ID និង ឈ្មោះដែលបានលុប)
        return response()->json([
            'success' => true,
            'message' => "Category successfully deleted.",
            'deleted_info' => [
                'id'   => $deletedId,
                'name' => $deletedName
            ]
        ], 200);
    }

  
}