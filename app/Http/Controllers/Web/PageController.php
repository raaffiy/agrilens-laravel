<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\News;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function modules(): View
    {
        $modules = Module::query()->orderBy('id')->get();

        return view('pages.modules', [
            'tanaman' => $modules->where('category', 'Panduan Menanam')->values(),
            'pupuk' => $modules->where('category', 'Panduan Membuat Pupuk')->values(),
        ]);
    }

    public function moduleDetail(int $id): View
    {
        $module = Module::query()->with('user:id,name')->find($id);

        $relatedModules = $module
            ? Module::query()->where('id', '!=', $module->id)->orderBy('id')->limit(3)->get()
            : collect();

        return view('pages.module-detail', compact('module', 'relatedModules'));
    }

    public function news(): View
    {
        $newsList = News::query()
            ->orderByDesc('post_date')
            ->orderByDesc('id')
            ->get();

        return view('pages.news', compact('newsList'));
    }

    public function newsDetail(int $id): View
    {
        $news = News::query()->with('user:id,name')->find($id);

        $relatedNews = $news
            ? News::query()->where('id', '!=', $news->id)->orderByDesc('post_date')->limit(2)->get()
            : collect();

        return view('pages.news-detail', compact('news', 'relatedNews'));
    }

    public function quiz(): View
    {
        return view('pages.quiz');
    }

    public function forum(): View
    {
        return view('pages.forum');
    }

    public function lensAi(): View
    {
        return view('pages.lens-ai');
    }

    public function auth(): View
    {
        return view('pages.auth');
    }

    public function adminContent(): View
    {
        return view('admin.content');
    }

    public function adminProfile(): View
    {
        return view('admin.profile');
    }
}

