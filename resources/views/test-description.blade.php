<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ürün Açıklama Testi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
        }
        .badge {
            display: inline-block;
            padding: 5px 15px;
            background: #27ae60;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .description {
            line-height: 1.8;
            color: #34495e;
            font-size: 16px;
        }
        .info {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 14px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Ürün Açıklaması Oluşturuldu</h1>
        
        <span class="badge">Kaynak: {{ $result['source'] }}</span>
        
        <div class="description">
            {!! nl2br($result['description']) !!}
        </div>
        
        <div class="info">
            <strong>💡 Not:</strong> Bu açıklama otomatik olarak oluşturulmuştur.
        </div>
    </div>
</body>
</html>