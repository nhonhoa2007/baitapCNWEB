<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 8: Validation form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px auto; max-width: 640px; color: #222; }
        h2 { color: #1e40af; }
        label { font-weight: 600; display: block; margin-bottom: 4px; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        .form-group { margin-bottom: 16px; }
        .error-message { color: #dc2626; font-size: 14px; display: block; margin-top: 4px; }
        .success-message { color: #166534; background: #dcfce7; border: 1px solid #86efac; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        button { padding: 8px 18px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <h2>Validation Form - Post</h2>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <form method="post" action="/admin/create">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
            @if($errors->has('title'))
                <span class="error-message">{{ $errors->first('title') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" rows="5" cols="40" name="description">{{ old('description') }}</textarea>
            @if($errors->has('description'))
                <span class="error-message">{{ $errors->first('description') }}</span>
            @endif
        </div>

        <p><button type="submit">Submit</button></p>
    </form>
</body>
</html>
