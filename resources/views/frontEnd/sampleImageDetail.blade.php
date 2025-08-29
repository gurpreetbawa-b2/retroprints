@include('frontEnd.layout.header')
<style>
.sample-image-detail-container {
    background: #fcf8f3;
    padding: 0;
    border: 1px solid #ccc;
    box-shadow: 0 2px 8px #eee;
}
.sample-image-title-bar {
    background: #333;
    color: #fff;
    padding: 10px 20px;
    font-weight: bold;
    font-size: 1.1em;
}
.sample-image-meta {
    background: #eee;
    padding: 8px 20px;
    font-size: 0.95em;
    color: #333;
}
.sample-image-preview {
    text-align: center;
    padding: 30px 0 20px 0;
}
.sample-image-preview img {
    max-width: 350px;
    width: 100%;
    height: auto;
    border: 1px solid #bbb;
    background: #fff;
}
.sample-image-actions {
    text-align: center;
    margin: 10px 0 20px 0;
}
.sample-image-actions button, .sample-image-actions a {
    background: #7bb661;
    color: #fff;
    border: none;
    padding: 7px 18px;
    margin: 0 5px;
    border-radius: 3px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    font-size: 1em;
}
.sample-image-actions button:hover, .sample-image-actions a:hover {
    background: #5a9442;
}
.sample-image-footer-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 0.97em;
}
.sample-image-footer-table th, .sample-image-footer-table td {
    border: 1px solid #bbb;
    padding: 6px 12px;
    text-align: left;
}
.sample-image-footer-table th {
    background: #333;
    color: #fff;
    font-weight: normal;
}
.sample-image-footer-table tr:nth-child(even) {
    background: #f7f7f7;
}
</style>
<div class="content-container">
    <div class="left-content">
    <div class="book-header">
        <div class="breadcrumb">
          <a href="/home"><img src="{{ asset('assets/images/icon-home.png')}}" alt="Back Arrow" /></a>
          <div class="arrow-icon"><img src="{{ asset('assets/images/icon-grn-arrow.png')}}" alt="Back Arrow" /></div>
          <a href="{{ route('frontend.showArchives', ['showId' => $archive->showObj->id]) }}">{{ $archive->showObj->showTitle }}</a>
          <div class="arrow-icon"><img src="{{ asset('assets/images/icon-grn-arrow.png')}}" alt="Back Arrow" /></div>
          <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}">{{ $archive->title }}</a>
          <div class="arrow-icon"><img src="{{ asset('assets/images/icon-grn-arrow.png')}}" alt="Back Arrow" /></div>
          <span>{{ $title }} </span>
        </div>
      </div>
        <div class="sample-image-detail-container">
            <div class="sample-image-title-bar">
                {{ $archive->title ?? 'Sample Image' }}
            </div>
            <div class="sample-image-meta">
                Used with permission from {{ $archive->written_by ?? 'the author' }}.
            </div>
            <div class="sample-image-preview">
                <img src="{{ asset('storage/images/' . $image) }}" alt="Sample Image">
            </div>
            <div class="sample-image-actions">
                <a href="{{ route('frontend.printImage', ['archive' => $archive->id, 'image' => $image]) }}" target="_blank">
                    <span type="button">PRINT</span>
                </a>
                <a href="{{ asset('storage/images/' . $image) }}" download>Download</a>
            </div>
            <div style="text-align:center; margin-bottom:10px; color:#333;">
                Like the image? Leave a comment and tell us!
            </div>
            <table class="sample-image-footer-table">
                <tr>
                    <th>Date Added</th>
                    <th>Book</th>
                    <th>Dimension</th>
                    <th>Format</th>
                    <th>Size</th>
                </tr>
                <tr>
                    <td>{{ isset($date) ? (is_object($date) ? $date->format('Y-m-d') : $date) : '' }}</td>
                    <td>{{ $archive->title ?? '' }}</td>
                    <td>{{ isset($dimensions[0]) && isset($dimensions[1]) ? $dimensions[0] . 'x' . $dimensions[1] : '' }}</td>
                    <td>{{ strtoupper($format ?? '') }}</td>
                    <td>{{ $size ? round($size / 1024, 1) . ' KB' : '' }}</td>
                </tr>
            </table>
        </div>
        @include('frontEnd.layout.commentSection')
    </div>
    @include('frontEnd.layout.sidebar')
</div>
@include('frontEnd.layout.footer')
<script>
// Optional: Hide everything except the image when printing
window.addEventListener('beforeprint', function() {
    document.querySelector('.sample-image-detail-container').style.boxShadow = 'none';
});
</script> 