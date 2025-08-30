<!DOCTYPE html>
<html>
<head>
    <title>{{ $pageStatus->page_title }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .status { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .active { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .blocked { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .maintenance { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $pageStatus->page_title }}</h1>
        
        <div class="status {{ $pageStatus->status }}">
            <strong>Status:</strong> {{ ucfirst($pageStatus->status) }}
        </div>
        
        @if($pageStatus->message)
        <div style="background: #e7f3ff; padding: 10px; border: 1px solid #bee5eb; border-radius: 4px; margin: 10px 0;">
            <strong>Message:</strong> {{ $pageStatus->message }}
        </div>
        @endif
        
        <p>This is a dynamically managed page created through the page management system.</p>
        
        <div style="margin-top: 20px;">
            <a href="/" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">
                ← Back to Homepage
            </a>
        </div>
        
        <hr style="margin: 20px 0;">
        <small style="color: #666;">
            <strong>Page Info:</strong><br>
            Route: {{ $pageStatus->route_name }}<br>
            URL: {{ $pageStatus->page_url }}<br>
            Managed: {{ $pageStatus->is_managed ? 'Yes' : 'No' }}
        </small>
    </div>
</body>
</html>