<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class NavLink extends Component
{
    public function __construct(public string $href, public bool $active = false)
    {
    }

    public function render(): View
    {
        return view('components.nav-link');
    }
}
