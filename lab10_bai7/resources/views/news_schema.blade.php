<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6: Ứng dụng Migration trong Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px auto; max-width: 900px; color: #222; background: #f8fafc; }
        h1 { color: #1e40af; margin-bottom: 8px; }
        h2 { color: #334155; margin-top: 28px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        th { background: #e2e8f0; font-weight: 600; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Bài 6: Ứng dụng Migration trong Laravel</h1>
    <p>Kết quả thực thi <code>php artisan migrate</code> cho bảng <code>news</code>.</p>

    <div class="card">
        <h2>Cấu trúc bảng <code>news</code></h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên cột</th>
                    <th>Kiểu dữ liệu</th>
                    <th>Cho phép NULL</th>
                    <th>Khóa chính</th>
                </tr>
            </thead>
            <tbody>
                @foreach($columns as $col)
                <tr>
                    <td>{{ $col->cid + 1 }}</td>
                    <td><strong>{{ $col->name }}</strong></td>
                    <td><code>{{ $col->type }}</code></td>
                    <td>{{ $col->notnull ? 'NO' : 'YES' }}</td>
                    <td>{{ $col->pk ? 'PRIMARY KEY' : '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h2>Lịch sử Migrations</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Migration</th>
                    <th>Batch</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($migrations as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td><code>{{ $m->migration }}</code></td>
                    <td>{{ $m->batch }}</td>
                    <td><span class="badge">Ran</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
