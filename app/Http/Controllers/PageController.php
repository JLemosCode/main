<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\View\View;

class PageController extends Controller
{
    private const PAGES = [
        'about' => ['sobre', 'Sobre'],
        'contact' => ['contato', 'Contato'],
        'terms' => ['termos', 'Termos de uso'],
        'privacy' => ['privacidade', 'Política de privacidade'],
    ];

    public function about(): View { return $this->show('about'); }

    public function contact(): View { return $this->show('contact'); }

    public function terms(): View { return $this->show('terms'); }

    public function privacy(): View { return $this->show('privacy'); }

    private function show(string $key): View
    {
        [, $title] = self::PAGES[$key];

        return view('pages.'.$key, ['profile' => Profile::current(), 'pageTitle' => $title]);
    }
}
