@include('frontEnd.layout.header') 

<div class="content-container">
        <div class="left-content"> 
          <div class="left-content">
          <section class="book-detail">
          @php
    $name = $category->name;
    $description = $category->description;
@endphp
<div class="section-heading">
              <span class="section-icon">▶</span>
              <span class="section-title">{{ $name }}</span> 
            </div>
            <p>{{ $description }}</p> 
        </section>
                </div>
          <section class="archive-section">
            <div class="section-heading">
              <span class="section-icon">▶</span>
              <span class="section-title">Show Titles</span>
            </div>
            <table class="archive-table">
              <thead>
                <tr>
                  <th>Show Title</th>
                  <th class="br-left">Date Added</th>
                </tr>
              </thead>
              <tbody>
              @foreach($archives as $cat)
                <tr>
                  <td><a href="{{ route('archive.detailPage', ['id' => $cat->id]) }}">{{ $cat->title }}</a></td>
                  <td class="br-left">{{ $cat->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </section> 
        </div>
        @include('frontEnd.layout.sidebar')

      @include('frontEnd.layout.footer')