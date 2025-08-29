@include('admin.layouts.header')  

<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
     
<div class="container">
    <h2>Update SEO & Social Media</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('settings.updateConfigurations',$setting->id) }}" method="POST">
        @csrf 
        @method('PUT')
        <div class="form-group">
          <label for="admin_email">Admin Email</label>
          <input type="email" name="admin_email" id="admin_email" class="form-control" value="{{ old('admin_email', $setting->admin_email ?? '') }}">
      </div> 
        <div class="form-group">
            <label for="welcome_text">Welcome Text</label>
            <textarea name="welcome_text" id="welcome_text" class="form-control" rows="4">{{ old('welcome_text', $setting->welcome_text ?? '') }}</textarea>
        </div> 
        <div class="form-group">
          <label for="comment_setting" class="form-label"  title="When submitted ...">Comment Setting</label>
          <select id="comment_setting" name="comment_setting" title="When submitted ..." class="form-select">
            <option value="">None</option> 
            <option value="approved"  @if($setting->comment_setting == "approved") selected @endif >Approved</option>
            <option value="unapproved"  @if($setting->comment_setting == "unapproved") selected @endif >Unapproved</option>
          </select>
          <p>NOTE: When submitted ...</p>
        </div>
        <div class="form-group">
          <label for="send_approve_email" class="form-label"  title="If yes, admin will get email every time a comment is posted">Notify Admin on new comments</label>
          <select id="send_approve_email" name="send_approve_email" title="If yes, admin will get email every time a comment is posted" class="form-select">
            <option value="">None</option> 
            <option value="no"  @if($setting->send_approve_email == "no") selected @endif >No</option>
            <option value="yes"  @if($setting->send_approve_email == "yes") selected @endif >Yes</option>
          </select>
          <p>NOTE: If yes, admin will get email every time a comment is posted</p>
        </div>
        <h6>Set the number of ...        </h6>
        <div class="form-group">
            <label for="recent_shows">Recent shows</label>
            <input type="number" name="recent_shows" id="recent_shows" class="form-control" value="{{ old('recent_shows', $setting->recent_shows ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="recent_comments">Recent comments</label>
            <input type="number" name="recent_comments" id="recent_comments" class="form-control" value="{{ old('recent_comments', $setting->recent_comments ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="total_sample_images">Images per book</label>
            <input type="number" name="total_sample_images" id="total_sample_images" class="form-control" value="{{ old('total_sample_images', $setting->total_sample_images ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="cover_per_row">Covers per row</label>
            <select id="cover_per_row" name="cover_per_row"  class="form-select">
            <option value="">None</option> 
            <option value="col-md-12 col-lg-12"  @if($setting->cover_per_row == "col-md-12 col-lg-12") selected @endif >1</option>
            <option value="col-md-6 col-lg-6 "  @if($setting->cover_per_row == "col-md-6 col-lg-6") selected @endif >2</option>
            <option value="col-md-4 col-lg-4"  @if($setting->cover_per_row == "col-md-4 col-lg-4") selected @endif >3</option>
            <option value="col-md-3 col-lg-3"  @if($setting->cover_per_row == "col-md-3 col-lg-3") selected @endif >4</option>
            <option value="col-md-2 col-lg-2"  @if($setting->cover_per_row == "col-md-2 col-lg-2") selected @endif >6</option>
          </select>
        </div> 
        <div class="form-group">
            <label for="site_name">Site Name</label>
            <input type="text" name="site_name" id="site_name" class="form-control" value="{{ old('site_name', $setting->site_name ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="site_slogan">Site Slogan</label>
            <input type="text" name="site_slogan" id="site_slogan" class="form-control" value="{{ old('site_slogan', $setting->site_slogan ?? '') }}">
        </div>
        <div class="form-group">
            <label for="site_footer">Site Footer</label>
            <textarea name="site_footer" id="site_footer" class="form-control" rows="4">{{ old('site_footer', $setting->site_footer ?? '') }}</textarea>
        </div> 
        <div class="form-group">
          <label for="title_format" class="form-label">Title Format</label>
          <select id="title_format" name="title_format"  class="form-select">
            <option value="">None</option> 
            <option value="site name"  @if($setting->title_format == "site name") selected @endif >Site Name</option>
            <option value="custom text"  @if($setting->title_format == "custom text") selected @endif >Custom Text</option>
            <option value="page specific"  @if($setting->title_format == "page specific") selected @endif >Page Specific</option>
          </select>
        </div>
        <div class="form-group">
            <label for="custom_title">Custom Title</label>
            <input type="text" name="custom_title" id="custom_title" class="form-control" value="{{ old('custom_title', $setting->custom_title ?? '') }}">
        </div>
        <div class="form-group">
            <label for="meta_description">Meta Description	</label>
            <textarea name="meta_description" id="meta_description" class="form-control" rows="4">{{ old('meta_description', $setting->meta_description ?? '') }}</textarea>
        </div> 
        <div class="form-group">
            <label for="meta_keywords">Meta Keywords</label>
            <input type="text" name="meta_keywords" id="meta_keywords" class="form-control" value="{{ old('meta_keywords', $setting->meta_keywords ?? '') }}">
        </div>
        <div class="form-group">
            <label for="meta_author">Meta Author</label>
            <input type="text" name="meta_author" id="meta_author" class="form-control" value="{{ old('meta_author', $setting->meta_author ?? '') }}">
        </div>
        <div class="form-group">
            <label for="meta_copyright">Meta Copyright</label>
            <input type="text" name="meta_copyright" id="meta_copyright" class="form-control" value="{{ old('meta_copyright', $setting->meta_copyright ?? '') }}">
        </div>
        <div class="form-group">
            <label for="default_cover_image">Default Cover Image URL</label>
            <input type="text" name="default_cover_image" id="default_cover_image" class="form-control" value="{{ old('default_cover_image', $setting->default_cover_image ?? '') }}">
        </div>
        <div class="form-group">
            <label for="advert_image_url">Advert Image</label>
            <input type="text" name="advert_image_url" id="advert_image_url" class="form-control" value="{{ old('advert_image_url', $setting->advert_image_url ?? '') }}">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>


</div>
<footer class="footer pt-3  ">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                © <script>
                  document.write(new Date().getFullYear())
                </script>,
                made with  by
                <a href="" class="font-weight-bold" target="_blank">Archive Retroreprints</a>
              </div>
            </div>
           
          </div>
        </div>
      </footer>
    </div>
  
  </div>

  
  @include('admin.layouts.footer')