<!DOCTYPE html>
<html>
<head>
    <title>Print Image</title>
    <style>
        body { margin: 0; padding: 0; background: #fff; }
        .print-img-container { display: flex; align-items: center; justify-content: center; height: 100vh; }
        img { max-width: 100%; max-height: 100vh; }
    </style>
</head>
<body onload="window.print()">
    <div class="print-img-container">
        <img src="{{ asset('storage/images/' . $image) }}" alt="Sample Image">
    </div>
</body>
</html> 