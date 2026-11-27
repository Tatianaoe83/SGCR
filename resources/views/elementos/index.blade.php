<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 pt-3 pb-8 w-full max-w-9xl mx-auto">

        <!-- Page header -->
        <div class="sm:flex sm:justify-between sm:items-center mb-5">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 dark:text-gray-100 font-bold">Elementos</h1>
            </div>
            <div class="flex flex-wrap items-center space-x-2">
                @can('elementos.create')
                <a href="{{ route('elementos.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 fill-current opacity-50 shrink-0" viewBox="0 0 16 16">
                        <path d="M15 7H9V1c0-.6-.4-1-1-1S7 .4 7 1v6H1c-.6 0-1 .4-1 1s.4 1 1 1h6v6c0 .6.4 1 1 1s1-.4 1-1V9h6c.6 0 1-.4 1-1s-.4-1-1-1z" />
                    </svg>
                    <span class="hidden xs:block ml-2">Nuevo Elemento</span>
                </a>
                @endcan
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Contenedor principal -->
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-sm border border-gray-200 dark:border-gray-700">
            <header class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100">Lista de Elementos</h2>

                <!-- Leyenda del Semáforo -->
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                    <span class="text-gray-600 dark:text-gray-400 font-medium">Leyenda del Semáforo:</span>
                    <div class="flex items-center gap-2">
                        <span class="badge-status badge-danger">Crítico</span>
                        <span class="text-gray-500 dark:text-gray-400">≤ 2 meses</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge-status badge-warning">Advertencia</span>
                        <span class="text-gray-500 dark:text-gray-400">4-6 meses</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge-status badge-success">Normal</span>
                        <span class="text-gray-500 dark:text-gray-400">6-12 meses</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge-status badge-info">Lejano</span>
                        <span class="text-gray-500 dark:text-gray-400">> 1 año</span>
                    </div>
                </div>
            </header>

            <div class="p-6">
                <!-- Filtros Mejorados -->
                <div class="mb-6 bg-white dark:bg-gray-800 rounded-md p-4 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100">Filtros de Búsqueda</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        <!-- Filtro por Tipo de Elemento -->
                        <div class="flex flex-col">
                            <label for="filtroTipo" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                </svg>
                                Tipo de Elemento
                            </label>
                            <select id="filtroTipo" class="ui-select w-full">
                                <option value="">Todos los tipos</option>
                                @foreach($tipos as $id => $nombre)
                                <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filtro por Estado del Elemento -->
                        <div class="flex flex-col">
                            <label for="filtroEstado" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Estado del Elemento
                            </label>
                            <select id="filtroEstado" class="ui-select w-full">
                                <option value="">Todos los estados</option>
                                @foreach($statusElementos as $status)
                                <option value="{{ $status }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Botón Limpiar Filtros -->
                        <div class="flex flex-col justify-end">
                            <button id="limpiarFiltros" type="button" class="btn-secondary w-full">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Limpiar Filtros
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="overflow-x-auto">
                    <table id="elementosTable" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Folio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tipo Elemento</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tipo Proceso</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Responsable</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Versión</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado Elemento</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado Revisión</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <!-- Los datos se cargan via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    @push('scripts')
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        // Esperar a que todos los scripts estén completamente cargados
        (function() {
            function waitForDataTables(callback, maxAttempts) {
                maxAttempts = maxAttempts || 50; // Máximo 5 segundos (50 * 100ms)
                var attempts = 0;

                function check() {
                    attempts++;
                    if (typeof jQuery !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {

                        callback();
                    } else if (attempts < maxAttempts) {
                        setTimeout(check, 100);
                    } else {
                        //console.error('DataTables no se cargó después de', maxAttempts * 100, 'ms');
                    }
                }
                check();
            }

            function initializeTable() {

                // Verificar que jQuery esté disponible
                if (typeof jQuery === 'undefined') {
                    console.error('jQuery no está disponible');
                    return;
                }


                // Verificar que la tabla existe
                if ($('#elementosTable').length === 0) {
                    console.error('No se encuentra la tabla con ID elementosTable');
                    return;
                }

                // Inicializar DataTable
                var tabla = $('#elementosTable').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    ajax: {
                        url: "{{ route('elementos.data') }}",
                        type: 'GET',
                        data: function(d) {
                            d.tipo = $('#filtroTipo').val() || '';
                            d.status = $('#filtroEstado').val() || '';

                            return d;
                        },
                        error: function(xhr, error, thrown) {
                            console.error('Error AJAX:', error);
                            console.error('Status:', xhr.status);
                            console.error('Status Text:', xhr.statusText);
                            console.error('Respuesta:', xhr.responseText);
                            console.error('Thrown:', thrown);
                            alert('Error al cargar los datos. Revisa la consola para más detalles.');
                        }
                    },
                    columns: [{
                            data: 'id_elemento',
                            name: 'id_elemento',
                            orderable: true,
                            searchable: true,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'folio_elemento',
                            name: 'folio_elemento',
                            orderable: true,
                            searchable: true,
                            defaultContent: 'N/A',
                            className: 'whitespace-nowrap'
                        },
                        {
                            data: 'nombre_elemento',
                            name: 'nombre_elemento',
                            orderable: true,
                            searchable: true,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'tipo',
                            name: 'tipoElemento.nombre',
                            orderable: true,
                            searchable: false,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'proceso',
                            name: 'tipoProceso.nombre',
                            orderable: true,
                            searchable: false,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'responsable',
                            name: 'puestoResponsable.nombre',
                            orderable: true,
                            searchable: false,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'version_elemento',
                            name: 'version_elemento',
                            orderable: true,
                            searchable: true,
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: true, // ← AHORA SÍ puede ordenarse
                            searchable: false,
                            defaultContent: 'Sin Estado'
                        },
                        {
                            data: 'estado',
                            orderable: false, // Es calculado, no puede ordenarse
                            searchable: false,
                            defaultContent: '-'
                        },
                        {
                            data: 'acciones',
                            orderable: false,
                            searchable: false,
                            defaultContent: '-'
                        }
                    ],
                    language: {
                        url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json",
                        processing: "Procesando...",
                        loadingRecords: "Cargando...",
                        zeroRecords: "No se encontraron elementos",
                        emptyTable: "No hay datos disponibles en la tabla",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ elementos",
                        infoEmpty: "Mostrando 0 a 0 de 0 elementos",
                        infoFiltered: "(filtrado de _MAX_ elementos totales)"
                    },
                    order: [
                        [0, 'asc']
                    ],
                    pageLength: 10,
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, "Todos"]
                    ]
                });


                // Filtro por tipo
                $('#filtroTipo').on('change', function() {
                    tabla.ajax.reload();
                });

                // Filtro por estado
                $('#filtroEstado').on('change', function() {
                    tabla.ajax.reload();
                });

                // Limpiar filtros
                $('#limpiarFiltros').on('click', function() {
                    $('#filtroTipo').val('');
                    $('#filtroEstado').val('');
                    tabla.ajax.reload();
                });
            }

            // Esperar a que DataTables esté disponible y luego inicializar
            waitForDataTables(initializeTable);
        })();

        document.body.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form.classList.contains('form-eliminar-elemento')) return;

            e.preventDefault();

            Swal.fire({
                title: '¿Eliminar elemento?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
    @endpush

    <style>
        /* DataTables Styling */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem;
        }

        .dark .dataTables_wrapper .dataTables_filter input {
            background-color: #374151;
            border-color: #4b5563;
            color: #f3f4f6;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem;
        }

        .dark .dataTables_wrapper .dataTables_length select {
            background-color: #374151;
            border-color: #4b5563;
            color: #f3f4f6;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 0.375rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #021D49;
            color: white;
        }

        .dataTables_wrapper .dataTables_processing {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 1rem;
        }

        .dark .dataTables_wrapper .dataTables_processing {
            background: rgba(31, 41, 55, 0.9);
            border-color: #4b5563;
        }

        /* Mejoras del filtro */
        #limpiarFiltros:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        #limpiarFiltros:active {
            transform: translateY(0);
        }

        .form-select:focus {
            outline: none;
        }

        /* Animación suave en selects */
        .form-select {
            transition: all 0.2s ease-in-out;
        }

        /* Gradiente personalizado para dark mode */
        .dark .bg-gradient-to-r.from-violet-50 {
            background: linear-gradient(to right, #374151, #4b5563);
        }
    </style>
</x-app-layout>