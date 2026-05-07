<?php

use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FormTemplateController;
use App\Http\Controllers\FormFieldController;
use App\Http\Controllers\PlanExtraFieldController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    $reviews = \App\Models\CustomerReview::all()->map(function ($review) {
        if ($review->photo) {
            $review->photo = asset('storage/' . $review->photo);
        }
        return $review;
    });
    $rewards = \App\Models\Reward::all()->map(function ($reward) {
        if ($reward->photo) {
            $reward->photo = asset('storage/' . $reward->photo);
        }
        return $reward;
    });
    return inertia('Welcome', [
        'canRegister' => \Laravel\Fortify\Features::enabled(\Laravel\Fortify\Features::registration()),
        'customer_reviews' => $reviews,
        'rewards' => $rewards,
    ]);
})->name('home');

Route::get('about', function () {
    $rewards = \App\Models\Reward::all()->map(function ($reward) {
        if ($reward->photo) {
            $reward->photo = asset('storage/' . $reward->photo);
        }
        return $reward;
    });
    return inertia('About', [
        'canRegister' => \Laravel\Fortify\Features::enabled(\Laravel\Fortify\Features::registration()),
        'rewards' => $rewards,
    ]);
})->name('about');
Route::inertia('all-products', 'Products', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('all-products');

Route::inertia('services', 'Services', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('services');

Route::get('news', [NewsController::class, 'index'])->name('news');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('gallery', [GalleryController::class, 'index'])->name('gallery');

Route::inertia('contact', 'Contact', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('contact');

Route::get('product/health', function() {
    return inertia('Products/Health');
})->name('product.health');
Route::get('product/{solutionSlug}', [ProductController::class, 'show'])->name('product.show');

// Backend
Route::post('quote-request', [QuoteRequestController::class, 'store'])->name('quote-request.store');

Route::inertia('consultation', 'Consultation')->name('consultation');
Route::post('contact', [ContactInquiryController::class, 'store'])->name('contact.store');
Route::post('consultation', [ConsultationController::class, 'store'])->name('consultation.store');
Route::get('reviews', [ReviewController::class, 'list'])->name('reviews');
Route::get('rewards', [RewardController::class, 'list'])->name('rewards');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Admin/Dashboard')->name('dashboard');
    Route::get('admin/quote-requests', [QuoteRequestController::class, 'index'])->name('admin.quote_requests');
    Route::get('admin/consultations', [ConsultationController::class, 'index'])->name('admin.consultations');
    Route::get('admin/contact-inquiries', [ContactInquiryController::class, 'index'])->name('admin.contact_inquiries');

    // Solutions
    Route::get('admin/solutions', [SolutionController::class, 'index'])->name('admin.solutions');
    Route::post('admin/solutions', [SolutionController::class, 'store'])->name('admin.solutions.store');
    Route::put('admin/solutions/{solution}', [SolutionController::class, 'update'])->name('admin.solutions.update');
    Route::delete('admin/solutions/{solution}', [SolutionController::class, 'destroy'])->name('admin.solutions.destroy');

    // Plans
    Route::get('admin/plans', [PlanController::class, 'index'])->name('admin.plans');
    Route::post('admin/plans', [PlanController::class, 'store'])->name('admin.plans.store');
    Route::put('admin/plans/{plan}', [PlanController::class, 'update'])->name('admin.plans.update');
    Route::delete('admin/plans/{plan}', [PlanController::class, 'destroy'])->name('admin.plans.destroy');
    Route::post('admin/plans/bulk-delete', [PlanController::class, 'bulkDelete'])->name('admin.plans.bulk_delete');
    Route::post('admin/plans/bulk-update-template', [PlanController::class, 'bulkUpdateTemplate'])->name('admin.plans.bulk_update_template');
    Route::post('admin/plans/bulk-add-extra-fields', [PlanController::class, 'bulkAddExtraFields'])->name('admin.plans.bulk_add_extra_fields');
    Route::post('admin/plans/bulk-delete-extra-fields', [PlanController::class, 'bulkDeleteExtraFields'])->name('admin.plans.bulk_delete_extra_fields');
    Route::post('admin/plans/get-common-extra-fields', [PlanController::class, 'getCommonExtraFields'])->name('admin.plans.get_common_extra_fields');
    Route::post('admin/plans/bulk-update-extra-field', [PlanController::class, 'bulkUpdateExtraField'])->name('admin.plans.bulk_update_extra_field');
    Route::post('admin/plans/bulk-remove-extra-field', [PlanController::class, 'bulkRemoveExtraField'])->name('admin.plans.bulk_remove_extra_field');

    // Form Templates
    Route::get('admin/form-templates', [FormTemplateController::class, 'index'])->name('admin.form_templates');
    Route::post('admin/form-templates', [FormTemplateController::class, 'store'])->name('admin.form_templates.store');
    Route::put('admin/form-templates/{formTemplate}', [FormTemplateController::class, 'update'])->name('admin.form_templates.update');
    Route::delete('admin/form-templates/{formTemplate}', [FormTemplateController::class, 'destroy'])->name('admin.form_templates.destroy');

    // Form Fields
    Route::post('admin/form-templates/{formTemplate}/fields/reorder', [FormFieldController::class, 'reorder'])->name('admin.form_fields.reorder');
    Route::get('admin/form-templates/{formTemplate}/fields', [FormTemplateController::class, 'fields'])->name('admin.form_templates.fields');
    Route::post('admin/form-templates/{formTemplate}/fields', [FormFieldController::class, 'store'])->name('admin.form_fields.store');
    Route::put('admin/form-fields/{formField}', [FormFieldController::class, 'update'])->name('admin.form_fields.update');
    Route::delete('admin/form-fields/{formField}', [FormFieldController::class, 'destroy'])->name('admin.form_fields.destroy');

    // Plan Extra Fields
    Route::get('admin/plans/{plan}/extra-fields', [PlanController::class, 'extraFields'])->name('admin.plans.extra_fields');
    Route::post('admin/plans/{plan}/extra-fields', [PlanExtraFieldController::class, 'store'])->name('admin.plan_extra_fields.store');
    Route::put('admin/plan-extra-fields/{extraField}', [PlanExtraFieldController::class, 'update'])->name('admin.plan_extra_fields.update');
    Route::delete('admin/plan-extra-fields/{extraField}', [PlanExtraFieldController::class, 'destroy'])->name('admin.plan_extra_fields.destroy');

    // News
    Route::get('admin/news', [AdminNewsController::class, 'index'])->name('admin.news');
    Route::post('admin/news', [AdminNewsController::class, 'store'])->name('admin.news.store');
    Route::post('admin/news/upload-image', [AdminNewsController::class, 'uploadImage'])->name('admin.news.upload_image');
    Route::post('admin/news/{news}', [AdminNewsController::class, 'update'])->name('admin.news.update');
    Route::delete('admin/news/{news}', [AdminNewsController::class, 'destroy'])->name('admin.news.destroy');

    // Gallery
    Route::get('admin/gallery', [AdminGalleryController::class, 'index'])->name('admin.gallery');
    Route::post('admin/gallery', [AdminGalleryController::class, 'store'])->name('admin.gallery.store');
    Route::post('admin/gallery/{gallery}', [AdminGalleryController::class, 'update'])->name('admin.gallery.update');
    Route::delete('admin/gallery/{gallery}', [AdminGalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    // Customer Reviews
    Route::get('admin/customer-reviews', [CustomerReviewController::class, 'index'])->name('admin.customer_reviews');
    Route::post('admin/customer-reviews', [CustomerReviewController::class, 'store'])->name('customer-reviews.store');
    Route::post('admin/customer-reviews/{customerReview}', [CustomerReviewController::class, 'update'])->name('customer-reviews.update');
    Route::delete('admin/customer-reviews/{customerReview}', [CustomerReviewController::class, 'destroy'])->name('customer-reviews.destroy');

    // Rewards
    Route::get('admin/rewards', [RewardController::class, 'index'])->name('admin.rewards');
    Route::post('admin/rewards', [RewardController::class, 'store'])->name('admin.rewards.store');
    Route::post('admin/rewards/{reward}', [RewardController::class, 'update'])->name('admin.rewards.update');
    Route::delete('admin/rewards/{reward}', [RewardController::class, 'destroy'])->name('admin.rewards.destroy');
});

require __DIR__.'/settings.php';
