<?php

// app/Http/Controllers/LanguageController.php
namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function switchLanguage($language)
    {
        if (in_array($language, ['en', 'fr'])) {
            session(['app_locale' => $language]); // Store in session
        }

        return redirect()->back();
    }
}
