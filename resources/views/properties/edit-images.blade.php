<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property Images</title>
    <style>
        body {
            background-color: #f5faff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #004aad;
        }
        .image-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .image-item {
            position: relative;
            display: inline-block;
        }
        .image-item img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .remove-btn, .replace-btn {
            display: block;
            margin-top: 10px;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            background-color: #d9534f;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }
        .replace-btn {
            background-color: #5bc0de;
        }
        .remove-btn:hover {
            background-color: #c9302c;
        }
        .replace-btn:hover {
            background-color: #31b0d5;
        }
        .form-group {
            margin-top: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            background-color: #004aad;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .btn:hover {
            background-color: #00347a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Property Images</h2>
        <form action="{{ route('properties.update.images', $property->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Current Images -->
            <div class="image-preview">
                @foreach ($property->images as $image)
                <div class="image-item">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="Property Image">
                    <label>
                        <input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Remove
                    </label>
                    <label class="replace-btn">
                        Replace
                        <input type="file" name="replace_images[{{ $image->id }}]" class="form-control">
                    </label>
                </div>
                @endforeach
            </div>

            <!-- Add New Images -->
            <div class="form-group">
                <label for="new_images" class="form-label">Add New Images</label>
                <input type="file" id="new_images" name="new_images[]" class="form-control" multiple>
            </div>

            <button type="submit" class="btn">Update Images</button>
        </form>
    </div>
</body>
</html>
