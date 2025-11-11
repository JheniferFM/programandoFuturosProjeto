@php $appName = config('app.name', 'Programando Futuros'); @endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Estilos globais, fontes e ícones podem estar aqui --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
      /* Aliases para páginas que ainda usam variáveis antigas */
      :root {
        --primary-blue: var(--brand-primary);
        --secondary-orange: var(--brand-accent);
        --background-dark-blue: var(--brand-bg);
        --card-background: var(--brand-surface);
        --text-color: var(--brand-text);
        --heading-color: var(--brand-heading);
        --border-blue: var(--brand-border);
        --hover-light-blue: var(--brand-primary-hover);
        --hover-light-orange: var(--brand-accent-hover);
      }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
