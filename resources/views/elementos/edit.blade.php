<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 pt-3 pb-8 w-full max-w-9xl mx-auto">
        @php
            $statusElemento = $elemento->status;
            $idElementoEdit = $elemento->id_elemento;
        @endphp

        <!-- Page header -->
        <div class="sm:flex sm:justify-between sm:items-center mb-5">

            <!-- Left: Title -->
            <div class="mb-4 sm:mb-0">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl md:text-3xl text-gray-800 dark:text-gray-100 font-bold">
                        {{ $elemento->nombre_elemento }}
                    </h1>

                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                        {{ $elemento->status === 'Publicado' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : '' }}
                        {{ $elemento->status === 'En Firmas' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : '' }}
                        {{ $elemento->status === 'Rechazado' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' : '' }}
                        {{ $elemento->status === 'Obsoleto' ? 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300' : '' }}
                        {{ !in_array($elemento->status, ['Publicado', 'En Firmas', 'Rechazado', 'Obsoleto']) ? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' : '' }}">
                        {{ $statusElemento ?? 'Sin estado' }}
                    </span>
                </div>
            </div>

            <!-- Right: Actions -->
            <div class="flex flex-wrap items-center space-x-2">
                <a href="{{ route('elementos.index') }}" class="btn-secondary">
                        <svg class="w-4 h-4 fill-current opacity-50 shrink-0" viewBox="0 0 16 16">
                            <path
                                d="M8 0C3.6 0 0 3.6 0 8s3.6 8 8 8 8-3.6 8-8-3.6-8-8-8zm1 11.4L4.6 7 6 5.6l3 3 3-3L11.4 7 9 9.4V11.4z" />
                        </svg>

                        <span class="hidden xs:block ml-2">Volver</span>
                </a>
            </div>
        </div>

        <!-- Tipo de Elemento Actual -->
        <div
            class="bg-gradient-to-r from-indigo-500 to-purple-600 shadow-lg rounded-lg border border-indigo-200 dark:border-indigo-800 mb-6">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div
                            class="flex items-center justify-center h-12 w-12 rounded-full bg-white text-indigo-600 font-bold text-lg shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-white">Tipo de Elemento</h3>
                        <p class="text-indigo-100 text-sm">El tipo de elemento no se puede modificar</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-inner">
                    <label for="tipo_elemento_id"
                        class="block text-base font-semibold text-gray-700 dark:text-gray-300 mb-3">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Tipo de Elemento
                        </span>
                    </label>
                    <!-- Campo hidden para enviar el valor en el formulario -->
                    <input type="hidden" name="tipo_elemento_id" value="{{ $elemento->tipo_elemento_id }}">
                    <select id="tipo_elemento_id"
                        class="select2 block w-full border-2 border-indigo-300 dark:border-indigo-600 dark:bg-gray-700 dark:text-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg py-3 bg-gray-100 dark:bg-gray-900 cursor-not-allowed"
                        disabled data-placeholder="Seleccionar tipo de elemento">
                        <option value="">Seleccionar tipo</option>
                        @foreach($tiposElemento as $tipo)
                            <option value="{{ $tipo->id_tipo_elemento }}" {{ old('tipo_elemento_id', $elemento->tipo_elemento_id) == $tipo->id_tipo_elemento ? 'selected' : '' }}>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_elemento_id')
                        <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Documento Actual -->
        <div
            class="bg-gradient-to-r from-blue-500 to-cyan-600 shadow-lg rounded-lg border border-blue-200 dark:border-blue-800 mb-6">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div
                            class="flex items-center justify-center h-12 w-12 rounded-full bg-white text-blue-600 font-bold text-lg shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-white">Documento Actual</h3>
                        <p class="text-blue-100 text-sm">Vista previa del documento según su estado</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-inner">
                    @php
                        $archivoMostrar = $elemento->archivo_actual;
                        $archivoMostrarUrl = $elemento->archivo_actual_url;
                        $extension = $archivoMostrar ? strtolower(pathinfo($archivoMostrar, PATHINFO_EXTENSION)) : null;
                        $esDocumentoOficial = $archivoMostrar === $elemento->archivo_firmado;

                        // If rejected with annotated PDF, show it in the preview
                        $firmaRechazadaEdit = null;
                        $urlAnotadoEdit = null;
                        if ($elemento->status === 'Rechazado') {
                            $firmaRechazadaEdit = $elemento->firmas()->where('estatus', 'Rechazado')->where('is_active', true)->first();
                            if (
                                $firmaRechazadaEdit
                                && $firmaRechazadaEdit->anotaciones_pdf_path
                                && \Illuminate\Support\Facades\Storage::disk('public')->exists($firmaRechazadaEdit->anotaciones_pdf_path)
                            ) {
                                $urlAnotadoEdit = \Illuminate\Support\Facades\Storage::disk('public')->url($firmaRechazadaEdit->anotaciones_pdf_path);
                            }
                        }
                        $previewUrlEdit = $urlAnotadoEdit ?? $archivoMostrarUrl;
                    @endphp

                    @if($archivoMostrar && $archivoMostrarUrl)
                        <!-- Visor Compacto -->
                        @if($extension === 'pdf')
                            <div class="overflow-hidden rounded-lg">
                                <div
                                    class="flex items-center justify-between px-3 py-2 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Vista previa</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-gray-400">PDF</span>
                                    </div>
                                </div>
                                <iframe src="{{ $previewUrlEdit }}#toolbar=0&navpanes=0" class="w-full"
                                    style="height: 500px; border: 0;" type="application/pdf">
                                </iframe>

                            </div>
                        @elseif(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                            <div class="border-2 border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                <img src="{{ $archivoMostrarUrl }}" alt="Documento" class="w-full h-auto">
                            </div>
                        @elseif(in_array($extension, ['mp4', 'webm']))
                            {{-- preload="metadata" evita descargar el video completo al abrir la vista. --}}
                            <div class="overflow-hidden rounded-lg bg-black">
                                <video src="{{ $archivoMostrarUrl }}" controls preload="metadata"
                                    style="display:block;width:100%;max-height:500px">
                                    Tu navegador no puede reproducir este video.
                                    <a href="{{ $archivoMostrarUrl }}" class="underline">Descargarlo</a>
                                </video>
                            </div>
                        @elseif($extension === 'mp3')
                            <div class="p-4">
                                <audio src="{{ $archivoMostrarUrl }}" controls preload="metadata" style="width:100%">
                                    Tu navegador no puede reproducir este audio.
                                    <a href="{{ $archivoMostrarUrl }}" class="underline">Descargarlo</a>
                                </audio>
                            </div>
                        @else
                            <div
                                class="text-center p-6 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-300 dark:border-gray-700">
                                <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Vista previa no disponible para
                                    {{ strtoupper($extension) }}</p>
                                <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Descarga el archivo para verlo</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center p-6 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">No hay documento disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- FIRMAS -->
        <form action="{{ route('elementos.update', $elemento->id_elemento) }}" method="POST"
            enctype="multipart/form-data" class="px-4 py-5 sm:p-6" id="form-save">
            @csrf
            @method('PUT')
            <!-- Campo hidden para indicar si debe reiniciar firmas después de actualizar -->
            <input type="hidden" name="reiniciar_flujo_despues" id="reiniciar_flujo_despues" value="0">
            <div data-relacion="esfirma"
                class="bg-gradient-to-r from-indigo-500 to-purple-600 shadow-lg rounded-lg border border-indigo-200 dark:border-indigo-800 mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <div
                                class="flex items-center justify-center h-12 w-12 rounded-full bg-white text-indigo-600 font-bold text-lg shadow-md">
                                2
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-white">Firmas y Responsables</h3>
                            <p class="text-indigo-100 text-sm">Configura el flujo de firmas del documento</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-inner">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Participantes</label>
                                <select id="participantes" name="participantes[]" multiple disabled
                                    class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md opacity-70 cursor-not-allowed"
                                    data-static="true" data-placeholder="Selecciona participantes">
                                    @foreach ($empleados as $e)
                                        <option value="{{ $e->id_empleado }}" @selected(in_array($e->id_empleado, $participantesIds ?? []))>
                                            {{ $e->nombres }} {{ $e->apellido_paterno }} —
                                            {{ $e->puestoTrabajo->nombre ?? 'Sin puesto' }}
                                        </option>
                                    @endforeach
                                </select>

                                @foreach (($participantesIds ?? []) as $id)
                                    <input type="hidden" name="participantes[]" value="{{ $id }}">
                                @endforeach
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Responsables</label>
                                <select id="responsables" name="responsables[]" multiple disabled
                                    class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md opacity-70 cursor-not-allowed"
                                    data-static="true" data-placeholder="Selecciona responsables">
                                    @foreach ($empleados as $e)
                                        <option value="{{ $e->id_empleado }}" @selected(in_array($e->id_empleado, $responsablesIds ?? []))>
                                            {{ $e->nombres }} {{ $e->apellido_paterno }} —
                                            {{ $e->puestoTrabajo->nombre ?? 'Sin puesto' }}
                                        </option>
                                    @endforeach
                                </select>

                                @foreach (($responsablesIds ?? []) as $id)
                                    <input type="hidden" name="responsables[]" value="{{ $id }}">
                                @endforeach
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Revisó</label>
                                <select id="reviso" name="reviso[]" multiple disabled
                                    class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md opacity-70 cursor-not-allowed"
                                    data-static="true" data-placeholder="Selecciona quien revisa">
                                    @foreach ($empleados as $e)
                                        <option value="{{ $e->id_empleado }}" @selected(in_array($e->id_empleado, $revisoIds ?? []))>
                                            {{ $e->nombres }} {{ $e->apellido_paterno }} —
                                            {{ $e->puestoTrabajo->nombre ?? 'Sin puesto' }}
                                        </option>
                                    @endforeach
                                </select>

                                @foreach (($revisoIds ?? []) as $id)
                                    <input type="hidden" name="reviso[]" value="{{ $id }}">
                                @endforeach
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Autorizó</label>
                                <select id="autorizo" name="autorizo[]" multiple disabled
                                    class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md opacity-70 cursor-not-allowed"
                                    data-static="true" data-placeholder="Selecciona quien autoriza">
                                    @foreach ($empleados as $e)
                                        <option value="{{ $e->id_empleado }}" @selected(in_array($e->id_empleado, $autorizoIds ?? []))>
                                            {{ $e->nombres }} {{ $e->apellido_paterno }} —
                                            {{ $e->puestoTrabajo->nombre ?? 'Sin puesto' }}
                                        </option>
                                    @endforeach
                                </select>

                                @foreach (($autorizoIds ?? []) as $id)
                                    <input type="hidden" name="autorizo[]" value="{{ $id }}">
                                @endforeach
                            </div>
                        </div>

                        <input type="hidden" name="prioridades_firmas" id="prioridades_firmas"
                            value="{{ old('prioridades_firmas', $prioridadesFirmasJson ?? '') }}">
                    </div>
                </div>
            </div>

            <!-- Form Principal -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-sm border border-gray-200 dark:border-gray-700">
                <header class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-800 dark:text-gray-100">Detalles del Elemento</h2>
                </header>
                <div class="p-6">
                    <input type="hidden" name="tipo_elemento_id" value="{{ $elemento->tipo_elemento_id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Nombre del Elemento -->
                        <div data-campo>
                            <label for="nombre_elemento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                Elemento</label>
                            <input type="text" name="nombre_elemento" id="nombre_elemento"
                                value="{{ old('nombre_elemento', $elemento->nombre_elemento) }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('nombre_elemento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipo de Proceso -->
                        <div data-campo>
                            <label for="tipo_proceso_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de
                                Proceso</label>
                            <select name="tipo_proceso_id" id="tipo_proceso_id"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccionar proceso</option>
                                @foreach($tiposProceso as $proceso)
                                    <option value="{{ $proceso->id_tipo_proceso }}" {{ old('tipo_proceso_id', $elemento->tipo_proceso_id) == $proceso->id_tipo_proceso ? 'selected' : '' }}>
                                        {{ $proceso->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_proceso_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unidad de Negocio -->
                        <div data-campo>
                            <label for="unidad_negocio_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unidad de
                                Negocio</label>
                            <select name="unidad_negocio_id[]" multiple id="unidad_negocio_id"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @php
                                    $unidadNegocioOld = old('unidad_negocio_id');
                                    if ($unidadNegocioOld !== null) {
                                        $unidadNegocioIds = is_array($unidadNegocioOld) ? $unidadNegocioOld : [$unidadNegocioOld];
                                    } else {
                                        $unidadNegocioValue = $elemento->unidad_negocio_id ?? null;

                                        // Si es un string JSON, decodificarlo
                                        if (is_string($unidadNegocioValue) && !empty($unidadNegocioValue)) {
                                            $decoded = json_decode($unidadNegocioValue, true);
                                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                $unidadNegocioIds = $decoded;
                                            } else {
                                                $unidadNegocioIds = $unidadNegocioValue ? [(string) $unidadNegocioValue] : [];
                                            }
                                        } elseif (is_array($unidadNegocioValue)) {
                                            $unidadNegocioIds = $unidadNegocioValue;
                                        } else {
                                            $unidadNegocioIds = $unidadNegocioValue ? [(string) $unidadNegocioValue] : [];
                                        }
                                    }
                                    $unidadNegocioIds = array_map('strval', $unidadNegocioIds);
                                @endphp
                                @foreach($unidadesNegocio as $unidad)
                                    <option value="{{ $unidad->id_unidad_negocio }}" @if(in_array((string) $unidad->id_unidad_negocio, $unidadNegocioIds)) selected @endif>
                                        {{ $unidad->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unidad_negocio_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ubicación en Eje X -->
                        <div data-campo>
                            <label for="ubicacion_eje_x"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ubicación en Eje
                                X</label>
                            <input type="number" name="ubicacion_eje_x" id="ubicacion_eje_x"
                                value="{{ old('ubicacion_eje_x', $elemento->ubicacion_eje_x) }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('ubicacion_eje_x')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Control -->
                        <div data-campo>
                            <label for="control"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Control</label>
                            <select name="control" id="control"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="interno" {{ old('control', $elemento->control) == 'interno' ? 'selected' : '' }}>Interno</option>
                                <option value="externo" {{ old('control', $elemento->control) == 'externo' ? 'selected' : '' }}>Externo</option>
                            </select>
                            @error('control')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Folio -->
                        <div data-campo>
                            <label for="folio_elemento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Folio del
                                Elemento</label>
                            <input type="text" name="folio_elemento" id="folio_elemento"
                                value="{{ old('folio_elemento', $elemento->folio_elemento) }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('folio_elemento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Versión -->
                        <div data-campo>
                            <label for="version_elemento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Versión</label>
                            <input type="number" name="version_elemento" id="version_elemento"
                                value="{{ old('version_elemento', $elemento->version_elemento) }}" step="0.1" min="0.1"
                                max="99.9"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('version_elemento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha del Elemento -->
                        <div data-campo>
                            <label for="fecha_elemento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha del
                                Elemento</label>
                            <input type="date" name="fecha_elemento" id="fecha_elemento"
                                value="{{ old('fecha_elemento', $elemento->fecha_elemento ? $elemento->fecha_elemento->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('fecha_elemento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Periodo de Revisión -->
                        <div data-campo>
                            <label for="periodo_revision"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periodo de
                                Revisión</label>
                            <input type="date" name="periodo_revision" id="periodo_revision"
                                value="{{ old('periodo_revision', $elemento->periodo_revision ? $elemento->periodo_revision->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('periodo_revision')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <!-- Semáforo de Estado -->
                            <div id="semaforo-container" class="mt-2 {{ $elemento->periodo_revision ? '' : 'hidden' }}">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Estado:</span>
                                    <span id="estado-semaforo"
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    </span>
                                    <span id="info-semaforo" class="text-xs ml-2"></span>
                                </div>
                            </div>

                        </div>

                        <!-- Puesto Responsable -->
                        <div data-campo>
                            <label for="puesto_responsable_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puesto
                                Responsable</label>
                            <select name="puesto_responsable_id" id="puesto_responsable_id"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccionar puesto</option>
                                @foreach($puestosTrabajo as $puesto)
                                    <option value="{{ $puesto->id_puesto_trabajo }}" {{ old('puesto_responsable_id', $elemento->puesto_responsable_id) == $puesto->id_puesto_trabajo ? 'selected' : '' }}>
                                        {{ $puesto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('puesto_responsable_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Puesto Ejecutor -->
                        <div data-campo>
                            <label for="puesto_ejecutor_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puesto
                                Ejecutor</label>
                            <select name="puesto_ejecutor_id" id="puesto_ejecutor_id"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccionar puesto</option>
                                @foreach($puestosTrabajo as $puesto)
                                    <option value="{{ $puesto->id_puesto_trabajo }}" {{ old('puesto_ejecutor_id', $elemento->puesto_ejecutor_id) == $puesto->id_puesto_trabajo ? 'selected' : '' }}>
                                        {{ $puesto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('puesto_ejecutor_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Puesto Resguardo -->
                        <div data-campo>
                            <label for="puesto_resguardo_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puesto de
                                Resguardo</label>
                            <select name="puesto_resguardo_id" id="puesto_resguardo_id"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccionar puesto</option>
                                @foreach($puestosTrabajo as $puesto)
                                    <option value="{{ $puesto->id_puesto_trabajo }}" {{ old('puesto_resguardo_id', $elemento->puesto_resguardo_id) == $puesto->id_puesto_trabajo ? 'selected' : '' }}>
                                        {{ $puesto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('puesto_resguardo_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Medio de Soporte -->
                        <div data-campo>
                            <label for="medio_soporte"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Medio de
                                Soporte</label>
                            <select name="medio_soporte" id="medio_soporte"
                                class="select2 mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="digital" {{ old('medio_soporte', $elemento->medio_soporte) == 'digital' ? 'selected' : '' }}>Digital</option>
                                <option value="fisico" {{ old('medio_soporte', $elemento->medio_soporte) == 'fisico' ? 'selected' : '' }}>Físico</option>
                            </select>
                            @error('medio_soporte')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ubicación de Resguardo -->
                        <div data-campo>
                            <label for="ubicacion_resguardo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ubicación de
                                Resguardo</label>
                            <input type="text" name="ubicacion_resguardo" id="ubicacion_resguardo"
                                value="{{ old('ubicacion_resguardo', $elemento->ubicacion_resguardo) }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('ubicacion_resguardo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Periodo de Resguardo -->
                        <div data-campo>
                            <label for="periodo_resguardo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periodo de
                                Resguardo</label>
                            <input type="date" name="periodo_resguardo" id="periodo_resguardo"
                                value="{{ old('periodo_resguardo', $elemento->periodo_resguardo ? $elemento->periodo_resguardo->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('periodo_resguardo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Es Formato -->
                        <div data-campo>
                            <label for="es_formato"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">¿Es Formato?</label>
                            <select name="es_formato" id="es_formato"
                                class="form-select mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="no" {{ old('es_formato', $elemento->es_formato) == 'no' ? 'selected' : '' }}>No</option>
                                <option value="si" {{ old('es_formato', $elemento->es_formato) == 'si' ? 'selected' : '' }}>Sí</option>
                            </select>
                            @error('es_formato')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Archivo Formato -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div id="archivo_formato_div" class="hidden">
                                <label for="archivo_formato"
                                    class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                    Archivos del Formato
                                </label>

                                @php $archivosFormato = $elemento->archivos_formato_detalle; @endphp

                                @if($archivosFormato->isNotEmpty())
                                    @php
                                        $estiloPorTipo = [
                                            'pdf'  => ['PDF', 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300'],
                                            'doc'  => ['DOC', 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300'],
                                            'docx' => ['DOC', 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300'],
                                            'xls'  => ['XLS', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'],
                                            'xlsx' => ['XLS', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'],
                                        ];
                                    @endphp

                                    {{-- Tarjeta compacta: cabecera fija y filas de 32px separadas por hairline. --}}
                                    <div class="mb-3 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center justify-between gap-2 border-b border-gray-200 bg-gray-50 px-3 py-1.5 dark:border-gray-700 dark:bg-gray-900/40">
                                            <span class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                Guardados
                                            </span>
                                            <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-gray-200 px-1.5 text-[11px] font-semibold tabular-nums text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                                {{ $archivosFormato->count() }}
                                            </span>
                                        </div>

                                        <ul class="max-h-40 divide-y divide-gray-100 overflow-y-auto dark:divide-gray-700/60">
                                            @foreach($archivosFormato as $archivo)
                                                @php
                                                    [$etiqueta, $colorBadge] = $estiloPorTipo[$archivo['extension']]
                                                        ?? [strtoupper(substr($archivo['extension'], 0, 4)) ?: 'ARC',
                                                            'bg-gray-100 text-gray-600 dark:bg-gray-600/30 dark:text-gray-300'];
                                                @endphp

                                                <li class="flex items-center gap-2.5 px-3 py-1.5 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                                    <span class="inline-flex h-5 w-9 shrink-0 items-center justify-center rounded text-[9px] font-bold tracking-wider {{ $colorBadge }}">
                                                        {{ $etiqueta }}
                                                    </span>

                                                    @if($archivo['existe'])
                                                        <a href="{{ $archivo['url'] }}" target="_blank" rel="noopener noreferrer"
                                                            class="min-w-0 flex-1 truncate text-[13px] font-medium text-gray-800 hover:text-indigo-600 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:text-gray-100 dark:hover:text-indigo-400"
                                                            title="{{ $archivo['nombre'] }}">
                                                            {{ $archivo['nombre'] }}
                                                        </a>
                                                        <span class="shrink-0 text-[11px] tabular-nums text-gray-400 dark:text-gray-500">
                                                            {{ $archivo['tamano'] }}
                                                        </span>
                                                    @else
                                                        <span class="min-w-0 flex-1 truncate text-[13px] font-medium text-gray-500 line-through dark:text-gray-400"
                                                            title="{{ $archivo['nombre'] }}">
                                                            {{ $archivo['nombre'] }}
                                                        </span>
                                                        <span class="shrink-0 text-[11px] font-medium text-amber-600 dark:text-amber-400">
                                                            No encontrado
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 flex flex-col items-center justify-center text-center hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-indigo-500 mb-2"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-4-4m0 0a4 4 0 018 0m0 0a4 4 0 018 0m0 0a4 4 0 01-4 4m-4 4h.01M12 12v4m0 0l-2 2m2-2l2 2" />
                                    </svg>
                                    <input type="file" name="archivo_formato[]" id="archivo_formato" multiple
                                        accept=".pdf,.doc,.docx,.xls,.xlsx"
                                        class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer">
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        PDF, DOCX, XLSX. Los archivos nuevos se suman a los guardados.
                                    </p>
                                </div>

                                {{-- Tarjeta compacta: cabecera fija y filas de 32px separadas por hairline. --}}
                                <div id="archivo_formato_panel"
                                    class="mt-3 hidden overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-between gap-2 border-b border-gray-200 bg-gray-50 px-3 py-1.5 dark:border-gray-700 dark:bg-gray-900/40">
                                        <span class="text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                            Por agregar
                                        </span>
                                        <span id="archivo_formato_resumen" aria-live="polite"
                                            class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-gray-200 px-1.5 text-[11px] font-semibold tabular-nums text-gray-700 dark:bg-gray-700 dark:text-gray-200"></span>
                                    </div>

                                    <ul id="archivo_formato_lista"
                                        class="max-h-40 divide-y divide-gray-100 overflow-y-auto dark:divide-gray-700/60"></ul>
                                </div>

                                @error('archivo_formato')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('archivo_formato.*')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="archivo_elemento_div" data-campo=>
                                <label for="archivo_es_formato"
                                    class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                    Archivo del Elemento
                                </label>

                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 flex flex-col items-center justify-center text-center hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-indigo-500 mb-2"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-4-4m0 0a4 4 0 018 0m0 0a4 4 0 018 0m0 0a4 4 0 01-4 4m-4 4h.01M12 12v4m0 0l-2 2m2-2l2 2" />
                                    </svg>
                                    @php
                                        $aceptaMultimedia = (bool) $elemento->tipoElemento?->permiteMultimedia();
                                        $acceptArchivo = '.pdf,.doc,.docx' . ($aceptaMultimedia
                                            ? ',' . collect(config('uploads.video.extensiones', []))->map(fn($ext) => '.' . $ext)->implode(',')
                                            : '');
                                    @endphp
                                    <input type="file" name="archivo_es_formato" id="archivo_es_formato"
                                        accept="{{ $acceptArchivo }}"
                                        class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer">
                                    <p id="mensaje2" class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $aceptaMultimedia ? 'DOCX, PDF, o video/audio' : 'DOCX' }}</p>
                                </div>

                                {{-- Multimedia: el archivo se sube por partes antes de enviar el formulario. --}}
                                <input type="hidden" name="archivo_es_formato_token" id="archivo_es_formato_token" value="">

                                {{-- Estilos inline: public/build esta precompilado y no incluye estas clases. --}}
                                <div id="multimedia_panel" class="mt-3 hidden">
                                    <div style="height:8px;width:100%;background:#e5e7eb;border-radius:9999px;overflow:hidden">
                                        <div id="multimedia_barra"
                                            style="height:100%;width:0;background:#6366f1;border-radius:9999px;transition:width .25s ease"></div>
                                    </div>
                                    <p id="multimedia_texto" aria-live="polite"
                                        class="mt-1 text-xs text-gray-600 dark:text-gray-400"></p>
                                </div>

                                @error('archivo_es_formato')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('archivo_es_formato_token')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sección de Relaciones -->
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Relaciones del Elemento
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Elemento Padre (Único) -->
                            <div class="col-span-full" data-relacion="elemento_padre_id">
                                <label for="elemento_padre_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Elemento al que
                                    pertenece</label>

                                <!-- Filtro por tipo de elemento -->
                                <div class="mb-3">
                                    <label for="filtro_tipo_elemento"
                                        class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Filtrar
                                        por tipo de elemento</label>
                                    <select id="filtro_tipo_elemento"
                                        class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        data-placeholder="Todos los tipos">
                                        <option value="">Todos los tipos</option>
                                        @foreach($tiposElemento as $tipo)
                                            <option value="{{ $tipo->id_tipo_elemento }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="text" name="" id="IdElemento" class="hidden" value="{{ $elementoID }}">

                                <select name="elemento_padre_id" id="elemento_padre_id"
                                    data-placeholder="Buscar elemento padre"
                                    class="select-elemento mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Seleccionar elemento padre</option>
                                    @foreach($elementosPublicados as $publicado)
                                        <option value="{{ $publicado->id_elemento }}"
                                            data-tipo="{{ $publicado->tipo_elemento_id }}" {{ old('elemento_padre_id', $elementoPadreId) == $publicado->id_elemento ? 'selected' : '' }}>
                                            {{ $publicado->nombre_elemento }} - {{ $publicado->folio_elemento }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- Contador de elementos disponibles -->
                                <div id="contador-elementos" class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    {{ count($elementosPublicados) }} elementos disponibles
                                </div>

                                @error('elemento_padre_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-full" data-relacion="elemento_relacionado_id">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Elementos
                                    Relacionados</label>

                                <div class="mb-3">
                                    <label for="filtro_tipo_relacionado"
                                        class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Filtrar
                                        por tipo</label>

                                    <select id="filtro_tipo_relacionado"
                                        class="select2 w-full border-gray-300 rounded-md shadow-sm"
                                        data-placeholder="Todos los tipos">
                                        <option value="">Todos los tipos</option>
                                        @foreach($tiposElemento as $tipo)
                                            <option value="{{ $tipo->id_tipo_elemento }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="text" id="IdElemento" class="hidden" value="{{ $elementoID }}">

                                <select multiple name="elemento_relacionado_id[]" id="elemento_relacionado_id"
                                    data-placeholder="Buscar elementos relacionados"
                                    class="select-elemento w-full block border-gray-300 rounded-md shadow-sm">
                                    @foreach($elementosPublicados as $publicado)
                                        <option value="{{ $publicado->id_elemento }}"
                                            data-tipo="{{ $publicado->tipo_elemento_id }}" {{ in_array($publicado->id_elemento, (array) old('elemento_relacionado_id', $elementosRelacionados ?? [])) ? 'selected' : '' }}>
                                            {{ $publicado->nombre_elemento }} - {{ $publicado->folio_elemento }}
                                        </option>
                                    @endforeach
                                </select>

                                <div id="contador-elementos-relacionados" class="mt-2 text-sm text-gray-500">
                                    {{ count($elementos) }} elementos disponibles
                                </div>
                            </div>

                            <!-- Puestos de Trabajo Relacionados (Múltiples) -->
                            <div class="col-span-full" data-relacion="puestos_relacionados">
                                <label for="puestos_relacionados[]"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puestos de
                                    Trabajo Relacionados</label>

                                <!-- Filtros de búsqueda -->
                                <div
                                    class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                        <!-- Filtro por División -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filtrar
                                                por División</label>
                                            <select id="filtro_division"
                                                class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                                data-placeholder="Todas las divisiones">
                                                <option value="">Todas las divisiones</option>
                                                @foreach($divisions ?? [] as $division)
                                                    <option value="{{ $division->id_division }}">{{ $division->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Filtro por Unidad de Negocio -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filtrar
                                                por Unidad</label>
                                            <select id="filtro_unidad"
                                                class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                                data-placeholder="Todas las unidades">
                                                <option value="">Todas las unidades</option>
                                            </select>
                                        </div>

                                        <!-- Filtro por Área -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filtrar
                                                por Área</label>
                                            <select id="filtro_area"
                                                class="select2 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                data-placeholder="Todas las áreas">
                                                <option value="">Todas las áreas</option>
                                            </select>
                                        </div>

                                        <!-- Búsqueda por texto -->
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Buscar
                                                por nombre</label>
                                            <input type="text" id="busqueda_texto" placeholder="Buscar puestos..."
                                                class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                    </div>

                                    <!-- Controles de selección -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <button type="button" id="select_all"
                                                class="btn-primary">
                                                Seleccionar Todos
                                            </button>
                                            <button type="button" id="deselect_all"
                                                class="btn-secondary">
                                                Deseleccionar Todos
                                            </button>
                                            <span id="contador_seleccionados"
                                                class="text-sm text-gray-600 dark:text-gray-400">
                                                0 puestos seleccionados
                                            </span>
                                        </div>
                                        <button type="button" id="limpiar_filtros"
                                            class="px-3 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded-md">
                                            Limpiar Filtros
                                        </button>
                                    </div>
                                </div>

                                <!-- Lista de puestos de trabajo -->
                                <div
                                    class="max-h-96 overflow-y-auto border border-gray-300 dark:border-gray-600 rounded-lg">
                                    <div id="lista_puestos" class="p-4 space-y-2">
                                        @foreach($puestosTrabajo as $puesto)
                                            <label
                                                class="flex items-center p-2 hover:bg-gray-50 dark:hover:bg-gray-600 rounded cursor-pointer">
                                                <input type="checkbox" name="puestos_relacionados[]"
                                                    value="{{ $puesto->id_puesto_trabajo }}"
                                                    class="puesto-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                    data-division="{{ $puesto->division->id_division ?? '' }}"
                                                    data-unidad="{{ $puesto->unidadNegocio->id_unidad_negocio ?? '' }}"
                                                    data-areas='@json($puesto->areas->pluck("id_area"))'
                                                    data-nombre="{{ strtolower($puesto->nombre) }}" {{ in_array($puesto->id_puesto_trabajo, (array) old('puestos_relacionados', (array) $puestosRelacionados)) ? 'checked' : '' }}>
                                                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">
                                                    <span class="font-medium">{{ $puesto->nombre }}</span>
                                                    <div class="flex flex-wrap gap-1 text-xs">
                                                        <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800">
                                                            {{ $puesto->division->nombre ?? 'Sin división' }}
                                                        </span>
                                                        <span
                                                            class="px-2 py-0.5 rounded text-xs bg-orange-100 text-orange-800">
                                                            {{ $puesto->unidadNegocio->nombre ?? 'Sin unidad' }}
                                                        </span>
                                                        @foreach ($puesto->areas as $area)
                                                            <span class="px-2 py-0.5 rounded bg-purple-100 text-purple-800">
                                                                {{ $area->nombre }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                @error('puestos_relacionados')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Campos adicionales para puestos relacionados -->
                    <div
                        class="mt-4 p-4 bg-purple-50 dark:bg-purple-900/30 rounded-lg border border-purple-200 dark:border-purple-600">
                        <h4 class="text-sm font-medium text-purple-800 dark:text-purple-200 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Información Adicional de Relación
                        </h4>

                        <!-- Contenedor de campos de nombre -->
                        <div id="campos_nombre_container" class="flex flex-col gap-2">
                            @if(!empty($nombresRelacion) && count($nombresRelacion) > 0)

                                @foreach ($nombresRelacion as $i => $nombre)
                                        <input type="hidden" name="relacion_id[{{ $i }}]" value="{{ $relacionIds[$i] ?? '' }}">

                                        <div class="flex items-center gap-2 campo-relacion fila-relacion">
                                            <input name="nombres_relacion[{{ $i }}]" type="text" placeholder="Buscar comité"
                                                value="{{ $nombre }}" class="input-relacion border border-gray-300 rounded-md px-2 py-2 text-sm
                                       focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                                            <select class="form-select select2 campo-relacion" name="puesto_id[{{ $i }}][]" multiple
                                                data-placeholder="Seleccionar puestos" required>
                                                <option></option>

                                                @foreach ($grupos as $division => $unidades)
                                                    <optgroup label="{{ $division }}">
                                                        @foreach ($unidades as $unidad => $puestos)
                                                            <optgroup label="&nbsp;&nbsp;{{ $unidad }}">
                                                                @foreach ($puestos as $puesto)
                                                                    <option value="{{ $puesto['id'] }}" @selected(in_array($puesto['id'], $puestosIds[$i] ?? []))>
                                                                        {{ $puesto['nombre'] }}
                                                                    </option>
                                                                @endforeach
                                                            </optgroup>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>

                                            <button type="button"
                                                class="btn-agregar-nombre btn-primary">
                                                +
                                            </button>
                                        </div>
                                @endforeach

                            @elseif(empty($nombresRelacion) || count($nombresRelacion) === 0)

                                        <div class="flex items-center gap-2 campo-relacion fila-relacion">
                                            <input name="nombres_relacion[0]" type="text" placeholder="Busca comité" class="input-relacion border border-gray-300 rounded-md px-2 py-2 text-sm
                                   focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                                            <select class="form-select select2 campo-relacion" name="puesto_id[0][]" multiple
                                                data-placeholder="Seleccionar puestos" required>
                                                <option></option>

                                                @foreach ($grupos as $division => $unidades)
                                                    <optgroup label="{{ $division }}">
                                                        @foreach ($unidades as $unidad => $puestos)
                                                            <optgroup label="&nbsp;&nbsp;{{ $unidad }}">
                                                                @foreach ($puestos as $puesto)
                                                                    <option value="{{ $puesto['id'] }}">
                                                                        {{ $puesto['nombre'] }}
                                                                    </option>
                                                                @endforeach
                                                            </optgroup>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>

                                            <button type="button"
                                                class="btn-agregar-nombre btn-primary">
                                                +
                                            </button>
                                        </div>

                            @endif
                        </div>

                        <!-- Sección de Configuraciones Adicionales -->
                        <div class="mt-8" id="configuraciones_adicionales">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Configuraciones
                                Adicionales</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                                <!-- Correo Implementación -->
                                <div data-relacion="correo_implementacion">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="correo_implementacion" value="1" {{ old('correo_implementacion', $correoImplementacion) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Correo de
                                            IMPLEMENTACIÓN</span>
                                    </label>
                                    @error('correo_implementacion')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Correo Agradecimiento -->
                                <div data-relacion="correo_agradecimiento">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="correo_agradecimiento" value="1" {{ old('correo_agradecimiento', $correoAgradecimiento) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Correo de
                                            AGRADECIMIENTO</span>
                                    </label>
                                    @error('correo_agradecimiento')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end space-x-2 mt-5">
                        <a href="{{ route('elementos.index') }}" class="btn-secondary">
                            Cancelar
                        </a>

                        <button type="button" onclick="mostrarModalActualizacion()"
                            class="btn-primary">
                            Actualizar Elemento
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal de Actualización -->
        <style>
            .swal2-container {
                z-index: 999999 !important;
            }

            .swal2-popup {
                z-index: 1000000 !important;
            }

            .swal2-backdrop-show {
                backdrop-filter: blur(2px);
            }
        </style>

        <script>
            const elementoStatus = '{{ $statusElemento }}';

            function mostrarModalActualizacion() {
                const selectAbierto = document.activeElement;
                if (selectAbierto && typeof selectAbierto.blur === 'function') {
                    selectAbierto.blur();
                }

                // Si el status es Rechazado, mostrar ambas opciones
                if (elementoStatus === 'Rechazado') {
                    Swal.fire({
                        title: '¿Qué deseas hacer?',
                        text: 'Selecciona una opción para continuar',
                        icon: 'question',
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-save"></i> Guardar',
                        denyButtonText: '<i class="fas fa-sync-alt"></i> Guardar y reiniciar firmas',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#021D49',
                        denyButtonColor: '#f97316',
                        cancelButtonColor: '#ef4444',
                        reverseButtons: false,
                        allowOutsideClick: false,
                        allowEscapeKey: true,
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'font-bold',
                            denyButton: 'font-bold',
                            cancelButton: 'font-medium',
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Solo guardar
                            actualizarElemento(false);
                        } else if (result.isDenied) {
                            // Guardar y reiniciar firmas - mostrar confirmación adicional
                            confirmarGuardarYReiniciar();
                        }
                    });
                } else {
                    // Si no es Rechazado, solo confirmar actualizar
                    Swal.fire({
                        title: '¿Actualizar elemento?',
                        text: 'Se guardarán los cambios realizados',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-save"></i> Guardar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#021D49',
                        cancelButtonColor: '#ef4444',
                        reverseButtons: true,
                        allowOutsideClick: false,
                        allowEscapeKey: true,
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'font-bold',
                            cancelButton: 'font-medium',
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            actualizarElemento(false);
                        }
                    });
                }
            }

            function confirmarGuardarYReiniciar() {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: 'Se guardará el elemento y se reiniciará el flujo de firmas. Se enviarán correos a todos los participantes.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar y reiniciar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#f97316',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'font-bold',
                        cancelButton: 'font-medium',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceder a guardar y reiniciar
                        actualizarElemento(true);
                    }
                    // Si cancela, simplemente no hace nada y el modal se cierra
                });
            }

            function actualizarElemento(reiniciarFirmas) {
                // form.submit() salta el evento 'submit', asi que el guard del
                // uploader tiene que consultarse aqui.
                if (window.SGCRMultimedia && window.SGCRMultimedia.bloqueaEnvio()) {
                    return;
                }

                // Establecer si debe reiniciar firmas después de actualizar
                document.getElementById('reiniciar_flujo_despues').value = reiniciarFirmas ? '1' : '0';

                const textoAccion = reiniciarFirmas
                    ? 'Guardando cambios y reiniciando flujo de firmas...'
                    : 'Guardando cambios...';

                Swal.fire({
                    title: 'Procesando...',
                    text: textoAccion,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Enviar el formulario
                document.getElementById('form-save').submit();
            }
        </script>
    </div>

    <style>
        .required-outline {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px rgba(239, 68, 68, .5) !important;
        }

        .select2-container--default .select2-selection.required-outline {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px rgba(239, 68, 68, .5) !important;
        }

        .archivo-seleccionado {
            background-color: #00c444ff !important;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .select2-container {
            z-index: 99999 !important;
        }

        .select2-dropdown {
            z-index: 99999 !important;
        }

        .prioridad-item {
            cursor: move;
            transition: all 0.3s ease;
        }

        .prioridad-item:hover {
            transform: translateX(4px);
        }

        .prioridad-item.dragging {
            opacity: 0.5;
        }

        /* Animación para alerta de rechazo */
        @keyframes pulse-once {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.95;
                transform: scale(1.01);
            }
        }

        .animate-pulse-once {
            animation: pulse-once 1s ease-in-out 1;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.7/dist/autoComplete.min.js"
        defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Errores -->
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error al guardar el elemento',
                    html: `
                    <div style="text-align:left">
                        <ul style="padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li style="margin-bottom:6px;">• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                `,
                    confirmButtonText: 'Revisar',
                    confirmButtonColor: '#021D49',
                    background: '#ffffff',
                });
            });
        </script>
    @endif

    <!-- Inicializar Select2 -->
    <script>
        function ensureSelect2(selectEl) {
            const $select = $(selectEl);

            if ($select.hasClass("select2-hidden-accessible")) return;

            const placeholder = $select.data("placeholder") || "Seleccionar opción";
            const parent = getDropdownParent(selectEl);

            $select.select2({
                placeholder: placeholder,
                allowClear: true,
                width: "100%",
                dropdownParent: parent,
                closeOnSelect: !$select.prop('multiple')
            });
        }

        function getDropdownParent(selectEl) {
            const fila = selectEl.closest(".fila-relacion, .modal");
            return fila ? $(fila) : $(document.body);
        }

        document.addEventListener("focusin", function (e) {
            const select = e.target.closest("select.select2, select.select2-multiple");

            if (!select) return;

            ensureSelect2(select);
        });

        $(document).ready(function () {
            $("select.select2, select.select2-multiple").each(function () {
                ensureSelect2(this);
            });
            $("select.select-elemento").each((_, el) => window.initSelectElemento(el));
        });
    </script>

    <!-- Autocomplete Comites -->
    <script>
        function initAutocompleteRelaciones() {
            document.addEventListener("focusin", function (e) {
                if (!e.target.matches(".input-relacion")) return;

                const input = e.target;
                if (input.dataset.init) return;
                input.dataset.init = "1";

                new autoComplete({
                    selector: () => input,
                    placeHolder: "Buscar comité",
                    debounce: 250,
                    data: {
                        src: async () => {
                            if (!input.value.trim()) return [];
                            const res = await fetch(`/elementos/buscar?q=${encodeURIComponent(input.value)}`);
                            if (!res.ok) return [];
                            return await res.json();
                        },
                        keys: ["nombre"],
                    },
                    resultItem: {
                        highlight: false,
                        element: (item, data) => {
                            item.className =
                                "flex justify-between items-center px-3 py-2 " +
                                "text-sm text-gray-200 hover:bg-purple-600 cursor-pointer";

                            item.innerHTML = `
                            <span>${data.match}</span>
                            <small class="text-gray-400 ml-2">(${data.value.puestos.length} puestos)</small>
                            `;
                        },
                    },
                    events: {
                        input: {
                            selection: (event) => {
                                const sel = event.detail.selection.value;
                                input.value = sel.nombre;

                                const select = input.closest(".fila-relacion").querySelector("select.select2");

                                ensureSelect2(select);

                                const values = [...new Set(sel.puestos.map(p => p.id.toString()))];

                                $(select)
                                    .val(values)
                                    .trigger("change");
                            },
                        },
                    },
                });
            });
        }

        document.addEventListener("DOMContentLoaded", initAutocompleteRelaciones);
    </script>

    <!-- Agregar filas nuevas al autocomplete -->
    <script>
        function initFilasRelacion() {
            const container = document.getElementById("campos_nombre_container");
            if (!container) return;

            document.addEventListener("click", (e) => {
                const btn = e.target.closest(".btn-agregar-nombre");
                if (!btn) return;

                const index = container.querySelectorAll(".campo-relacion.fila-relacion").length;

                const selectHTML =
                    container.querySelector("select.select2")?.innerHTML
                        .replace(/selected="selected"/g, "")
                        .replace(/selected/g, "") || "";

                const html = `
                    <div class="flex items-center gap-3 campo-relacion fila-relacion">
                    <input name="nombres_relacion[${index}]" type="text"
                        placeholder="Buscar comité"
                        class="input-relacion border border-gray-300 rounded-md px-2 py-2 text-sm">

                    <select class="form-select select2 campo-relacion w-[350px]"
                        name="puesto_id[${index}][]"
                        multiple required
                        data-placeholder="Seleccionar opciones">
                        <option></option>
                        ${selectHTML}
                    </select>

                    <button type="button"
                        class="btn-eliminar-nombre px-3 py-2 bg-red-600 text-white rounded-md text-sm">X</button>
                    </div>
                `;

                container.insertAdjacentHTML("beforeend", html);

                initSelect2(container);
            });

            document.addEventListener("click", (e) => {
                const del = e.target.closest(".btn-eliminar-nombre");
                if (!del) return;

                const row = del.closest(".campo-relacion");
                if (!row) return;

                const select = row.querySelector("select.select2");
                if (select && $(select).data("select2")) $(select).select2("destroy");

                row.remove();
            });
        }

        document.addEventListener("DOMContentLoaded", initFilasRelacion);
    </script>

    <!-- Filtro de Elemento Padre -->
    <script>
        function initFiltroElementoPadre() {
            const filtro = document.getElementById("filtro_tipo_elemento");
            const select = document.getElementById("elemento_padre_id");
            const contador = document.getElementById("contador-elementos");
            const idElemento = document.getElementById("IdElemento")?.value ?? null;

            if (!filtro || !select) return;

            // Guardamos solo las opciones del padre
            const opcionesOriginales = select.innerHTML;

            async function aplicarFiltro() {
                const tipo = filtro.value;
                const seleccionadoOriginal = select.dataset.selected ?? select.value;

                // CASO 1: Si no hay tipo seleccionado (Reset)
                if (!tipo) {
                    select.innerHTML = opcionesOriginales;

                    if (seleccionadoOriginal) {
                        const opt = select.querySelector(`option[value="${seleccionadoOriginal}"]`);
                        if (opt) opt.selected = true;
                    }

                    actualizarContador();
                    return;
                }

                // CASO 2: Filtrar vía AJAX
                select.innerHTML = `<option value="">Cargando...</option>`;

                try {
                    const res = await fetch(`/elementos/tipos/${tipo}?exclude=${idElemento}`);
                    const data = await res.json();

                    let html = `<option value="">Seleccionar elemento padre</option>`;

                    data.forEach(el => {
                        html += `
                        <option value="${el.id_elemento}" data-tipo="${el.tipo_elemento_id}">
                            ${el.nombre_elemento} - ${el.folio_elemento}
                        </option>
                    `;
                    });

                    select.innerHTML = html;

                    // Restaurar selección si coincide
                    if (seleccionadoOriginal) {
                        const opt = select.querySelector(`option[value="${seleccionadoOriginal}"]`);
                        if (opt) opt.selected = true;
                    }

                    actualizarContador();

                } catch (e) {
                    console.error("Error:", e);
                    select.innerHTML = `<option value="">Error al cargar elementos</option>`;
                }
            }

            function actualizarContador() {
                const etiqueta = filtro.options[filtro.selectedIndex]?.text || "";
                // Solo contamos las opciones válidas (las que tienen data-tipo)
                const total = select.querySelectorAll("option[data-tipo]").length;
                $(select).trigger("change.select2");

                if (contador) {
                    contador.textContent = filtro.value ?
                        `${total} elementos de tipo "${etiqueta}" disponibles` :
                        `${total} elementos disponibles`;
                }
            }

            // Guardamos el valor inicial para restaurarlo tras filtrar
            setTimeout(() => {
                select.dataset.selected = select.value;
            }, 50);

            filtro.addEventListener("change", aplicarFiltro);

            // Auto-detectar si ya viene con un valor para ajustar el filtro visualmente
            setTimeout(() => {
                if (select.value) {
                    const opt = select.querySelector(`option[value="${select.value}"]`);
                    if (opt?.dataset.tipo) {
                        filtro.value = opt.dataset.tipo;
                        // Disparamos el evento manualmente para que filtre visualmente
                        filtro.dispatchEvent(new Event("change"));
                    }
                }
            }, 120);
        }

        document.addEventListener("DOMContentLoaded", initFiltroElementoPadre);
    </script>

    <!-- Filtro de Puestos de Trabajo -->
    <script>
        function initFiltroPuestos() {
            const $division = $('#filtro_division');
            const $unidad = $('#filtro_unidad');
            const $area = $('#filtro_area');
            const $texto = $('#busqueda_texto');

            function aplicar() {
                $('.puesto-checkbox').each(function () {
                    const $chk = $(this);
                    const areasPuesto = $chk.data('areas') || [];

                    const ok =
                        (!$division.val() || String($chk.data('division')) === String($division.val())) &&
                        (!$unidad.val() || String($chk.data('unidad')) === String($unidad.val())) &&
                        (
                            !$area.val() ||
                            areasPuesto.map(String).includes(String($area.val()))
                        ) &&
                        (
                            !$texto.val() ||
                            String($chk.data('nombre') || '')
                                .toLowerCase()
                                .includes($texto.val().toLowerCase())
                        );

                    $chk.closest('label').css('display', ok ? 'flex' : 'none');
                });
            }

            async function cargarUnidades(divisionId) {
                if (!divisionId) {
                    $unidad.html('<option value="">Todas las unidades</option>').trigger('change');
                    aplicar();
                    return;
                }

                try {
                    const res = await fetch(`/puestos-trabajo/unidades-negocio/${divisionId}`);
                    const data = await res.json();

                    let html = '<option value="">Todas las unidades</option>';
                    data.forEach(u => {
                        html += `<option value="${u.id_unidad_negocio}">${u.nombre}</option>`;
                    });

                    $unidad.html(html).trigger('change');
                } catch (e) {
                    console.error(e);
                }
            }

            async function cargarAreas(unidadId) {
                if (!unidadId) {
                    $area.html('<option value="">Todas las áreas</option>').trigger('change');
                    aplicar();
                    return;
                }

                try {
                    const res = await fetch(`/puestos-trabajo/areas/${unidadId}`);
                    const data = await res.json();

                    let html = '<option value="">Todas las áreas</option>';
                    data.forEach(a => {
                        html += `<option value="${a.id_area}">${a.nombre}</option>`;
                    });

                    $area.html(html).trigger('change');
                } catch (e) {
                    console.error(e);
                }
            }

            $division.on('change', function () {
                cargarUnidades(this.value);
                $unidad.val('').trigger('change');
                $area.val('').trigger('change');
                aplicar();
            });

            $unidad.on('change', function () {
                cargarAreas(this.value);
                $area.val('').trigger('change');
                aplicar();
            });

            $area.on('change', aplicar);
            $texto.on('input keyup', aplicar);

            aplicar();
        }

        $(document).ready(initFiltroPuestos);
    </script>

    <!-- Campos Obligatorios Dinámicos -->
    <script>
        function initCamposObligatorios() {
            const tipoSelect = document.getElementById("tipo_elemento_id");
            const form = document.getElementById("form-save");
            if (!tipoSelect || !form) return;

            let camposObligatorios = [];

            const CAMPOS_ARCHIVO = new Set(["archivo_formato", "archivo_es_formato"]);

            // NUEVO: campos de relaciones que no deben ser requeridos si no hay registros
            const CAMPOS_RELACIONES_SIN_REGISTROS = new Set(["elemento_padre_id", "elemento_relacionado_id"]);

            function limpiarRequeridos() {
                form.querySelectorAll("[required]").forEach(el => el.removeAttribute("required"));

                form.querySelectorAll("input, select, textarea").forEach(el => {
                    if (typeof el.setCustomValidity === "function") el.setCustomValidity("");
                });

                form.querySelectorAll("label span.text-red-500").forEach(span => span.remove());
                form.querySelectorAll(".required-outline").forEach(el => el.classList.remove("required-outline"));

                form.querySelectorAll('input[type="checkbox"]').forEach(chk => {
                    chk.onchange = null;
                });

                ["participantes", "responsables", "reviso", "autorizo"].forEach(id => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    el.onchange = null;
                });
            }

            function marcarRequeridoSimple(el, obligatorio = true) {
                if (!el) return;
                if (obligatorio) el.setAttribute("required", "required");
                else el.removeAttribute("required");

                const label = el.closest("label") || el.closest("div")?.querySelector("label");
                if (!label) return;

                const tieneAsterisco = label.querySelector("span.text-red-500");
                if (obligatorio && !tieneAsterisco) {
                    label.insertAdjacentHTML("beforeend", ` <span class="text-red-500">*</span>`);
                }
                if (!obligatorio && tieneAsterisco) {
                    tieneAsterisco.remove();
                }
            }

            function ocultarTodosLosCampos() {
                document.querySelectorAll("[data-campo], [data-relacion]").forEach(div => {
                    div.classList.add("hidden");
                });
            }

            // El encabezado de Configuraciones Adicionales no lleva data-relacion,
            // asi que no lo alcanza ocultarTodosLosCampos y quedaba el titulo
            // solo cuando el tipo no pide ninguna de sus opciones.
            function sincronizarGrupoOpcional(id) {
                const grupo = document.getElementById(id);
                if (!grupo) return;

                const opciones = grupo.querySelectorAll("[data-relacion], [data-campo]");
                const algunaVisible = Array.from(opciones).some(el => !el.classList.contains("hidden"));

                grupo.classList.toggle("hidden", !algunaVisible);
            }

            function mostrarCampo(nombre) {
                const baseName = nombre.replace(/\[\]$/, "");

                const wrapperRelacion = document.querySelector(`[data-relacion="${baseName}"]`);
                if (wrapperRelacion) wrapperRelacion.classList.remove("hidden");

                const selector = `[name="${baseName}"], [name="${baseName}[]"]`;
                const els = document.querySelectorAll(selector);

                els.forEach(el => {
                    const wrapperCampo = el.closest("[data-campo]");
                    if (wrapperCampo) wrapperCampo.classList.remove("hidden");
                });

                return els;
            }

            function validarGrupoCheckbox(nombreBase, obligatorio = true) {
                const name = `${nombreBase}[]`;
                const group = Array.from(document.querySelectorAll(`[name="${name}"]`));
                if (!group.length) return;

                const validar = () => {
                    const algunoMarcado = group.some(chk => chk.checked);
                    group.forEach(chk => {
                        chk.classList.toggle("required-outline", obligatorio);
                        chk.setCustomValidity(obligatorio && !algunoMarcado ? "Debes seleccionar al menos uno." : "");
                    });
                };

                group.forEach(chk => {
                    chk.onchange = validar;
                });

                validar();
            }

            function validarSelectMultiplePorId(id, obligatorio = true) {
                const el = document.getElementById(id);
                if (!el) return;

                const validar = () => {
                    const val = (el.value && el.value.length) ? el.value : null;
                    const ok = Array.isArray(val) ? val.length > 0 : !!val;
                    el.classList.toggle("required-outline", obligatorio);
                    el.setCustomValidity(obligatorio && !ok ? "Debes seleccionar al menos uno." : "");
                };

                el.onchange = validar;
                validar();
            }

            // NUEVO: detecta si un <select> tiene opciones reales (excluye placeholder value="")
            function selectTieneOpcionesReales(el) {
                if (!el || el.tagName !== "SELECT") return true;
                const opciones = Array.from(el.options || []);
                return opciones.some(opt => String(opt.value || "").trim() !== "");
            }

            function actualizarRestriccionArchivo() {
                const archivoElementoInput = document.getElementById("archivo_es_formato");
                const tiposArchivoElemento = document.getElementById("tipos-archivo-elemento");
                if (!archivoElementoInput || !tiposArchivoElemento) return;

                const esProcedimiento = tipoSelect.value === "2";
                if (esProcedimiento) {
                    archivoElementoInput.accept = ".doc";
                    tiposArchivoElemento.textContent = "DOC";
                } else {
                    archivoElementoInput.accept = ".pdf,.doc,.docx";
                    tiposArchivoElemento.textContent = "PDF, DOCX";
                }
            }

            async function cargarCampos(tipoId) {
                try {
                    const res = await fetch(`/tipos-elemento/${tipoId}/campos-obligatorios`);
                    camposObligatorios = await res.json();

                    limpiarRequeridos();
                    ocultarTodosLosCampos();

                    camposObligatorios.forEach(campo => {
                        const baseName = (campo.campo_nombre || "").replace(/\[\]$/, "");
                        let obligatorio = (campo.obligatorio ?? true);

                        if (baseName === "esfirma") {
                            const bloqueFirmas = document.querySelector('[data-relacion="esfirma"]');
                            if (bloqueFirmas) bloqueFirmas.classList.remove("hidden");

                            if (obligatorio) {
                                ["participantes", "responsables", "reviso", "autorizo"].forEach(id => {
                                    validarSelectMultiplePorId(id, true);
                                });
                            }
                            return;
                        }

                        const elementos = mostrarCampo(baseName);

                        // NUEVO: si es elemento_padre_id o elemento_relacionado_id y no hay registros, NO puede ser requerido
                        if (CAMPOS_RELACIONES_SIN_REGISTROS.has(baseName)) {
                            const elSelect = elementos && elementos.length ? elementos[0] : null;
                            if (elSelect && !selectTieneOpcionesReales(elSelect)) {
                                obligatorio = false;
                            }
                        }

                        if (baseName === "puestos_relacionados") {
                            if (obligatorio) validarGrupoCheckbox(baseName, true);
                            return;
                        }

                        elementos.forEach(el => {
                            if (!el) return;

                            if (CAMPOS_ARCHIVO.has(baseName)) {
                                marcarRequeridoSimple(el, false);
                                return;
                            }
                            marcarRequeridoSimple(el, obligatorio);
                        });
                    });

                    actualizarRestriccionArchivo();
                } catch (err) {
                    console.error("Error cargando campos obligatorios:", err);
                } finally {
                    sincronizarGrupoOpcional("configuraciones_adicionales");
                }
            }

            tipoSelect.addEventListener("change", () => {
                if (tipoSelect.value) cargarCampos(tipoSelect.value);
            });

            if (tipoSelect.value) {
                setTimeout(() => cargarCampos(tipoSelect.value), 80);
            }

            form.addEventListener("submit", () => {
                form.querySelectorAll(".hidden input, .hidden select, .hidden textarea").forEach(el => {
                    el.removeAttribute("required");
                    if (typeof el.setCustomValidity === "function") el.setCustomValidity("");
                });
            });
        }

        document.addEventListener("DOMContentLoaded", initCamposObligatorios);
    </script>

    <!-- Cambios de formato -->
    <script>
        $(document).ready(function () {
            const $esFormato = $('#es_formato');

            const $formatoDiv = $('#archivo_formato_div');
            const $formatoInput = $('#archivo_formato');

            const $elementoDiv = $('#archivo_elemento_div');
            const $elementoInput = $('#archivo_es_formato');

            if (!$esFormato.length || !$formatoDiv.length || !$formatoInput.length || !$elementoDiv.length || !$elementoInput.length) {
                return;
            }

            function toggleArchivoFormato() {
                const esFormato = $esFormato.val() === 'si';

                $formatoDiv.toggleClass('hidden', !esFormato);

                if (esFormato) {
                    $formatoInput.prop('required', true);
                    $elementoInput.prop('required', false).val('');
                } else {
                    $formatoInput.prop('required', false).val('');
                    $elementoInput.prop('required', true);
                }
            }

            // Select2 normalmente dispara "change", pero lo dejamos a prueba de balas
            $esFormato.on('change select2:select select2:clear', toggleArchivoFormato);

            // Estado inicial
            toggleArchivoFormato();
        });
    </script>

    <!-- Semáforo de Revisión -->
    <script>
        function initSemaforo() {
            const input = document.getElementById("periodo_revision");
            const semCont = document.getElementById("semaforo-container");
            const estado = document.getElementById("estado-semaforo");
            const info = document.getElementById("info-semaforo");

            if (!input) return;

            function actualizar() {
                const fecha = input.value;
                if (!fecha) {
                    semCont.classList.add("hidden");
                    return;
                }

                const hoy = new Date();
                const f = new Date(fecha);
                const meses = (f.getFullYear() - hoy.getFullYear()) * 12 + (f.getMonth() - hoy.getMonth());

                let cls, txt, inf, icon;
                if (meses <= 2) {
                    cls = "badge-status badge-danger";
                    txt = "Crítico";
                    inf = "⚠️ Revisión crítica";
                    icon = "text-red-600";
                } else if (meses <= 6) {
                    cls = "badge-status badge-warning";
                    txt = "Advertencia";
                    inf = "⚠️ Revisión próxima";
                    icon = "text-yellow-600";
                } else if (meses <= 12) {
                    cls = "badge-status badge-success";
                    txt = "Normal";
                    inf = "✅ Revisión programada";
                    icon = "text-green-600";
                } else {
                    cls = "badge-status badge-info";
                    txt = "Lejano";
                    inf = "📅 Revisión lejana";
                    icon = "text-blue-600";
                }

                estado.className = cls;
                estado.textContent = txt;
                info.innerHTML = `<span class="${icon}">${inf}</span>`;
                semCont.classList.remove("hidden");
            }

            actualizar();
            input.addEventListener("change", actualizar);
            input.addEventListener("input", actualizar);
        }

        document.addEventListener("DOMContentLoaded", initSemaforo);
    </script>

    <!-- Resaltar campo de archivo si hay un archivo seleccionado -->
    <script>
        document.addEventListener("change", function (e) {
            if (!e.target.matches('input[type="file"]')) return;
            const c = e.target.closest(".border-dashed");
            if (!c) return;
            if (e.target.files.length > 0) c.classList.add("archivo-seleccionado");
            else c.classList.remove("archivo-seleccionado");
        });
    </script>

    <!-- Cambio formato -->
    <script>
        function initCambioFormato() {
            const esFormatoSelect = document.getElementById("es_formato");
            const rutaFormatoInput = document.getElementById("archivo_formato");
            const divFormato = document.getElementById("archivo_formato_div");
        }
    </script>

    <!-- Loading -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("form-save");
            if (!form) return;

            let enviado = false;

            form.addEventListener("submit", function (e) {
                if (enviado) {
                    e.preventDefault();
                    return;
                }

                enviado = true;

                Swal.fire({
                    title: 'Actualizando elemento...',
                    text: 'Se están guardando los cambios del documento.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });
        });
    </script>

    <!-- Lista de archivos de formato por agregar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('archivo_formato');
            const lista = document.getElementById('archivo_formato_lista');
            const panel = document.getElementById('archivo_formato_panel');
            const resumen = document.getElementById('archivo_formato_resumen');

            if (!input || !lista) return;

            const ICONOS = {
                pdf: {
                    clase: 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300',
                    etiqueta: 'PDF'
                },
                doc: {
                    clase: 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
                    etiqueta: 'DOC'
                },
                docx: {
                    clase: 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
                    etiqueta: 'DOC'
                },
                xls: {
                    clase: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
                    etiqueta: 'XLS'
                },
                xlsx: {
                    clase: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
                    etiqueta: 'XLS'
                }
            };

            // El navegador reemplaza la seleccion en cada apertura del dialogo, asi que
            // se acumula aparte y se reescribe el FileList del input con DataTransfer.
            let seleccionados = [];

            function sincronizarInput() {
                const datos = new DataTransfer();
                seleccionados.forEach(archivo => datos.items.add(archivo));
                input.files = datos.files;
            }

            function esMismo(a, b) {
                return a.name === b.name && a.size === b.size && a.lastModified === b.lastModified;
            }

            function formatearTamano(bytes) {
                if (bytes < 1024) return bytes + ' B';
                const unidades = ['KB', 'MB', 'GB'];
                let valor = bytes / 1024;
                let i = 0;
                while (valor >= 1024 && i < unidades.length - 1) {
                    valor /= 1024;
                    i++;
                }
                return (valor < 10 ? valor.toFixed(1) : Math.round(valor)) + ' ' + unidades[i];
            }

            function pintar() {
                lista.innerHTML = '';
                if (panel) panel.classList.toggle('hidden', seleccionados.length === 0);
                if (resumen) resumen.textContent = String(seleccionados.length);

                seleccionados.forEach((archivo, indice) => {
                    const ext = (archivo.name.split('.').pop() || '').toLowerCase();
                    const icono = ICONOS[ext] || {
                        clase: 'bg-gray-100 text-gray-600 dark:bg-gray-600/30 dark:text-gray-300',
                        etiqueta: ext.toUpperCase().slice(0, 4) || 'ARC'
                    };

                    const item = document.createElement('li');
                    item.className = 'flex items-center gap-2.5 px-3 py-1.5 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/30';

                    const badge = document.createElement('span');
                    badge.className = 'inline-flex h-5 w-9 shrink-0 items-center justify-center rounded text-[9px] font-bold tracking-wider ' + icono.clase;
                    badge.textContent = icono.etiqueta;

                    const nombre = document.createElement('span');
                    nombre.className = 'min-w-0 flex-1 truncate text-[13px] font-medium text-gray-800 dark:text-gray-100';
                    nombre.textContent = archivo.name;
                    nombre.title = archivo.name;

                    const tamano = document.createElement('span');
                    tamano.className = 'shrink-0 text-[11px] tabular-nums text-gray-400 dark:text-gray-500';
                    tamano.textContent = formatearTamano(archivo.size);

                    const quitar = document.createElement('button');
                    quitar.type = 'button';
                    quitar.className = 'inline-flex h-7 w-7 shrink-0 items-center justify-center rounded text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:hover:bg-red-500/15 dark:hover:text-red-400';
                    quitar.setAttribute('aria-label', 'Quitar ' + archivo.name);
                    quitar.innerHTML = '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">' +
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>';
                    quitar.addEventListener('click', function() {
                        seleccionados.splice(indice, 1);
                        sincronizarInput();
                        pintar();
                    });

                    item.append(badge, nombre, tamano, quitar);
                    lista.appendChild(item);
                });
            }

            input.addEventListener('change', function() {
                Array.from(input.files || []).forEach(archivo => {
                    if (!seleccionados.some(previo => esMismo(previo, archivo))) {
                        seleccionados.push(archivo);
                    }
                });

                sincronizarInput();
                pintar();
            });
        });
    </script>

@include('elementos.partials-multimedia-uploader')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.SGCRMultimedia.init({
            inputId: 'archivo_es_formato',
            tokenInputId: 'archivo_es_formato_token',
            tipoFijo: {{ (int) $elemento->tipo_elemento_id }},
            panelId: 'multimedia_panel',
            barraId: 'multimedia_barra',
            textoId: 'multimedia_texto',
            hintId: 'mensaje2',
        });
    });
</script>
</x-app-layout>
