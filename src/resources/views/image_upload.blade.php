<!-- resources/views/image_upload.blade.php -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>画像アップロード</title>
</head>
<body>
    <h1>画像アップロードフォーム</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('image.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>何BET（1〜5）:</label>
            <input type="number" name="reference1" min="1" max="5" required>
        </div>

        <div>
            <label>Hero（1〜6）:</label>
            <input type="number" name="reference2" min="1" max="6" required>
        </div>

        <div>
            <label>Villain（1〜6）:</label>
            <input type="number" name="reference3" min="1" max="6" required>
        </div>

        <div>
            <label>画像ファイル:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>

        <button type="submit">アップロード</button>
    </form>
</body>
</html>
