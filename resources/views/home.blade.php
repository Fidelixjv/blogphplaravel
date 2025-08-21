<x-app-layout>
    {{-- Cabeçalho da página (slot do Breeze) --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Início
        </h2>
    </x-slot>

    {{-- Conteúdo --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Hero / Chamada --}}
            <div class="mb-8 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                <div class="px-6 py-8 sm:px-10">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100">
                        Bem-vindo ao Mini-Blog
                    </h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-300">
                        Artigos recentes com um visual limpo ao estilo Medium, agora no layout do Breeze.
                    </p>
                    @auth
                        <div class="mt-5">
                            <a href="{{ route('posts.create') }}"
                               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-700 transition">
                                Novo post
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Flash message de sucesso, se houver --}}
            @if ($message = Session::get('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 dark:bg-green-900/30 dark:text-green-200 dark:border-green-700">
                    {{ $message }}
                </div>
            @endif

            {{-- Lista de posts --}}
            @if(($posts ?? null) && $posts->count())
                <div class="space-y-8">
                    @foreach ($posts as $post)
                        <article class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                            <a href="{{ route('posts.show', $post) }}" class="block">
                                <div class="grid grid-cols-12 gap-0 sm:gap-6">
                                    {{-- Imagem de capa --}}
                                    <div class="col-span-12 sm:col-span-5">
                                        <div class="aspect-[16/10] sm:aspect-[4/3] w-full overflow-hidden">
                                            <img
                                                src="{{ asset('images/' . $post->image) }}"
                                                alt="Capa do post"
                                                class="h-full w-full object-cover transition-transform duration-300 hover:scale-[1.02]"
                                            />
                                        </div>
                                    </div>

                                    {{-- Conteúdo --}}
                                    <div class="col-span-12 sm:col-span-7 p-6">
                                        <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 dark:text-gray-100 leading-tight">
                                            {{ $post->title }}
                                        </h2>

                                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            <span>por {{ $post->author->name ?? 'Autor(a) desconhecido(a)' }}</span>
                                            <span class="mx-2">•</span>
                                            <time datetime="{{ $post->created_at->toDateString() }}">
                                                {{ $post->created_at->format('d M Y') }}
                                            </time>
                                        </div>

                                        <p class="mt-3 text-gray-700 dark:text-gray-300 leading-relaxed line-clamp-3">
                                            {{ $post->description }}
                                        </p>

                                        <div class="mt-4 flex items-center gap-3">
                                            <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-3 py-1 text-xs text-gray-700 dark:text-gray-200">
                                                #blog
                                            </span>
                                            <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-3 py-1 text-xs text-gray-700 dark:text-gray-200">
                                                #laravel
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

                {{-- Paginação (Tailwind) --}}
                <div class="mt-8">
                    {{ $posts->onEachSide(1)->links() }}
                </div>
            @else
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-8 text-gray-600 dark:text-gray-300">
                    Nenhum post encontrado.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
