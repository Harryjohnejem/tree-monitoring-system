<!DOCTYPE html>
<html>
<head>
    <title>Tree Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f7fafc;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2d3748;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .tree-detail {
            background: #f7fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .tree-detail .row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .tree-detail .row:last-child {
            border-bottom: none;
        }
        .tree-detail .label {
            font-weight: bold;
            width: 150px;
            flex-shrink: 0;
            color: #4a5568;
        }
        .tree-detail .value {
            color: #2d3748;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            color: white;
            font-size: 14px;
            display: inline-block;
        }
        .status-healthy {
            background: #48bb78;
        }
        .status-damaged {
            background: #ed8936;
        }
        .status-dying {
            background: #e53e3e;
        }
        .status-dead {
            background: #718096;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 4px;
            background: #4299e1;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-warning {
            background: #ed8936;
        }
        .btn-danger {
            background: #e53e3e;
        }
        .btn-success {
            background: #48bb78;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .map-container {
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        #map {
            height: 300px;
            width: 100%;
        }
        .image-container {
            text-align: center;
            margin: 20px 0;
        }
        .image-container img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .no-image {
            padding: 40px;
            background: #f7fafc;
            border-radius: 8px;
            text-align: center;
            color: #a0aec0;
        }
        .scientific-name {
            font-style: italic;
            color: #718096;
        }
        .meta-info {
            font-size: 14px;
            color: #a0aec0;
            margin-top: 10px;
            text-align: center;
        }
        @media (max-width: 600px) {
            .tree-detail .row {
                flex-direction: column;
                padding: 15px 0;
            }
            .tree-detail .label {
                width: auto;
                margin-bottom: 5px;
            }
            .btn-group {
                flex-direction: column;
            }
            .btn {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            🌳 {{ $tree->name }}
            <span class="status-badge status-{{ $tree->status }}">
                {{ ucfirst($tree->status) }}
            </span>
        </h1>

        <div class="tree-detail">
            <div class="row">
                <div class="label">📛 Name</div>
                <div class="value">{{ $tree->name }}</div>
            </div>

            <div class="row">
                <div class="label">🔬 Species</div>
                <div class="value">{{ $tree->species }}</div>
            </div>

            @if($tree->scientific_name)
            <div class="row">
                <div class="label">📖 Scientific Name</div>
                <div class="value"><span class="scientific-name">{{ $tree->scientific_name }}</span></div>
            </div>
            @endif

            <div class="row">
                <div class="label">📍 Location</div>
                <div class="value">
                    <strong>Lat:</strong> {{ $tree->latitude }}<br>
                    <strong>Lng:</strong> {{ $tree->longitude }}
                </div>
            </div>

            @if($tree->description)
            <div class="row">
                <div class="label">📝 Description</div>
                <div class="value">{{ $tree->description }}</div>
            </div>
            @endif

            <div class="row">
                <div class="label">💚 Health Status</div>
                <div class="value">
                    <span class="status-badge status-{{ $tree->status }}">
                        {{ ucfirst($tree->status) }}
                    </span>
                    @if($tree->health_status)
                        <span style="margin-left: 10px; color: #718096;">
                            (Health: {{ ucfirst($tree->health_status) }})
                        </span>
                    @endif
                </div>
            </div>

            @if($tree->age)
            <div class="row">
                <div class="label">📏 Age</div>
                <div class="value">{{ $tree->age }} years</div>
            </div>
            @endif

            @if($tree->height)
            <div class="row">
                <div class="label">📐 Height</div>
                <div class="value">{{ $tree->height }} meters</div>
            </div>
            @endif

            <div class="row">
                <div class="label">📅 Created</div>
                <div class="value">{{ $tree->created_at->format('F d, Y H:i') }}</div>
            </div>

            <div class="row">
                <div class="label">🔄 Updated</div>
                <div class="value">{{ $tree->updated_at->format('F d, Y H:i') }}</div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-container">
            <div id="map"></div>
        </div>

        <!-- Action Buttons -->
        <div class="btn-group">
            <a href="{{ route('trees.index') }}" class="btn">📋 Back to List</a>
            <a href="{{ route('trees.edit', $tree) }}" class="btn btn-warning">✏️ Edit Tree</a>
            <form action="{{ route('trees.destroy', $tree) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this tree?')">
                    🗑️ Delete Tree
                </button>
            </form>
            <a href="{{ route('map') }}" class="btn btn-success">🗺️ View All on Map</a>
        </div>
    </div>

    <!-- Google Maps Script -->
    <script>
        function initMap() {
            const location = {
                lat: parseFloat({{ $tree->latitude }}),
                lng: parseFloat({{ $tree->longitude }})
            };

            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: location,
            });

            // Marker
            const marker = new google.maps.Marker({
                position: location,
                map: map,
                title: "{{ $tree->name }}",
                animation: google.maps.Animation.DROP,
            });

            // Info Window
            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="padding: 10px;">
                        <h3 style="margin: 0 0 5px 0;">🌳 {{ $tree->name }}</h3>
                        <p style="margin: 2px 0;"><strong>Species:</strong> {{ $tree->species }}</p>
                        <p style="margin: 2px 0;"><strong>Status:</strong> {{ ucfirst($tree->status) }}</p>
                        @if($tree->age)<p style="margin: 2px 0;"><strong>Age:</strong> {{ $tree->age }} years</p>@endif
                        @if($tree->height)<p style="margin: 2px 0;"><strong>Height:</strong> {{ $tree->height }} m</p>@endif
                    </div>
                `
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>
</body>
</html>
