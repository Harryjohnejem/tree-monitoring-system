<!DOCTYPE html>
<html>
<head>
    <title>Tree List</title>
</head>
<body>
    <h1>🌳 Tree Monitoring</h1>
    <p>Total Trees: {{ $trees->count() }}</p>
    <ul>
        @foreach($trees as $tree)
            <li>{{ $tree->name }} - {{ $tree->species }}</li>
        @endforeach
    </ul>
    <a href="{{ route('trees.create') }}">Add New Tree</a>
</body>
</html>
