<!DOCTYPE html>
<html>
<head>
    <title>Add New Tree</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f7fafc;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2d3748;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2d3748;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-success {
            background: #48bb78;
            color: white;
        }
        .btn-danger {
            background: #e53e3e;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .required {
            color: #e53e3e;
        }
        .help-text {
            font-size: 12px;
            color: #a0aec0;
            margin-top: 4px;
        }
        .form-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            background: #48bb78;
            color: white;
        }
        .alert-danger {
            background: #e53e3e;
        }
        .geo-btn {
            background: #4299e1;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 5px;
        }
        .geo-btn:hover {
            background: #3182ce;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌳 Add New Tree</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('trees.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Tree Name <span class="required">*</span></label>
                <input type="text" name="name" placeholder="e.g. Acacia" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Species <span class="required">*</span></label>
                <input type="text" name="species" placeholder="e.g. Acacia mangium" value="{{ old('species') }}" required>
            </div>

            <div class="form-group">
                <label>Scientific Name</label>
                <input type="text" name="scientific_name" placeholder="e.g. Acacia mangium Willd." value="{{ old('scientific_name') }}">
            </div>

            <div class="form-group">
                <label>Latitude <span class="required">*</span></label>
                <input type="number" step="any" name="latitude" id="latitude" placeholder="e.g. 14.5995" value="{{ old('latitude') }}" required>
                <button type="button" class="geo-btn" onclick="getLocation()">📍 Get Current Location</button>
            </div>

            <div class="form-group">
                <label>Longitude <span class="required">*</span></label>
                <input type="number" step="any" name="longitude" id="longitude" placeholder="e.g. 120.9842" value="{{ old('longitude') }}" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Describe the tree...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="healthy" {{ old('status') == 'healthy' ? 'selected' : '' }}>Healthy</option>
                    <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="dying" {{ old('status') == 'dying' ? 'selected' : '' }}>Dying</option>
                    <option value="dead" {{ old('status') == 'dead' ? 'selected' : '' }}>Dead</option>
                </select>
            </div>

            <div class="form-group">
                <label>Health Status</label>
                <select name="health_status">
                    <option value="good" {{ old('health_status') == 'good' ? 'selected' : '' }}>Good</option>
                    <option value="fair" {{ old('health_status') == 'fair' ? 'selected' : '' }}>Fair</option>
                    <option value="poor" {{ old('health_status') == 'poor' ? 'selected' : '' }}>Poor</option>
                    <option value="critical" {{ old('health_status') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <div class="form-group">
                <label>Age (years)</label>
                <input type="number" name="age" placeholder="e.g. 10" value="{{ old('age') }}">
            </div>

            <div class="form-group">
                <label>Height (meters)</label>
                <input type="number" step="0.01" name="height" placeholder="e.g. 15.5" value="{{ old('height') }}">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Save Tree</button>
                <a href="{{ route('trees.index') }}" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById('latitude').value = position.coords.latitude;
                        document.getElementById('longitude').value = position.coords.longitude;
                        alert('📍 Location detected successfully!');
                    },
                    function(error) {
                        alert('⚠️ Error getting location: ' + error.message);
                    }
                );
            } else {
                alert('⚠️ Geolocation is not supported by this browser.');
            }
        }

        // Auto-detect location on page load (optional)
        // getLocation();
    </script>
</body>
</html>
