<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CRM App</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- jQuery (needed for your script) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="container mt-3">
        <nav class="nav nav-pills mb-4">
            <a class="nav-link {{ request()->is('contacts*') || request()->is('/') ? 'active' : '' }}" href="{{ route('contacts.index') }}">Contacts</a>
            <a class="nav-link {{ request()->is('custom-fields*') ? 'active' : '' }}" href="{{ route('custom-fields.index') }}">Custom Fields</a>
        </nav>
        @yield('content')
    </div>

</body>
</html>
