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
    SchoolInfo,
    AboutSchool,
    ExecutiveTeam,
    AcademicTeam,
    ContactMessage
};
use Illuminate\Http\Request;
use App\Http\Requests\StoreContactMessageRequest;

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
        $data = News::where('visibility', 1)->orderBy('published_at', 'desc')->limit($limit)->get();
        return response()->json($data);
    }

    public function newsDetail(Request $r, $id)
    {
        $data = News::find($id);
        return response()->json($data);
    }

    public function notices(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Notice::orderBy('published_at', 'desc')->limit($limit)->get();
        return response()->json($data);
    }

    public function noticeDetail(Request $r, $id)
    {
        $data = Notice::find($id);
        return response()->json($data);
    }

    public function events(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Event::orderBy('event_date', 'asc')->limit($limit)->get();
        return response()->json($data);
    }

    public function eventDetail(Request $r, $id)
    {
        $data = Event::find($id);
        return response()->json($data);
    }

    public function principalMessage()
    {
        $msg = PrincipalMessage::where('visibility', 1)->latest()->first();
        return response()->json($msg);
    }

    public function downloads()
    {
        return response()->json(Download::where('visibility', 1)->orderBy('id', 'desc')->get());
    }

    public function gallery()
    {
        return response()->json(Gallery::where('visibility', 1)->orderBy('created_at', 'desc')->get());
    }

    public function courses(Request $r)
    {
        $limit = $r->query('limit', 10);
        $data = Course::where('visibility', 1)->orderBy('id', 'asc')->limit($limit)->get();
        return response()->json($data);
    }

    // popup_notices
    public function popup_notices(Request $r)
    {
        $limit = $r->query('limit', 3);

        $data = Notice::where('popup', 'yes') // only notices with popup = 'yes'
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

    public function about()
    {
        $data = AboutSchool::where('visibility', 1)->first();
        return response()->json($data);
    }

    public function executiveTeams()
    {
        $data = ExecutiveTeam::where('visibility', 1)->get();
        return response()->json($data);
    }

    public function academicTeams()
    {
        $data = AcademicTeam::where('visibility', 1)->get();
        return response()->json($data);
    }

    public function contactMessage(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        return response()->json([
            'message' => 'Your message has been received successfully!'
        ], 201);
    }

}
