@include('admin.layouts.header')  

<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
     
<div class="container">
    <h2>Update SEO & Social Media</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('settings.update',$setting->id) }}" method="POST">
        @csrf 
        @method('PUT')
        <div class="form-group">
            <label for="adsense_code">Adsense Code</label>
            <textarea name="adsense_code" id="adsense_code" class="form-control" rows="4">{{ old('adsense_code', $setting->adsense_code ?? '') }}</textarea>
        </div> 
        <div class="form-group">
            <label for="facebook_url">Facebook URL</label>
            <input type="url" name="facebook_url" id="facebook_url" class="form-control" value="{{ old('facebook_url', $setting->facebook_url ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="twitter_url">Twitter URL</label>
            <input type="url" name="twitter_url" id="twitter_url" class="form-control" value="{{ old('twitter_url', $setting->twitter_url ?? '') }}">
        </div> 
        <div class="form-group">
            <label for="pinterest_url">Pinterest URL</label>
            <input type="url" name="pinterest_url" id="pinterest_url" class="form-control" value="{{ old('pinterest_url', $setting->pinterest_url ?? '') }}">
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