<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@if($show) {{ $show->showTitle }} Books @else All Books @endif - Print View</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        .archive-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .archive-item {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            page-break-inside: avoid;
        }
        .archive-header {
            display: flex;
            align-items: start;
            margin-bottom: 10px;
        }
        .thumbnail {
            width: 80px;
            height: 120px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
        }
        .book-info {
            flex: 1;
        }
        .book-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 5px;
            color: #333;
        }
        .book-meta {
            font-size: 14px;
            color: #666;
            line-height: 1.4;
        }
        .book-meta span {
            display: block;
            margin-bottom: 2px;
        }
        @media print {
            body {
                margin: 0;
            }
            .archive-item {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>@if($show) {{ $show->showTitle }} Books @else All Books @endif</h1>
        <p>Print View - Generated on {{ now()->format('F j, Y') }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $totalRecords }}</div>
            <div class="stat-label">Total Books</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $totalOwnedRecords }}</div>
            <div class="stat-label">Owned Books</div>
        </div>
        @if($show)
        <div class="stat-item">
            <div class="stat-number">{{ $show->showTitle }}</div>
            <div class="stat-label">Show Title</div>
        </div>
        @endif
    </div>

    <div class="archive-grid">
        @foreach($archives as $archive)
            <div class="archive-item">
                <p>{{ $archive->showObj->showTitle }}</p>
                <div class="archive-header">
                    <div class="thumbnail">
                        @php
                            $images = json_decode($archive->coverImage, true);
                            $imageUrl = $images && count($images) > 0    ? asset('storage/images/' . $images[0])    : ($seoData->default_cover_image         ? asset($seoData->default_cover_image)         : asset('assets/images/default_cover.png'));
                        @endphp
                        <img src="{{ $imageUrl }}" alt="{{ $archive->title }}" onerror="this.src='{{ asset('assets/images/default_cover.png') }}'">
                    </div>
                    <div class="book-info">
                        <div class="book-title">{{ $archive->title }}</div>
                        <div class="book-meta">
                            @if($archive->publisher)
                                <span><strong>Publisher:</strong> {{ $archive->publisher }}</span>
                            @endif
                            @if($archive->year)
                                <span><strong>Year:</strong> {{ $archive->year }}</span>
                            @endif
                            @if($archive->opt1)
                                <span><strong>Price:</strong> {{ $archive->opt1 }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html> 