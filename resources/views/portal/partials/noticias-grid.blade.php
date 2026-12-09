<!-- Grilla de Noticias -->
<div id="grid-noticias" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
    @forelse ($publicaciones as $pub)
    @php
    $imagenes = $pub->bloques->where('tipo', 'imagen');
    $primerTexto = $pub->bloques->where('tipo', 'texto')->first();
    @endphp
    <article data-noticia-id="{{ $pub->id_publicacion }}" class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden flex flex-col justify-between hover:shadow-md transition group">
        <div>
            <a href="{{ route('portal.noticia', $pub->id_publicacion) }}" class="block relative h-52 bg-slate-100 overflow-hidden">
                @if($imagenes->isNotEmpty())
                <img src="{{ asset($imagenes->first()->ruta_img) }}" alt="{{ $pub->titulo }}"
                    class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                @if($imagenes->count() > 1)
                <span class="absolute bottom-2.5 right-2.5 bg-slate-900/75 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                    +{{ $imagenes->count() - 1 }} fotos
                </span>
                @endif
                @else
                <div class="h-full w-full bg-gradient-to-br from-sky-50 to-slate-100 flex flex-col items-center justify-center text-sky-800/60 p-4 text-center">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-14 w-auto opacity-40 mb-2">
                    <span class="text-xs font-semibold">Comunicado Institucional</span>
                </div>
                @endif
                <span class="absolute top-3 left-3 bg-sky-700 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg shadow-xs">
                    {{ $pub->categoria->nombre }}
                </span>
            </a>

            <div class="p-6 space-y-3">
                <div class="text-xs text-slate-400 font-medium">
                    📅 {{ $pub->fecha_publicacion->format('d/m/Y') }}
                </div>

                <h3 class="font-bold text-slate-900 text-lg leading-snug line-clamp-2 group-hover:text-sky-700 transition">
                    <a href="{{ route('portal.noticia', $pub->id_publicacion) }}">
                        {{ $pub->titulo }}
                    </a>
                </h3>

                <p class="text-slate-600 text-sm line-clamp-3 leading-relaxed">
                    {{ $primerTexto ? $primerTexto->contenido_texto : 'Hacé clic para ver el detalle completo de esta publicación.' }}
                </p>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('portal.noticia', $pub->id_publicacion) }}"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 hover:text-sky-900 transition">
                <span>Leer publicación completa</span>
                <span>→</span>
            </a>
        </div>
    </article>
    @empty
    <div id="estado-vacio-noticias" class="col-span-full bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200/80 space-y-2">
        <p class="text-base font-semibold text-slate-600">No se encontraron publicaciones con esos criterios.</p>
        @if(request('buscar') || request('categoria'))
        <button type="button" onclick="restablecerFiltrosNoticias()" class="inline-block text-xs font-bold text-sky-700 hover:underline cursor-pointer">
            Restablecer filtros y ver todas las noticias
        </button>
        @endif
    </div>
    @endforelse
</div>

<!-- Navegación de Páginas (Paginación) -->
@if($publicaciones->hasPages())
<div id="paginacion-noticias" class="pt-4">
    {{ $publicaciones->links() }}
</div>
@endif