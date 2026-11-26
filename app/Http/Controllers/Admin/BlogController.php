<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class BlogController extends Controller
{
    public function index() {
        $blogs = Blog::latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create() {
        return view('admin.blogs.create');
    }

    public function store(Request $request) {
        $this->ensureUploadDidNotExceedPhpLimit($request);

        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except(['_token', 'image']);
        $data['slug'] = Str::slug($request->title);
        $data['image'] = $this->storeBlogImage($request->file('image'));

        // Assign the image explicitly so the uploaded path cannot be dropped
        // by request/mass-assignment handling.
        $blog = new Blog();
        $blog->fill($data);
        $blog->image = $data['image'];
        $blog->save();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog Created!');
    }

    public function edit(Blog $blog) {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog) {
        $this->ensureUploadDidNotExceedPhpLimit($request);

        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Do not let the empty file input overwrite the existing image path.
        $data = $request->except(['_token', '_method', 'image']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
                File::delete(public_path('storage/'.$blog->image));
            }
            $data['image'] = $this->storeBlogImage($request->file('image'));
        }

        if (isset($data['image'])) {
            $blog->image = $data['image'];
            unset($data['image']);
        }
        $blog->fill($data);
        $blog->save();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog Updated!');
    }

    public function destroy(Blog $blog) {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
            File::delete(public_path('storage/'.$blog->image));
        }
        $blog->delete();
        return back()->with('success', 'Blog Deleted!');
    }

    private function storeBlogImage($file): string
    {
        $directory = public_path('storage/blogs');
        File::ensureDirectoryExists($directory);

        $filename = $file->hashName();
        $file->move($directory, $filename);

        return 'blogs/'.$filename;
    }

    private function ensureUploadDidNotExceedPhpLimit(Request $request): void
    {
        $file = $request->file('image');

        if ($file && $file->getError() !== UPLOAD_ERR_OK) {
            $message = in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'Image upload limit exceeded. Maximum allowed image size is 2 MB.'
                : 'Image upload failed. Please choose a valid image and try again.';

            throw ValidationException::withMessages(['image' => $message]);
        }
    }
}
