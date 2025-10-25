<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Новая статья</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .header { 
            background: #007bff; 
            color: white;
            padding: 20px; 
            text-align: center; 
            border-radius: 10px 10px 0 0;
        }
        .content { 
            padding: 20px; 
            background: #fff; 
        }
        .article-title { 
            color: #007bff; 
            font-size: 24px; 
            margin-bottom: 10px; 
        }
        .article-meta { 
            color: #6c757d; 
            font-size: 14px; 
            margin-bottom: 20px; 
        }
        .article-content { 
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .footer { 
            text-align: center; 
            padding: 20px; 
            color: #6c757d; 
            font-size: 12px; 
            border-top: 1px solid #ddd;
        }
        .btn {
            background: #007bff; 
            color: white; 
            padding: 12px 24px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Новая статья на сайте</h1>
        </div>
        
        <div class="content">
            <h2 class="article-title">{{ $article->title }}</h2>
            
            <div class="article-meta">
                <strong>Автор:</strong> {{ $article->author }}<br>
                <strong>Дата создания:</strong> {{ $article->created_at->format('d.m.Y H:i') }}
            </div>
            
            <div class="article-content">
                <p>{{ $article->content }}</p>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ url('/articles/' . $article->id) }}" class="btn">
                   📖 Читать статью полностью
                </a>
            </div>
        </div>
        
        <div class="footer">
            <p>Это автоматическое уведомление от системы <strong>{{ config('app.name') }}</strong></p>
            <p>Если вы получили это письмо по ошибке, пожалуйста, проигнорируйте его.</p>
        </div>
    </div>
</body>
</html>