<?php

namespace App\Http\Livewire;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Welcome extends Component
{
    public function render(): View
    {
        $loginLogo = Cache::rememberForever('loginLogo', function () {
            return Setting::where('key', 'loginLogo')->value('value');
        });

        return view('livewire.welcome', [
            'loginLogo' => $loginLogo,
        ]);
    }
}
