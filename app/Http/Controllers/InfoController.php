<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function termsOfUse()
    {
        return view("info.terms_of_use", [
            "seoData" => Seo::metaTags(
                title: __('Terms of Use') . ' - LearnEnglish Audio',
                description: __('Read the terms and conditions for using LearnEnglish Audio, listening to stories and podcasts, and practicing English conversations.'),
                type: "website",
            )
        ]);
    }

    public function privacyPolicy()
    {
        return view("info.privacy_policy", [
            "seoData" => Seo::metaTags(
                title: __('Privacy Policy') . ' - LearnEnglish Audio',
                description: __('Learn how LearnEnglish Audio values and protects your privacy, personal information, and learning preferences.'),
                type: "website",
            )
        ]);
    }

    public function contactUs()
    {
        return view("info.contact_us", [
            "seoData" => Seo::metaTags(
                title: __('Contact Us') . ' - LearnEnglish Audio',
                description: __('Have questions, feedback, or need help with learning English? Get in touch with the LearnEnglish Audio team.'),
                type: "website",
            )
        ]);
    }

    public function handleContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|min:10|max:3000',
        ]);

        // Flash friendly feedback to learner
        return back()->with('success', __('Thank you for reaching out! We received your message and will reply as soon as possible.'));
    }
}
