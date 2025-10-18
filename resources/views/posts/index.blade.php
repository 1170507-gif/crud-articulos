<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artículos</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --primary-light: #60a5fa;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --border-color: #e5e7eb;
            --bg-light: #f9fafb;
            --text-dark: #1f2937;
            --text-light: #6b7280;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .btn-crear {
            background-color: white;
            color: var(--primary-color);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-crear:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            color: var(--primary-color);
        }

        .page-header {
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .card-custom {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.3s ease;
        }

        .card-custom:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead {
            background-color: var(--bg-light);
            border-bottom: 2px solid var(--border-color);
        }

        .table-custom thead th {
            font-weight: 600;
            color: var(--text-dark);
            padding: 1.25rem;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }

        .table-custom tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.02);
        }

        .table-custom td {
            padding: 1.25rem;
            vertical-align: middle;
            color: var(--text-light);
        }

        .table-custom td strong {
            color: var(--text-dark);
        }

        .btn-editar {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
        }

        .btn-editar:hover {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary-dark);
        }

        .btn-eliminar {
            color: var(--danger-color);
            background: none;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
        }

        .btn-eliminar:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .table-controls {
            padding: 1.5rem;
            background-color: var(--bg-light);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 250px;
        }

        .search-box input {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            width: 100%;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .table-footer {
            padding: 1.5rem;
            background-color: var(--bg-light);
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-custom {
            display: flex;
            gap: 0.5rem;
            margin: 0;
        }

        .pagination-custom button {
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-dark);
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .pagination-custom button:hover:not(:disabled) {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination-custom button.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #065f46;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .table-custom thead {
                display: none;
            }

            .table-custom tbody, .table-custom tr, .table-custom td {
                display: block;
                width: 100%;
            }

            .table-custom tr {
                margin-bottom: 1.5rem;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                overflow: hidden;
            }

            .table-custom td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border-bottom: 1px solid var(--border-color);
            }

            .table-custom td:before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 50%;
                padding: 1.25rem;
                font-weight: 600;
                text-align: left;
                color: var(--text-dark);
            }

            .table-controls,
            .table-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .page-header {
                margin-bottom: 1rem;
            }

            .page-header h1 {
                font-size: 1.75rem;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-newspaper"></i> Artículos
            </span>
        </div>
    </nav>

    <div class="container-fluid p-4 p-md-5">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h1>Artículos</h1>
            </div>
            <a href="{{ route('posts.create') }}" class="btn btn-crear">
                <i class="fas fa-plus"></i> Crear
            </a>
        </div>

        <!-- Success Alert -->
        @if($message = session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> {{ $message }}
            </div>
        @endif

        <!-- Table Card -->
        <div class="card-custom">
            <!-- Controls -->
            <div class="table-controls">
                <div>
                    <span class="text-muted">Show <strong>10</strong> entries</span>
                </div>
                <div class="search-box">
                    <input type="text" placeholder="Search:" id="searchInput">
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Titulo</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td data-label="Titulo"><strong>{{ $post->nombre_del_articulo }}</strong></td>
                                <td data-label="Autor">{{ $post->autor }}</td>
                                <td data-label="Categoría">{{ $post->categoria }}</td>
                                <td data-label="Acciones" style="text-align: left;">
                                    <a href="{{ route('posts.edit', $post) }}" class="btn-editar">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-eliminar" onclick="return confirm('¿Estás seguro?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>No hay artículos disponibles</p>
                                        <a href="{{ route('posts.create') }}" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus"></i> Crear uno nuevo
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="table-footer">
                <span class="text-muted">Showing 1 to {{ count($posts) }} of {{ count($posts) }} entries</span>
                <div class="pagination-custom">
                    <button disabled>Previous</button>
                    <button class="active">1</button>
                    <button>Next</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>