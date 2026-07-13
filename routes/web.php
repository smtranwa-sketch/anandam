<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\ServicesController;


Route::get("/", [HomePageController::class, "homePage"]);
Route::get('/about', [HomePageController::class, 'aboutUs'])->name("aboutUs");
Route::get('/virtual-office', [HomePageController::class, 'virtualOffice'])->name("virtualOffice");
Route::get('/company-formation', [HomePageController::class, 'companyFormation'])->name("companyFormation");
Route::get('/investment', [HomePageController::class, 'investment'])->name("investment");
Route::get('/business-management', [HomePageController::class, 'businessManagement'])->name("businessManagement");
Route::get('/exclusive-deals', [HomePageController::class, 'exclusiveDeals'])->name("exclusiveDeals");
Route::get('/business-value', [HomePageController::class, 'businessValue'])->name("businessValue");

Route::get('/project', [HomePageController::class, 'project'])->name("project");
Route::get('/portfolio-detail', [HomePageController::class, 'portfolioDetailPage'])->name("portfolioDetailPage");
Route::get('/blogs', [HomePageController::class, 'blogs'])->name("blogs");
Route::get('/blog-detail', [HomePageController::class, 'blogDetail'])->name("blogDetail");
Route::get('/contact-us', [HomePageController::class, 'contact'])->name("contact");
Route::get('/branding', [HomePageController::class, 'brandPage'])->name("brandPage");
Route::get('/solar-panel', [HomePageController::class, 'solarPanel'])->name("solarPanel");
Route::get('/hvac',[HomePageController::class, 'hvacPage'])->name("hvacPage");
Route::get('/heat-pump',[HomePageController::class, 'heatPump'])->name("heatPump");

Route::get('/service-detail', [HomePageController::class, 'serviceDetail'])->name("serviceDetail");

Route::get('/dashboard', function () {
    //return view("Dashboard.dashboard_home");
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get("/new-dashboard", [AdminController::class, "dashboard"])->name("new-dashboard");

    // Route::get("slider-admin", [SliderController::class, "slider"])->name("Slider");
    // Route::post("save-Slide", [SliderController::class, "saveSlide"])->name("saveSlide");
    // Route::post("slider-data", [SliderController::class, "sliderData"])->name("sliderData");

    // Route::get("team-admin", [TeamController::class, "team"])->name("team");
    // Route::post("team-Slide", [TeamController::class, "saveTeam"])->name("saveTeam");
    // Route::post("team-data", [TeamController::class, "teamData"])->name("teamData");

      Route::get("services-admin", [ServicesController::class, "services"])->name("services");
    Route::post("services-Slide", [ServicesController::class, "saveServices"])->name("saveServices");
    Route::post("services-data", [ServicesController::class, "servicesData"])->name("servicesData");

    //   Route::get("process-admin", [ProcessController::class, "process"])->name("process");
    // Route::post("process-Slide", [ProcessController::class, "saveProcess"])->name("saveProcess");
    // Route::post("process-data", [ProcessController::class, "processData"])->name("processData");

    // Route::get("testimonial-admin", [TestimonialController::class, "testimonial"])->name("testimonial");
    // Route::post("testimonial-Slide", [TestimonialController::class, "saveTestimonial"])->name("saveTestimonial");
    // Route::post("testimonial-data", [TestimonialController::class, "testimonialData"])->name("testimonialData");

    //     Route::get("internship-admin", [InternshipController::class, "internship"])->name("internship");
    // Route::post("internship-Slide", [InternshipController::class, "saveInternship"])->name("saveInternship");
    // Route::post("internship-data", [InternshipController::class, "internshipData"])->name("internshipData");

    Route::get("blogs-admin", [BlogController::class, "blogs"])->name("Blogs");
    Route::post("save-Blogs", [BlogController::class, "saveBlogs"])->name("saveBlogs");
    Route::post("blogs-data", [BlogController::class, "blogsData"])->name("blogsData");
});


require __DIR__ . '/auth.php';

Route::get("login", [AdminController::class, "Login"])->name("login");
Route::post("AdminUserLogin", [AdminController::class, "AdminLoginUser"])->name("AdminLogin");
Route::get("getmenu-items", [HomePageController::class, "getMenu"]);
//pages






