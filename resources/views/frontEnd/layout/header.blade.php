<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    @php
    use Illuminate\Support\Str;

    $pageName = Str::title(str_replace('-', ' ', request()->segment(count(request()->segments()))));
    $siteName = $seoData->site_name ?: config('app.name'); // ✅ one-liner fallback

    switch ($seoData->title_format) {
    case 'site name':
    echo $siteName;
    break;

    case 'custom text':
    echo $seoData->custom_title ?? $siteName;
    break;

    case 'page specific':
    if (!empty($archive)) {
    $currentUrl = request()->path(); // e.g. "retro/coloring-pages"

    echo $archive->showObj->showTitle . ' ' . $archive->title . ' | ' .
    ($currentUrl === 'retro/coloring-pages'
    ? 'Coloring Books at '
    : 'Coloring Books at ') .
    $siteName;
    } else {
      if (Request::is('show/*/archives')){
        $siteBookTitle = "Coloring Books at ".$siteName;
          echo $show->showTitle
          ? ($show->showTitle. '|'. $siteBookTitle)
          : $siteName;
      }else{
        echo $pageName
        ? ($pageName . ' | ' . $siteName)
        : $siteName;
        }
    }
    break;

    default:
    echo $siteName;
    }
    @endphp



  </title>
  <!-- 
    @if (isset($seos))
    @foreach ($seos as $seo)
        {!! $seo->adsense_code !!}
    @endforeach
@endif -->
  <meta name="description" content="{{ $seoData->meta_description ?? '' }}">
  <meta name="keywords" content="{{ $seoData->meta_keywords ?? '' }}">
  <meta name="author" content="{{ $seoData->meta_author ?? '' }}">
  <meta name="copyright" content="{{ $seoData->meta_copyright ?? '' }}">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-MpAwx9Q6FxW6Z5bVqLZKpKH4+wL+SvU0Bg0Lb2uFrC3r6bqOPx3ZKzHnVuMGD7LkMm6CGeY3ZgrT7h8o9/IQjQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76A09cyaXjFh5fZ8tztC2fPzYt1cZpW1ta1tvkKpIBRD1zsX6xY1tBTkF7CXvNf" crossorigin="anonymous"></script>

  <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}" />
</head>

<body>
  <!-- Navigation -->

  <div id="main-container">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark search" ">
        <div class=" container-fluid px-4">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 d-flex flex-row justify-content-between">
        <li class="nav-item"><a class="nav-link text-white fw-bold px-3" href="/">HOME</a></li>
        <li class="nav-item"><a class="nav-link text-white px-3" href="/archives">THE ARCHIVES</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 dropdown-toggle" href="#" id="GenresDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Genres
          </a>
          <ul class="dropdown-menu" aria-labelledby="GenresDropdown" style="background:#444; min-width:220px;">
            @foreach($categoryData as $cat)
            <li><a class="dropdown-item text-white" href="{{ route('frontend.archiveList', ['category' => $cat->id]) }}">{{ $cat->name }}</a></li>
            @endforeach
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 dropdown-toggle" href="#" id="printableDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            PRINTABLES
          </a>
          <ul class="dropdown-menu" aria-labelledby="printableDropdown" style="background:#444; min-width:220px;">
            <li><a class="dropdown-item text-white" href="/retro/newest-samples">Newest Samples</a></li>
            <li><a class="dropdown-item text-white" href="/retro/coloring-pages">Coloring Pages</a></li>
            <li><a class="dropdown-item text-white" href="/retro/complete-ebooks">Complete e-books</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ABOUT US
          </a>
          <ul class="dropdown-menu" aria-labelledby="aboutDropdown" style="background:#444; min-width:220px;">
            <li><a class="dropdown-item text-white" href="/retro/about-us">About Us</a></li>
            <li><a class="dropdown-item text-white" href="#">Our Collection</a></li>
            <li><a class="dropdown-item text-white" href="#">Archive's Most Wanted</a></li>
            <li><a class="dropdown-item text-white" href="#">Disclaimer</a></li>
            <li><a class="dropdown-item text-white" href="#">Credits</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 dropdown-toggle" href="#" id="educationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            EDUCATION
          </a>
          <ul class="dropdown-menu" aria-labelledby="educationDropdown" style="background:#444; min-width:220px;">
            <li><a class="dropdown-item text-white" href="/retro/newest-samples">Publishers</a></li>
            <li><a class="dropdown-item text-white" href="https://www.retroreprints.com/saturday-lineup-ads/">Saturday Lineup Ads</a></li>
            <li><a class="dropdown-item text-white" href="https://www.youtube.com/channel/UCA6IWPHcKcf4PpcCd0KcN8w">Video Tutorials</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 dropdown-toggle" href="#" id="educationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            SHOPPING
          </a>
          <ul class="dropdown-menu" aria-labelledby="educationDropdown" style="background:#444; min-width:220px;">
            <li><a class="dropdown-item text-white" href="/retro/newest-samples">Our Main Shop</a></li>
            <li><a class="dropdown-item text-white" href="https://www.ebay.com/str/mchigginsplace">Our eBay Listings</a></li>
            <li><a class="dropdown-item text-white" href="/retro/complete-ebooks">Video Tutorials</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link text-white px-3" href="/retro/support-us">SUPPORT US</a></li>
        <li class="nav-item"><a class="nav-link text-white px-3" href="/retro/contact-us">CONTACT US</a></li>
      </ul>
  </div>
  </nav>

  <!-- Header Image -->
  <header>
    <a href="{{ url('/homePage') }}">
      <img
        src="https://archive.retroreprints.com/images/header_v2.png"
        alt="Retro Reprints Banner" />
    </a>
  </header>

  <!-- search -->
  <div class="search">
    <div class="search-container">
      <div class="search-left">
        <a href="{{ url('/home') }}">ARCHIVE HOME</a>
      </div>
      <div class="search-right">
        <div class="social-icons">
          <a href="https://www.twitter.com/RetroReprints/" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="https://www.facebook.com/RetroReprints/" target="_blank"><i class="fab fa-facebook"></i></a>
          <a href="https://www.pinterest.com/RetroReprints/" target="_blank"><i class="fab fa-pinterest"></i></a>
        </div>
        @if(request()->path() != "retro/coloring-pages" && request()->path() != "home" )
        <form class="search-form" method="GET" action="{{ route('frontend.archiveList') }}">
          <input type="text" name="searchName" placeholder="Search..." value="{{ request('searchName') }}" />
          <input type="submit" value="Search" />
        </form>
        @endif
      </div>
    </div>
  </div>

  <style>
    .dropdown-menu {
      border-radius: 0;
      border: none;
      box-shadow: 0 2px 8px #2222;
    }

    .dropdown-item.text-white:active,
    .dropdown-item.text-white:focus,
    .dropdown-item.text-white:hover {
      background: #222 !important;
      color: #fff !important;
    }

    /* Show dropdown on hover */
    .navbar-nav .dropdown:hover .dropdown-menu {
      display: block;
      margin-top: 0;
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Optional: Close dropdowns when clicking outside
      document.addEventListener('click', function(e) {
        var dropdowns = document.querySelectorAll('.dropdown-menu');
        dropdowns.forEach(function(menu) {
          if (!menu.parentElement.contains(e.target)) {
            menu.classList.remove('show');
          }
        });
      });
    });
  </script>