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
              @foreach($shows as $show)
                <tr>
                  <td><a href="{{ route('frontend.showArchives', ['showId' => $show->id]) }}">{{ $show->showTitle }}</a></td>
                  <td class="br-left">{{ $show->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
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
                  <th colspan="2" class="br-left">Stats</th>
                </tr>
              </thead>
              <tbody>
             @foreach($category as $category)
              <tr>
                <td>
                  <a href="{{ route('category.archives', ['id' => $category->id]) }}">
                    {{ $category->name }}
                  </a>
                </td>
                <td class="br-left">Books ({{ $category->archive_count }})</td>
              </tr>
              @endforeach

                <!-- <tr class="bg-black">
                  <td colspan="1"></td>
                  <td colspan="2">
                    <em>10,603&nbsp;photos,&nbsp;148 comments
                        and&nbsp;27,028,880 impressions so far!</em>
                  </td>
                </tr> -->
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
                  @foreach($comments as $comment) 
                <tr>
                  <td>
                    {{ $shortComment = Str::words($comment->comment, 7, '...')}}
                  </td>
                  <td class="br-left">{{ $comment->created_at }}</td>
                </tr>
                @endforeach 
              </tbody>
            </table>
          </section>
        </div>
        @include('frontEnd.layout.sidebar')

      @include('frontEnd.layout.footer')