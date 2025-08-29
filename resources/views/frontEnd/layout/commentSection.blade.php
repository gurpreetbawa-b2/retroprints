<div class="comment-section">
      <div class="comment-wrapper">
        <h2>Submit Comment</h2>
        @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
        @endif
        <p class="note">Fields marked with <span class="required">*</span> are required</p>

        <form class="styled-comment-form" method="POST" action="{{ route('comments.addComments') }}">
          @csrf
          <input type="hidden" name="archive_id" value="{{ $archive->id }}">

          <div class="form-row">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required>
            @error('name') <div>{{ $message }}</div> @enderror
          </div>

          <div class="form-row">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" required>
            @error('email') <div>{{ $message }}</div> @enderror
            <small>Email is never posted or added to a mailing list.</small>
          </div>

          <div class="form-row">
            <label for="site">Site</label>
            <input type="url" id="site" name="site">
            @error('site') <div>{{ $message }}</div> @enderror
          </div>

          <div class="form-row">
            <label>Rating</label>
            <div class="rating">
              @for ($i = 1; $i <= 5; $i++)
                <input type="radio" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                {{ $i }}
                </label>
                @endfor
                @error('rating') <div style="color: red;">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="form-row">
            <label for="comment">Comment <span class="required">*</span></label>
            <textarea id="comment" name="comment" rows="5" maxlength="1000" required></textarea>
            @error('comment') <div>{{ $message }}</div> @enderror
            <small>(You may enter up to 1000 characters.)</small>
          </div>

          <!-- <div class="form-row">
      <label>No Robots Please</label>
       Simulated reCAPTCHA box 
      <div class="fake-recaptcha">
        <input type="checkbox" id="captcha" required>
        <label for="captcha">I'm not a robot</label>
      </div>
    </div> -->

          <!-- <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
    @error('g-recaptcha-response') <div>{{ $message }}</div> @enderror -->


          <div class="form-footer">
            <span class="footer-note">Only hit the button once!</span>
            <button type="submit" class="submit-button">Add Comment</button>
          </div>
        </form>
      </div>

    </div>