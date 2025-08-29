@include('frontEnd.layout.header') 

<div class="content-container">
        <div class="left-content"> 
          <div class="left-content">
          <section class="book-detail">
        
<div class="section-heading">
             
            </div>
            <p>{{strip_tags ($archive->description) }}</p> 
        </section>
                </div>
          <section class="archive-section">
            <div class="section-heading">
              <span class="section-icon">▶</span>
              <span class="section-title">{{ $archive->title }}</span>
            </div>
            @if(!empty($archive->images) && is_array($archive->images) && count($archive->images) > 0)
            <table class="archive-table">
             
              <div class="book-flex">

                @foreach ($archive->images as $image)
                    <div class="book-image">
                    <img src="{{ asset('storage/images/' . $image) }}" alt="Archive Image" >
                    </div>
                        
                @endforeach
                </div> 
            </table>
            @endif
          </section> 
        </div>
        @include('frontEnd.layout.sidebar')

      @include('frontEnd.layout.footer')