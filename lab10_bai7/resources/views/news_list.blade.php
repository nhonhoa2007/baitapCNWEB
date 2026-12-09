<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 7: Ứng dụng Seeder trong Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 28px auto; max-width: 1120px; color: #222; background: #f8fafc; }
        h1 { color: #1e40af; margin-bottom: 6px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 13px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background: #e2e8f0; font-weight: 600; }
        tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    <h1>Bài 7: Ứng dụng Seeder trong Laravel</h1>
    <p>Dữ liệu bảng <code>news</code> sau khi chạy <code>php artisan db:seed --class=ItemsTableSeeder</code> ({{ count($news) }} bản ghi).</p>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>title</th>
                    <th>email</th>
                    <th>description</th>
                    <th>slug</th>
                    <th>created_at</th>
                    <th>updated_at</th>
                </tr>
            </thead>
            <tbody>
                @foreach($news as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->description }}</td>
                    <td><code>{{ $item->slug }}</code></td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->updated_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
