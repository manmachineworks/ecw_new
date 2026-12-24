<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogMedia;
use App\Models\BlogSetting;
use App\Models\BlogTag;
use App\Models\User;
use App\Services\BlogMediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogLibraryController extends Controller
{
    private function model(string $kind): string
    {
        return match ($kind) {
            'categories' => BlogCategory::class, 'tags' => BlogTag::class, 'authors' => BlogAuthor::class, 'media' => BlogMedia::class, 'settings' => BlogSetting::class, default => abort(404)
        };
    }

    public function index(Request $request, string $kind)
    {
        $model = $this->model($kind);

        return view('admin.blog.library', ['kind' => $kind, 'items' => $model::latest()->paginate(20), 'editing' => $request->filled('edit') ? $model::findOrFail($request->integer('edit')) : null, 'users' => $kind === 'authors' ? User::orderBy('name')->get(['id', 'name']) : collect()]);
    }

    public function save(Request $request, string $kind)
    {
        $model = $this->model($kind);
        if ($kind === 'media') {
            $data = $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=8000,max_height=8000', 'alt' => 'required|string|max:191']);
            app(BlogMediaService::class)->store($request->file('image'), $data['alt']);
        } elseif ($kind === 'settings') {
            $data = $request->validate(['description' => 'required|string|max:1000', 'editorial_policy' => 'nullable|string|max:5000']);
            foreach ($data as $key => $value) {
                BlogSetting::updateOrCreate(['key' => $key], ['value' => $value]);
                Cache::forget('blog.setting.'.$key);
            }
        } else {
            $item = $request->filled('id') ? $model::findOrFail($request->integer('id')) : new $model;
            $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name', ''))]);
            $rules = ['slug' => ['required', 'max:191', 'alpha_dash', Rule::unique($item->getTable())->ignore($item->id)]];
            if ($kind === 'authors') {
                $rules += ['user_id' => ['required', 'exists:users,id', Rule::unique('blog_authors')->ignore($item->id)], 'bio' => 'nullable|string|max:5000'];
            } else {
                $rules += ['name' => 'required|string|max:191', 'description' => 'nullable|string|max:2000', 'meta_title' => 'nullable|string|max:191', 'meta_description' => 'nullable|string|max:1000', 'is_active' => 'required|boolean', 'sort_order' => 'required|integer|min:0|max:10000'];
            }
            $item->fill($request->validate($rules))->save();
        }

        return redirect()->route('admin.blog.library', $kind)->with('status', 'Saved successfully.');
    }

    public function destroy(string $kind, int $id)
    {
        $model = $this->model($kind);
        $item = $model::findOrFail($id);
        if ($kind === 'authors') {
            abort_if($item->posts()->withTrashed()->exists(), 422, 'Reassign this author’s articles before deleting the profile.');
        }
        // Uploaded files remain on disk so existing article images never break.
        if ($kind === 'media') {
            abort(422, 'Media cannot be deleted while it may be referenced in article content.');
        }
        if ($kind === 'settings') {
            abort(403);
        }
        $item->delete();

        return back()->with('status', 'Deleted successfully.');
    }
}
