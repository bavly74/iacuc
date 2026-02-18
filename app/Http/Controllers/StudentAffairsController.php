<?php

namespace App\Http\Controllers;

use App\aboutUs;
use App\News;
use App\Page;
use App\PageSideMenu;
use App\service;
use App\testimonial;

class StudentAffairsController extends Controller
{

    private $about;

    private $news;

    private $service;

    private $leader;

    private $sideMenu;

    public function __construct(aboutUs $aboutUs, News $news, service $service, testimonial $testimonial, PageSideMenu $pageSideMenu)
    {
        $this->about = $aboutUs;

        $this->news = $news;

        $this->service = $service;

        $this->leader = $testimonial;

        $this->sideMenu = $pageSideMenu;
    }

    public function index()
    {
        return view('studentsSectors.index', [
            'about' => $this->about->find(2),
            'news' => $this->news->getHomeNews(2)->get(),
            'services' => $this->service->getHomeService(2),
            'leader' => $this->leader->where('type', 2)->first(),
        ]);
    }

    public function services()
    {
        return view('studentsSectors.services', [
            'services' => $this->service->getServices(2),
        ]);
    }

    public function news()
    {
        return view('studentsSectors.news', [
            'news' => $this->news->getNews(2),
        ]);
    }

    public function newsDetails(int $id, string $slug)
    {
        return view('studentsSectors.news-details', [
            'news' => $this->news->getNewsById($id, 2),
            'latestNews' => $this->news->getHomeNews(2)->where('id', '<>', $id)->get(),
        ]);
    }

    public function page(Page $page, $id, $slug = null)
    {
        $page = $page->getActivePage($id, 2);
        if (!$page) {
            abort(404);
        }

        if ($page->template == 0) {
            $view = "studentsSectors.page";
        } else {
            $view = "studentsSectors.pageTemplate";
        }

        return view($view, [
            'page' => $page,
            'sideMenu' => $this->sideMenu->getPageSideMenu($id),
        ]);
    }
}
