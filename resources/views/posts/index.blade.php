@extends('layouts.app')

@section('title', 'Posts')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    {{-- Título + CTA --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight font-[Merriweather]"> Últimos posts</h1>
        </div>
        <a href="{{ route('posts.create') }}"
           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow">
           + Novo Post
        </a>
    </div>

    {{-- Flash message --}}
    @if ($message = Session::get('success'))
        <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            {{ $message }}
        </div>
    @endif

    @if (count($posts) > 0)
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <div class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 shadow-sm bg-white">
                    
                    {{-- Imagem de capa --}}
                    <a href="{{ route('posts.show', $post) }}">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ asset('images/' . $post->image) }}"
                                 alt="Capa do post"
                                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.05]" />
                        </div>
                    </a>

                    {{-- Conteúdo --}}
                    <div class="flex flex-col flex-grow p-4">
                        <h2 class="text-lg sm:text-xl font-semibold leading-tight mb-1">
                            <a href="{{ route('posts.show', $post) }}"
                               class="hover:underline decoration-2">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <p class="text-sm text-neutral-500 mb-2">
                            por {{ $post->author->name ?? 'Autor(a) desconhecido(a)' }} • 
                            {{ $post->created_at->format('d M Y') }}
                        </p>

                        <p class="text-neutral-700 leading-relaxed line-clamp-3 flex-grow">
                            {{ $post->description }}
                        </p>

                        {{-- Ações --}}
                        <div class="flex items-center justify-between mt-4">
                            <a href="{{ route('posts.show', $post) }}" 
                               class="text-indigo-600 font-medium hover:underline">
                               Ler mais →
                            </a>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('posts.edit', $post->id) }}"
                                   class="px-3 py-1 text-sm rounded-lg bg-yellow-500 text-white hover:bg-yellow-600">
                                   Editar
                                </a>

                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Deseja excluir esta postagem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-neutral-500">Nenhum post encontrado.</div>
    @endif
</div>
@endsection
