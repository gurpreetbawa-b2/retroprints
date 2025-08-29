@include('frontEnd.layout.header') 

<div class="content-container">
        <div class="left-content">
          <!-- Show Titles Section -->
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
              @if($archiveResults->isEmpty())
              <tr>
        <td colspan="2">No results found.</td>
      </tr>
@else
@foreach($archiveResults as $archive)
                <tr>
                  <td><a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}">{{ $archive->title }}</a></td>
                  <td class="br-left">{{ $archive->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
@endif
              </tbody>
            </table>
          </section>

          <!-- Genres Section -->
          <section class="archive-section">
            <div class="section-heading">
              <span class="section-icon">▶</span>
              <span class="section-title">Genres</span>
            </div>
            <table class="archive-table genres">
              <thead>
                <tr>
                  <th>Genre Name</th>
                  <th colspan="2" class="br-left">Created_at</th>
                </tr>
              </thead>
              <tbody>
              @if($categoryResults->isEmpty())
              <tr>
        <td colspan="2">No results found.</td>
      </tr>
@else
@foreach($categoryResults as $category)
                <tr>
                  <td><a href="{{ route('category.archives', ['id' => $category->id]) }}">{{ $category->name }}</a></td>
                  <td class="br-left">{{ $category->created_at }}</td>
                </tr>
                @endforeach
                @endif
             
              </tbody>
            </table>
          </section>

          <!-- Show Titles Section -->
          <section class="archive-section">
            <div class="section-heading">
              <span class="section-icon">▶</span>
              <span class="section-title">Recent Comments</span>
            </div>
            <table class="archive-table">
              <thead>
                <tr>
                  <th>Comment</th>
                  <th class="br-left">Date Added</th>
                </tr>
              </thead>
              <tbody>
              @if($commentResults->isEmpty())
              <tr>
        <td colspan="2">No results found.</td>
      </tr>
@else
@foreach($commentResults as $comment)
                <tr>
                  <td><a href="#">{{ $comment->name }}</a></td>
                  <td class="br-left">{{ $comment->content ?? 'N/A' }}</td>
                </tr>
                @endforeach
                @endif
              </tbody>
            </table>
          </section>
        </div>
        @include('frontEnd.layout.sidebar')

      @include('frontEnd.layout.footer')