<?php 

namespace App\Providers; 
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\SidebarComposer; 
use Illuminate\Support\ServiceProvider;
// use Illuminate\Support\Facades\View;
// use Illuminate\Support\Facades\DB;
// use App\Models\Archive;
// use App\Models\Category;
class SidebarDataProvider extends ServiceProvider
{
    
    public function register(): void
    {
        //
    }

    
    public function boot(): void
    { 
    View::composer('frontEnd.layout.sidebar', SidebarComposer::class);
}
}
