<?php

namespace App\Http\Controllers;

use App\aboutUs;
use App\News;
use App\Page;
use App\PageSideMenu;
use App\service;
use App\testimonial;

class PostgraduateAffairsController extends Controller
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
        return view('postgraduateSectors.index', [
            'about' => $this->about->find(3),
            'news' => $this->news->getHomeNews(3)->get(),
            'services' => $this->service->getHomeService(3),
            'leader' => $this->leader->where('type', 3)->first(),
        ]);
    }

    public function services()
    {
        return view('postgraduateSectors.services', [
            'services' => $this->service->getServices(3),
        ]);
    }

    public function news()
    {
        return view('postgraduateSectors.news', [
            'news' => $this->news->getNews(3),
        ]);
    }

    public function newsDetails(int $id, string $slug)
    {
        return view('postgraduateSectors.news-details', [
            'news' => $this->news->getNewsById($id, 3),
            'latestNews' => $this->news->getHomeNews(3)->where('id', '<>', $id)->get(),
        ]);
    }

    public function page(Page $page, $id, $slug = null)
    {
        $page = $page->getActivePage($id, 3);
        if (!$page) {
            abort(404);
        }

        if ($page->template == 0) {
            $view = "postgraduateSectors.page";
        } else {
            $view = "postgraduateSectors.pageTemplate";
        }

        return view($view, [
            'page' => $page,
            'sideMenu' => $this->sideMenu->getPageSideMenu($id),
        ]);
    }
}
