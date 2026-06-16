<!DOCTYPE html>
<html>
<head>
    <title>Edit Tree</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Tree</h1>

        <form action="{{ route('trees.update', $tree) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Tree Name <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $tree->name) }}" required>
            </div>

            <div class="form-group">
                <label>Species <span class="required">*</span></label>
                <input type="text" name="species" value="{{ old('species', $tree->species) }}" required>
            </div>

            <div class="form-group">
                <label>Scientific Name</label>
                <input type="text" name="scientific_name" value="{{ old('scientific_name', $tree->scientific_name) }}">
            </div>

            <div class="form-group">
                <label>Latitude <span class="required">*</span></label>
                <input type="number" step="any" name="latitude" value="{{ old('latitude', $tree->latitude) }}" required>
            </div>

            <div class="form-group">
                <label>Longitude <span class="required">*</span></label>
                <input type="number" step="any" name="longitude" value="{{ old('longitude', $tree->longitude) }}" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3">{{ old('description', $tree->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="healthy" {{ $tree->status == 'healthy' ? 'selected' : '' }}>Healthy</option>
                    <option value="damaged" {{ $tree->status == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="dying" {{ $tree->status == 'dying' ? 'selected' : '' }}>Dying</option>
                    <option value="dead" {{ $tree->status == 'dead' ? 'selected' : '' }}>Dead</option>
                </select>
            </div>

            <div class="form-group">
                <label>Health Status</label>
                <select name="health_status">
                    <option value="good" {{ $tree->health_status == 'good' ? 'selected' : '' }}>Good</option>
                    <option value="fair" {{ $tree->health_status == 'fair' ? 'selected' : '' }}>Fair</option>
                    <option value="poor" {{ $tree->health_status == 'poor' ? 'selected' : '' }}>Poor</option>
                    <option value="critical" {{ $tree->health_status == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <div class="form-group">
                <label>Age (years)</label>
                <input type="number" name="age" value="{{ old('age', $tree->age) }}">
            </div>

            <div class="form-group">
                <label>Height (meters)</label>
                <input type="number" step="0.01" name="height" value="{{ old('height', $tree->height) }}">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Update Tree</button>
                <a href="{{ route('trees.index') }}" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
