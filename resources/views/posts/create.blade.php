<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear artículo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --border-color: #e5e7eb;
            --bg-light: #f9fafb;
            --text-dark: #1f2937;
            --text-light: #6b7280;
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

        .form-container {
            max-width: 600px;
            margin: 3rem auto;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--text-dark);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-label .required {
            color: #ef4444;
        }

        .form-control {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }

        .input-group-custom {
            display: flex;
            gap: 0.5rem;
        }

        .input-group-custom .form-control {
            flex: 1;
        }

        .btn-helper {
            background-color: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            font-weight: 600;
            color: var(--text-light);
        }

        .btn-helper:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .info-box {
            background-color: rgba(59, 130, 246, 0.05);
            border-left: 4px solid var(--primary-color);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }

        .info-box i {
            color: var(--primary-color);
            font-size: 1.25rem;
            flex-shrink: 0;
            margin-top: 0.25rem;
        }

        .info-box p {
            margin: 0;
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-cancel {
            background-color: white;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel:hover {
            background-color: var(--bg-light);
        }

        .btn-submit {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .error-text {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        @media (max-width: 576px) {
            .form-container {
                margin: 1rem;
            }

            .form-card {
                padding: 1.5rem;
            }

            .form-title {
                font-size: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
                gap: 0.75rem;
            }

            .btn-cancel,
            .btn-submit {
                width: 100%;
            }

            .input-group-custom {
                flex-direction: column;
            }

            .btn-helper {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-newspaper"></i> Crear Artículo
            </span>
        </div>
    </nav>

    <div class="form-container">
        <div class="form-card">
            <h1 class="form-title">Crear artículo</h1>

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <!-- Info Box -->
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <p>Recuerda siempre guardar los cambios.</p>
                </div>

                <!-- Nombre del artículo -->
                <div class="form-group">
                    <label for="nombre_del_articulo" class="form-label">
                        Nombre del artículo <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="nombre_del_articulo" 
                           name="nombre_del_articulo" 
                           class="form-control"
                           placeholder="Ingrese el nombre del artículo"
                           value="{{ old('nombre_del_articulo') }}" 
                           required>
                    @error('nombre_del_articulo')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Contenido -->
                <div class="form-group">
                    <label for="contenido" class="form-label">
                        Contenido <span class="required">*</span>
                    </label>
                    <textarea id="contenido" 
                              name="contenido" 
                              class="form-control"
                              placeholder="Ingrese el contenido del artículo"
                              required>{{ old('contenido') }}</textarea>
                    @error('contenido')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Autor -->
                <div class="form-group">
                    <label for="autor" class="form-label">
                        Autor <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="autor" 
                           name="autor" 
                           class="form-control"
                           placeholder="Ingrese el nombre del autor"
                           value="{{ old('autor') }}" 
                           required>
                    @error('autor')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Categoría -->
                <div class="form-group">
                    <label for="categoria" class="form-label">
                        Categoría <span class="required">*</span>
                    </label>
                    <div class="input-group-custom">
                        <input type="text" 
                               id="categoria" 
                               name="categoria" 
                               class="form-control"
                               placeholder="Ingrese la categoría"
                               value="{{ old('categoria') }}" 
                               required>
                        <button type="button" class="btn-helper">
                            Completa este campo
                        </button>
                    </div>
                    @error('categoria')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('posts.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Crear
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>