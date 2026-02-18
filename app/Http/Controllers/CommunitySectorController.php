<?php

namespace App\Http\Controllers;

use App\aboutUs;
use App\News;
use App\Page;
use App\PageSideMenu;
use App\service;
use App\testimonial;

class CommunitySectorController extends Controller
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
        return view('CESectors.index', [
            'about' => $this->about->find(4),
            'news' => $this->news->getHomeNews(4)->get(),
            'services' => $this->service->getHomeService(4),
            'leader' => $this->leader->where('type', 4)->first(),
        ]);
    }

    public function services()
    {
        return view('CESectors.services', [
            'services' => $this->service->getServices(4),
        ]);
    }

    public function news()
    {
        return view('CESectors.news', [
            'news' => $this->news->getNews(4),
        ]);
    }

    public function newsDetails(int $id, string $slug)
    {
        return view('CESectors.news-details', [
            'news' => $this->news->getNewsById($id, 4),
            'latestNews' => $this->news->getHomeNews(4)->where('id', '<>', $id)->get(),
        ]);
    }

    public function page(Page $page, $id, $slug = null)
    {
        $page = $page->getActivePage($id, 4);
        if (!$page) {
            abort(404);
        }

        if ($page->template == 0) {
            $view = "CESectors.page";
        } else {
            $view = "CESectors.pageTemplate";
        }

        return view($view, [
            'page' => $page,
            'sideMenu' => $this->sideMenu->getPageSideMenu($id),
        ]);
    }
}
