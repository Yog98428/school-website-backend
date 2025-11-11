<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{
    ThemeSetting,
    Menu,
    CarouselItem,
    News,
    Notice,
    Event,
    PrincipalMessage,
    Download,
    Gallery, Course,
    SchoolInfo
};
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function theme()
    {
        $data = ThemeSetting::pluck('value', 'key')->toArray();
        return response()->json($data);
    }

    public function menus()
    {
        $menus = Menu::orderBy('position')->get();
        return response()->json($menus);
    }

    public function carousel()
    {
        $items = CarouselItem::where('active', 1)->orderBy('position')->get();
        return response()->json($items);
    }

    public function news(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = News::orderBy('published_at', 'desc')->limit($limit)->get();
        return response()->json($data);
    }

    public function notices(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Notice::orderBy('published_at', 'desc')->limit($limit)->get();
        return response()->json($data);
    }

    public function events(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Event::orderBy('event_date', 'asc')->limit($limit)->get();
        return response()->json($data);
    }

    public function principalMessage()
    {
        $msg = PrincipalMessage::orderBy('id', 'desc')->first();
        return response()->json($msg);
    }

    public function downloads()
    {
        return response()->json(Download::orderBy('id', 'desc')->get());
    }

    public function gallery()
    {
        return response()->json(Gallery::orderBy('id', 'asc')->get());
    }

    public function courses(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Course::orderBy('id', 'asc')->limit($limit)->get();
        return response()->json($data);
    }

    // popup_notices
    public function popup_notices(Request $r)
    {
        $limit = $r->query('limit', 3);

        $data = Notice::where('popup', 'yes') // ✅ only notices with popup = 'yes'
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json($data);
    }

    public function school_info()
    {
        $data = SchoolInfo::where('id', 1)->first();
        return response()->json($data);
    }

}
