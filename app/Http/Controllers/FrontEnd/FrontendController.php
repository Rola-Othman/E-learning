<?php

namespace App\Http\Controllers\FrontEnd;

use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use App\Models\AboutUsSection;
use App\Models\BecomeInstructorSection;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Counter;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CustomPage;
use App\Models\Feature;
use App\Models\FeaturedInstructor;
use App\Models\Hero;
use App\Models\LatestCourseSection;
use App\Models\NewsLetter;
use App\Models\Testimonial;
use App\Models\VideoSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FrontendController extends Controller
{
    function index(): View
    {
        $hero = Hero::first();
        $feature = Feature::first();
        $about = AboutUsSection::first();
        //ويث كاونت لعرض عدد الدورات في كل فئة بناءا ع العلاقة بين الفئات والدورات
        $featuredCategries = CourseCategory::withCount(['subCategories as active_course_count' => function ($query) {
            $query->whereHas('courses', function ($query) {
                $query->where(['is_approved' => 'approved', 'status' => 'active']);
            });
        }])->where(['parent_id' => null, 'show_at_trending' => 1])->limit(12)->get();
        $latestCourses = LatestCourseSection::first();
        $becomeInstructor = BecomeInstructorSection::first();
        $video = VideoSection::first();
        $brands = Brand::where('status', 1)->get();
        $featuredInstructor = FeaturedInstructor::first();
        $featuredInstructorCourses = Course::whereIn('id', json_decode($featuredInstructor?->featured_courses ?? '[]'))->get();
        $testimonials = Testimonial::all();
        $blogs = Blog::where('status', 1)->latest()->limit(3)->get();
        return view('frontend.pages.home.index', compact(
            'hero',
            'feature',
            'featuredCategries',
            'about',
            'latestCourses',
            'becomeInstructor',
            'video',
            'brands',
            'featuredInstructor',
            'featuredInstructorCourses',
            'testimonials',
            'blogs'
        ));
    } // عرض الهوم بيج

    /**
     * اشتراك في النشرة البريدية
     * Subscribe to newsletter
     * @param Request $request
     * @return Response
     */
    function subscribe(Request $request): Response
    {
        $request->validate(
            [
                'email' => ['required', 'email', 'unique:news_letters,email']
            ],
            [
                'email.required' => 'Please enter your email address',
                'email.email' => 'Please enter a valid email address',
                'email.unique' => 'You are already subscribed to our newsletter'
            ]
        );

        $newsLetter = new NewsLetter();
        $newsLetter->email = $request->email;
        $newsLetter->save();
        return response(['status' => 'success', 'message' => 'successfully subsribed']); // 'you are subsribed successfully to our newsletter'
    }

    function about(): View
    {
        $about = AboutUsSection::first();
        $counter = Counter::first();
        $testimonials = Testimonial::all();
            $blogs = Blog::where('status', 1)->latest()->limit(8)->get();
        return view('frontend.pages.about', compact('about', 'counter', 'testimonials', 'blogs'));
    }

    function customPage(string $slug) : View {
        $page = CustomPage::where('slug', $slug)->where('status', 1)->firstOrFail();
        return view('frontend.pages.custome-page', compact('page'));
    }
}
