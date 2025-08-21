<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Imagem de capa --}}
            @if($post->image)
                <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    <img src="{{ asset('images/' . $post->image) }}" 
                         alt="Capa do post" 
                         class="w-full h-64 object-cover">
                </div>
            @endif

            {{-- Conteúdo do post --}}
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <p class="text-gray-700 dark:text-gray-200 mb-4">
                    <span class="font-medium">Autor:</span> {{ $post->author->name ?? 'Desconhecido' }} 
                    • 
                    <time datetime="{{ $post->created_at }}">{{ $post->created_at->format('d M Y') }}</time>
                </p>

                <div class="prose dark:prose-invert">
                    <p>{{ $post->description }}</p>
                </div>

                {{-- Ações --}}
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('posts.edit', $post->id) }}" 
                       class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Editar</a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Deseja excluir este post?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Excluir</button>
                    </form>

                    <a href="{{ route('posts.index') }}" 
                       class="px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded text-gray-700 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-600">
                       Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
