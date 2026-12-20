<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Список книг</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .pagination { display:flex; justify-content:center; align-items:center; gap:8px; margin:25px 0; }
        .pagination a, .pagination span { padding:8px 14px; border:1px solid #ddd; border-radius:5px; text-decoration:none; color:#333; }
        .pagination .active { background:#007bff; color:white; border-color:#007bff; }
        .pagination .disabled { color:#aaa; background:#eee; }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Список книг</h1>
        <div>
            <span class="mr-3">Вы вошли как: <strong>{{ Auth::user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-secondary btn-sm" type="submit">Выйти</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="thead-light">
                <tr>
                    <th>ID</th><th>Название</th><th>Цена</th><th>Описание</th><th>Пользователь</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->name }}</td>
                        <td>{{ $book->price }}</td>
                        <td>{{ $book->description }}</td>
                        <td>{{ $book->user ? $book->user->name : 'Не указан' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Книг пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $books->links('pagination::bootstrap-4') }}
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h4 mb-3">Добавить книгу</h2>
            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Название книги:</label>
                    <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label>Цена:</label>
                    <input class="form-control" type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required>
                    @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label>Описание:</label>
                    <textarea class="form-control" name="description" rows="3" required>{{ old('description') }}</textarea>
                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <button class="btn btn-primary" type="submit">Добавить книгу</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
