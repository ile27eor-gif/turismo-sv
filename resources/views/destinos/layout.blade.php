<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Turismo El Salvador')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f7fa; color: #1f2937; }
        header { background: #0f4c81; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        header a { color: #fff; text-decoration: none; margin-left: 16px; font-weight: bold; }
        main { max-width: 980px; margin: 28px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 20px; }
        .card { background: #fff; border-radius: 8px; padding: 18px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .badge { display: inline-block; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 999px; font-size: 12px; margin-bottom: 8px; }
        .btn { display: inline-block; background: #0f4c81; color: #fff; padding: 9px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #4b5563; }
        .alert { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 9px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
    </style>
</head>
<body>
    <header>
        <div><strong>Turismo El Salvador · MVC Laravel</strong></div>
        <nav>
            <a href="{{ route('destinos.index') }}">Destinos</a>
            <a href="{{ route('contacto.form') }}">Contacto</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>