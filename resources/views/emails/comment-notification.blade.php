<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Comment Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
        }
        .comment-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .rating {
            color: #ffc107;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>New Comment Notification</h2>
        <p>Archive Retroreprints</p>
    </div>

    <div class="content">
        <p>Hello Admin,</p>
        
        <p>A new comment has been submitted on your website. Here are the details:</p>

        <div class="comment-details">
            <h4>Comment Details:</h4>
            <p><strong>Name:</strong> {{ $comment->name }}</p>
            <p><strong>Email:</strong> {{ $comment->email }}</p>
            @if($comment->site)
                <p><strong>Website:</strong> <a href="{{ $comment->site }}">{{ $comment->site }}</a></p>
            @endif
            <p><strong>Rating:</strong> <span class="rating">{{ str_repeat('★', $comment->rating) }}{{ str_repeat('☆', 5 - $comment->rating) }}</span> ({{ $comment->rating }}/5)</p>
            <p><strong>Comment:</strong></p>
            <p style="background-color: #ffffff; padding: 10px; border-left: 3px solid #007bff; margin: 10px 0;">{{ $comment->comment }}</p>
        </div>

        <div class="comment-details">
            <h4>Archive Details:</h4>
            <p><strong>Title:</strong> {{ $archive->title }}</p>
            <p><strong>Category:</strong> {{ $archive->category }}</p>
            @if($archive->year)
                <p><strong>Year:</strong> {{ $archive->year }}</p>
            @endif
        </div>

        <p>You can review and manage this comment from your admin panel.</p>

        <a href="{{ url('/comments') }}" class="btn">View in Admin Panel</a>
    </div>

    <div class="footer">
        <p>This is an automated notification from Archive Retroreprints.</p>
        <p>If you have any questions, please contact your system administrator.</p>
    </div>
</body>
</html> 