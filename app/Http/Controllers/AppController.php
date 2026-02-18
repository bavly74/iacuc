<?php

namespace App\Http\Controllers;

use App\aboutUs;
use App\Admission;
use App\announcement;
use App\Block;
use App\centerAndUnit;
use App\ContactUs;
use App\Event;
use App\Gallery;
use App\News;
use App\Page;
use App\PageSideMenu;
use App\service;
use App\Slider;
use App\statistics;
use App\testimonial;
use Illuminate\Http\Request;

class AppController extends Controller
{

    /**
     * @var \App\Slider
     */
    protected $slider;

    /**
     * @var \App\News
     */
    protected $news;

    /**
     * @var \App\Event
     */
    protected $event;

    /**
     * @var \App\aboutUs
     */
    protected $aboutUs;

    /**
     * @var \App\announcement
     */
    protected $announcements;

    /**
     * @var \App\Gallery
     */
    protected $gallery;

    protected $admission;

    protected $contactus;

    protected $centerAndUnit;

    protected $statistics;

    protected $testimonial;

    protected $service;

    protected $sideMenu;

    public function __construct(Slider $slider, News $news, Event $event, aboutUs $aboutUs, announcement $announcement, Gallery $gallery, Admission $admission, ContactUs $contactUs, centerAndUnit $centerAndUnit, statistics $statistics, testimonial $testimonial, service $service, PageSideMenu $pageSideMenu)
    {
        $this->slider = $slider;

        $this->news = $news;

        $this->event = $event;

        $this->aboutUs = $aboutUs;

        $this->announcements = $announcement;

        $this->gallery = $gallery;

        $this->admission = $admission;

        $this->contactus = $contactUs;

        $this->centerAndUnit = $centerAndUnit;

        $this->statistics = $statistics;

        $this->testimonial = $testimonial;

        $this->service = $service;

        $this->sideMenu = $pageSideMenu;

    }

    public function index()
    {
        return view('home', [
            'sliders' => $this->slider->getHomeSliders(),
            'news' => $this->news->getHomeNews()->get(),
            'events' => $this->event->getHomeEvents()->get(),
            'about' => $this->aboutUs->find(1),
            'announcements' => $this->announcements->getHomeAnnouncements()->get(),
            'stats' => $this->statistics->find(1),
            'testimonial' => $this->testimonial->get(),
            'centers' => $this->centerAndUnit->get(),
            'services' => $this->service->getHomeService(1),
            'block' => Block::where('type', 1)->where('published', 1)->first(),
            'banner' => Block::where('type', 2)->where('published', 1)->first(),
            'popUp' => Block::where('type' , 3)->where('published' , 1)->first()
        ]);
    }

    public function admission()
    {
        return view('admission', [
            'data' => $this->admission->getTabs(),
        ]);
    }

    public function admissionForm()
    {
        return view('admission-form');
    }

    public function events()
    {
        return view('events', [
            'events' => $this->event->getEvents(),
        ]);
    }

    public function event($id, $slug = null)
    {

        $event = $this->event->getEvent($id);

        if (!$event) {
            abort(404);
        }

        return view('event-details', [
            'event' => $event,
            'news' => $this->news->getLatestNews(1)->get(),
        ]);
    }

    public function news()
    {
        return view('news', [
            'news' => $this->news->getNews(1),
        ]);
    }

    public function newsDetails($id, $slug = null)
    {
        $news = $this->news->getNewsById($id, 1);

        if (!$news) {
            abort(404);
        }

        return view('news-details', [
            'news' => $news,
            'events' => $this->event->getLatestEvents()->get(),
        ]);
    }

    public function announcements()
    {
        return view('announcements', [
            'data' => $this->announcements->announcements(),
        ]);
    }

    public function announcement($id, $slug = null)
    {
        $announcement = $this->announcements->getAnnouncementById($id);
        if (!$announcement) {
            abort(404);
        }

        return view('announcement-details', [
            'announcement' => $announcement,
        ]);
    }

    public function page(Page $page, $id, $slug = null)
    {
        $page = $page->getActivePage($id, 1);
        if (!$page) {
            abort(404);
        }

        if ($page->template == 0) {
            $view = "page";
        } else {
            $view = "pageTemplate";
        }

        return view($view, [
            'page' => $page,
            'sideMenu' => $this->sideMenu->getPageSideMenu($id),
        ]);
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'mobile' => 'required|numeric',
            'global_affairs_program' => 'required|string',
            'international_business_program' => 'required|string',
            'message' => 'required',
        ]);

        $this->contactus->create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'global_program' => $request->global_affairs_program,
            'international_business_program' => $request->international_business_program,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Message Submitted Successfully');

    }
}
