<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Listagem de posts
    public function index()
    {
        $posts = Post::latest()->paginate(6); // ou ->get() se quiser todos
        return view('posts.index', compact('posts')); // ajustado para posts.index
    }

    // Formulário de criação
    public function create()
    {
        return view('posts.create');
    }

    // Salvar novo post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $file_name = time() . '.' . $request->image->getClientOriginalExtension();
        $request->image->move(public_path('images'), $file_name);

        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $file_name,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post criado com sucesso.');
    }

    // Mostrar post individual
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // Formulário de edição
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // Atualizar post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $file_name = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images'), $file_name);
            $data['image'] = $file_name;
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Post atualizado com sucesso.');
    }

    // Excluir post
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post excluído com sucesso.');
    }
}
