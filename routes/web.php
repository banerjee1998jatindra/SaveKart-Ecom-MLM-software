<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\{
    Dashboard,
    RoleController,
    PermissionController,
    SystemUserController,
    CategoryController,
    ProductController,
    BrandController,
    SliderController,
    TestimonialController,
    OrderController,
    CouponController,
    ContactUsController,
    UsersController,
    FilterAttributeController,
    FilterAttributeValueController,
    CategoryFilterAttributeController,
    MembershipController,
    MemberController,
    MlmDashboardController,
    MlmSettingController,
    MlmReportController,
    PayoutsController,
    SupportTicketController
};

use App\Http\Controllers\Site\{
    HomeController,
    SiteContactUsController,
    SiteProductController,
    CartController,
    Checkout,
    UserDashboard,
    SearchController,
    ProductReviewController,
};

use App\Http\Controllers\UserDashboard\{
    DashboardController,
    MyTeamController,
    ReportController,
    UserProfileController,
    IncomeClaimController,
    RechargeController
};

use App\Http\Controllers\Auth\RegisteredUserController;

use App\Http\Controllers\LocationController;
Route::post('get-state-list',[LocationController::class,'get_state_list'])->name('get-state-list');
Route::post('get-city-list',[LocationController::class,'get_city_list'])->name('get-city-list');
Route::POST('/get-sponsor-name', [RegisteredUserController::class,'getSponsor'])->name('get.sponsor');

Route::post('/check-delivery', [SiteProductController::class, 'checkDelivery'])->name('check.delivery');


Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

Route::get('products',[SiteProductController::class,'index'])->name('product.all');
Route::get('product/details/{slug?}',[SiteProductController::class,'product_details'])->name('product.details');

Route::get('brands',[SiteProductController::class,'all_brands'])->name('brands.all');
Route::get('brands/{slug?}',[SiteProductController::class,'products_by_brands'])->name('brands.products');

Route::get('categories',[SiteProductController::class,'all_categories'])->name('categories.all');
Route::get('categories/{slug?}',[SiteProductController::class,'products_by_category'])->name('categories.products');

Route::get('/about', function () {
    return view('site.about');
})->name('about');

// Route::get('registration',[RegistrationController::class,'registration'])->name('registration');
// Route::post('registration',[RegistrationController::class,'register_user'])->name('register-user');

Route::get('contact',[SiteContactUsController::class,'index'])->name('contact');
Route::post('contact',[SiteContactUsController::class,'store'])->name('contact.store');

Route::post('verify-aadhaar',[SiteContactUsController::class,'verifyAadhaar'])->name('verify.aadhaar');
Route::post('verify-aadhaar-otp',[SiteContactUsController::class,'verifyAadhaarOtp'])->name('verify.aadhaar.otp');
Route::post('verify-pan',[SiteContactUsController::class,'verifyPan'])->name('verify.pan');
Route::post('verify-bank',[SiteContactUsController::class,'verifyBank'])->name('verify.bank');
Route::post('kyc-store',[SiteContactUsController::class,'kycStore'])->name('kyc.store');

Route::get('cart',[CartController::class, 'index'])->name('cart');
Route::post('/cart/add-to-cart', [CartController::class, 'add_to_cart'])->name('add-to-cart');
Route::get('/cart/count', [CartController::class, 'cartCount'])->name('cart.count');
Route::get('/wishlist/count', [CartController::class, 'wishlistCount'])->name('wishlist.count');
Route::get('/cart/products', [CartController::class, 'get_cart_products'])->name('cart.cart_products');
Route::get('/cart/total', [CartController::class, 'sum_cart_total'])->name('cart.total');
Route::patch('/cart/{id}', [CartController::class, 'updateCartQuantity'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'deleteCartItem'])->name('cart.delete');

Route::post('/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply.coupon');


Route::get('/wishlist',[CartController::class, 'wishlist_index'])->name('wishlist.index');
Route::post('/wishlist/add-to-wishlist', [CartController::class, 'add_to_wishlist'])->name('wishlist.add');
Route::get('/wishlist/{id}/delete-from-wishlist', [CartController::class, 'delete_from_wishlist'])->name('wishlist.delete');

Route::get('checkout',[Checkout::class, 'index'])->name('checkout')->middleware(['auth', 'verified']);
Route::post('checkout/process',[Checkout::class, 'process_checkout'])->name('checkout.process');
Route::post('/razorpay/callback', [Checkout::class, 'razorpay_callback'])->name('razorpay.callback');

Route::get('order/{order_number}/invoice',[Checkout::class, 'invoice'])->name('invoice')->middleware(['auth', 'verified']);
Route::get('order-tracking',[Checkout::class, 'order_tracking'])->name('order.tracking')->middleware(['auth', 'verified']);
Route::post('/order-tracking', [Checkout::class, 'trackOrder'])->name('order.track');

Route::post('/order/{id}/cancel', [Checkout::class, 'cancel'])->name('order.cancel');
Route::post('/order/{id}/return-request', [Checkout::class, 'returnRequest'])->name('order.return.request');



Route::middleware(['auth'])->group(function () {

    Route::controller(UserDashboard::class)->group(function () {
        Route::prefix('uprofile')->group(function () {
            Route::get('/','index')->name('user-profile');

            Route::get('/profile','user_profile')->name('user-dashboard.profile');
            Route::post('/profile','update_user_profile')->name('user-dashboard.profile.update');
            
            Route::get('/orders','user_orders')->name('user-dashboard.orders');
            Route::get('/orders/{id}/details','user_orders_details')->name('user-dashboard.orders.details');

            Route::get('/address','user_address')->name('user-dashboard.address');
            Route::post('/address/store','user_saveaddress')->name('user-dashboard.address.save');
            Route::get('/address/{id}/edit','edit_user_address')->name('user-dashboard.address.edit');
            Route::post('/address/update','user_update_address')->name('user-dashboard.address.update');
            Route::get('/address/{id}/delete','delete_address')->name('user-dashboard.address.delete');
            
        });
    });

    Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store']);

    Route::get('/get-membership', [SiteContactUsController::class, 'getMembership'])->name('get.membership');
    Route::post('/get-membership/select-product', [SiteContactUsController::class, 'selectProduct'])->name('get.membership.select_product');
    Route::post('/get-membership/shipping-address', [SiteContactUsController::class, 'shippingAddress'])->name('get.membership.shipping_address');
    Route::post('/get-membership/payment', [SiteContactUsController::class, 'processPayment'])->name('get.membership.payment');
    Route::post('/get-membership/razorpay/callback', [SiteContactUsController::class, 'razorpay_callback'])->name('get.membership.razorpay.callback');
    Route::post('/get-membership/get/free-product', [SiteContactUsController::class, 'get_free_product'])->name('get.membership.free.product');
    Route::post('/get-membership/sponsor/store', [SiteContactUsController::class, 'sponsor_store'])->name('get.membership.sponsor.store');
    Route::post('/get-membership/store/wallet', [SiteContactUsController::class, 'getMembershipStoreWallet'])->name('get.membership.store.wallet');
});


Route::middleware(['auth','user'])->group(function () {
    
    // User Dashboard For MLM
    Route::prefix('user-dashboard')->group(function () {
        Route::get('/',[DashboardController::class,'dashboard'])->name('user.dashboard');
        Route::get('/free-products',[DashboardController::class,'freeProducts'])->name('user.dashboard.free.products');
        
    });

    // My Team
    Route::prefix('my-team')->group(function(){
        Route::get('/tree',[MyTeamController::class,'tree'])->name('admin.membership.tree');
    });

    // User Dashboard For MLM
    Route::prefix('report')->group(function () {
        Route::get('/direct',[ReportController::class,'direct'])->name('user.report.direct');
        Route::get('/repurchase',[ReportController::class,'repurchase'])->name('user.report.repurchase');
        Route::get('/earning/from-plan',[ReportController::class,'earningFplan'])->name('user.report.earning.plan');
        Route::get('/my-claim',[ReportController::class,'myClaim'])->name('user.report.my.claim');
        Route::get('/recharge-history',[ReportController::class,'rechargeHistory'])->name('user.report.recharge.history');
        Route::get('/transaction-history',[ReportController::class,'transactionHistory'])->name('user.report.transaction.history');
        Route::get('/direct-wallet-transaction-history',[ReportController::class,'directWalletTransactionHistory'])->name('user.report.direct.wallet.transaction.history');
        
    });

    // Profile Update
    Route::prefix('profile')->group(function () {
        Route::get('/',[UserProfileController::class,'index'])->name('user.profile.index');
        Route::POST('/update',[UserProfileController::class,'profileUpdate'])->name('user.profile.update');
        Route::post('/update-address',[UserProfileController::class,'profileUpdateAddress'])->name('user.profile.update.address');
        Route::DELETE('/delete-address/{id}',[UserProfileController::class,'profileUDeleteAddress'])->name('user.profile.delete.address');
        Route::post('/update-password',[UserProfileController::class,'profileUpdatePassword'])->name('user.profile.update.password');
    });

    Route::prefix('claim')->group(function () {
        Route::get('/',[IncomeClaimController::class,'index'])->name('user.income.claim');
        Route::post('/submit',[IncomeClaimController::class,'claimSubmit'])->name('user.income.claim.submit');
    });

    // recharge
    Route::prefix('recharge')->group(function () {
        Route::get('/',[RechargeController::class,'index'])->name('user.recharge');
        Route::post('/submit',[RechargeController::class,'submit'])->name('user.recharge.submit');
    });

});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard',[Dashboard::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth','admin'])->group(function () {
    Route::prefix('admin')->group(function () {
    
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


        Route::controller(RoleController::class)->group(function () {
            Route::prefix('role')->group(function () {
                Route::get("/",'roles')->name('roles');
                Route::post("/create-role",'create_role')->name('role.create');
                Route::post("{roleId?}/update-role",'update_role')->name('role.update');
                Route::delete("/{roleId}/destroy-role",'destroy_role')->name('role.destroy');
                Route::get("/{roleId}/add-permission-to-role",'addPermissionToRole')->name('role.addPermissionToRole');
                Route::post("/{roleId}/give-permissions",'givePermissionToRole')->name('role.give-permissions');
            });
        });

        Route::controller(PermissionController::class)->group(function () {
            Route::prefix('permission')->group(function () {
                Route::get("/",'permission')->name('permission');
                Route::post("/create-permission",'create_permission')->name('permission.create');
                Route::post("{permissionId?}/update-permission",'update_permission')->name('permission.update');
                Route::delete("/{permissionId}/destroy-permission",'destroy_permission')->name('permission.destroy');
            });
        });

        Route::resource('category', CategoryController::class);
        Route::resource('brand', BrandController::class);

        Route::controller(ProductController::class)->group( function () {
            Route::prefix('product')->group( function () {
                Route::get('','index')->name('product.index');
                Route::post('get-products-by-category','get_products_by_category_id')->name('products.get-products-by-category');
                Route::post('update-product-stock','update_product_stock')->name('products.update-product-stock');
                Route::get('basic-info-create','basic_info_create')->name('products.basic-info-create');
                Route::post('basic-info-process','basic_info_process')->name('products.add-basic-info');

                Route::get('basic-info-edit/{id?}','basic_info_edit')->name('products.basic-info-edit');
                Route::post('basic-info-edit-process','basic_info_edit_process')->name('products.add-basic-edit-info');

                Route::get('price-edit/{id?}','price_edit')->name('products.price-edit');
                Route::post('price-edit-process','price_edit_process')->name('products.price-edit-process');

                Route::get('product-video-edit/{id?}','product_video_edit')->name('products.product-video-edit');
                Route::post('product-video-edit-process','product_video_edit_process')->name('products.product-video-edit-process');
                Route::get('product-video-delete-process/{id?}','product_video_delete_process')->name('products.product-video-delete-process');

                Route::get('specification-edit/{id?}','specification_edit')->name('products.specification-edit');
                Route::post('specification-edit-process','specification_edit_process')->name('products.specification-edit-process');
                Route::get('specification-delete-process/{id?}','specification_delete_process')->name('products.specification-delete-process');
                
                Route::get('inventory-edit/{id?}','inventory_edit')->name('products.inventory-edit');
                Route::post('inventory-edit-process','inventory_edit_process')->name('products.inventory-edit-process');
                
                Route::get('variation-edit/{id?}','variation_edit')->name('products.variation-edit');
                Route::post('variation-edit-process','variation_edit_process')->name('products.variation-edit-process');
                
                Route::get('product-images-edit/{id?}','product_images_edit')->name('products.product-images-edit');
                Route::post('product-gallery-save','productGalleryStore')->name('products.product-gallery-save');
                Route::post('get-product-temp-images','productTempImages')->name('products.get-product-temp-images');
                Route::post('delete-product-images','delete_product_media')->name('products.delete-product-images');
                Route::post('set-main-product-image','set_main_product_image')->name('products.set-main-product-image');
                Route::post('product-images-process','product_images_process')->name('products.product-images-process');

                Route::get('product-veriation-edit/{id?}','veriation_edit')->name('products.product-veriation-edit');
                Route::post('product-variations/store','storeVariation')->name('products.variation.store');
                Route::post('product-variation-options/store','storeVariationOption')->name('products.variation-option.store');

                Route::delete('destroy-variation/{id}','destroyVariation')->name('products.destroyVariation');
                Route::delete('destroy-variation-option/{id}','destroyVariationOption')->name('products.destroyVariationOption');

                Route::delete('delete/{id}','destroy')->name('products.delete');

                Route::get('hsn-code','hsn_code')->name('products.hsn.code');
                Route::get('hsn-code-create','hsn_code_create')->name('products.hsn.code.create');
                Route::get('hsn-code-edit/{id}','hsn_code_edit')->name('products.hsn.code.edit');
                Route::post('hsn-code-delete/{id}','hsn_code_delete')->name('products.hsn.code.delete');
                Route::post('hsn-code','hsn_code_create_update')->name('products.hsn.code.create.update');
            });
        });

        Route::resource('slider', SliderController::class);
        Route::resource('testimonial', TestimonialController::class);


        Route::resource('system-user', SystemUserController::class);

        Route::controller(UsersController::class)->group( function() {
            Route::prefix('web-user')->group( function(){
                Route::get('','index')->name('web-user.index');
                Route::delete('{id}/destroy','destroy')->name('web-user.destroy');
            });
        });

        Route::resource('coupon', CouponController::class);
        Route::prefix('support-ticket')->group( function(){
            Route::get('/',[SupportTicketController::class, 'index'])->name('support.ticket');
            Route::get('/view/{id}',[SupportTicketController::class, 'view'])->name('support.view');
            Route::post('/support-ticket/update-status', [SupportTicketController::class, 'updateStatus'])->name('support.ticket.update');
        });

        Route::controller(OrderController::class)->group( function() {
            Route::prefix('orders')->group( function(){
                Route::get('','index')->name('order.index');
                Route::get('{id}/details','show')->name('order.details');
                Route::post('update-order-status','update_order_status')->name('order.update-order-status');
                Route::post('update-payment-status','update_payment_status')->name('order.update-payment-status');
                Route::delete('{id}/destroy','destroy')->name('order.destroy');
            });
        });

        Route::resource('contact-us', ContactUsController::class);

        Route::resource('filter-attributes', FilterAttributeController::class);
    
        // Filter Attribute Values
        Route::controller(FilterAttributeValueController::class)->group( function() {
            Route::get('filter-attributes/{filter_attribute}/values', 'index')->name('filter-attribute-values.index');
            Route::post('filter-attributes/{filter_attribute}/values', 'store')->name('filter-attribute-values.store');
            Route::put('filter-attributes/{filter_attribute}/values/{value}', 'update')->name('filter-attribute-values.update');
            Route::delete('filter-attributes/{filter_attribute}/values/{value}', 'destroy')->name('filter-attribute-values.destroy');
        });
        // Category Filter Assignment
        Route::get('categories/{category}/filter-attributes', [CategoryFilterAttributeController::class,'edit'])->name('admin.categories.filter-attributes.edit');
        Route::put('categories/{category}/filter-attributes', [CategoryFilterAttributeController::class,'update'])->name('admin.categories.filter-attributes.update');

        // Route for membership
        Route::prefix('membership')->group(function(){
            Route::get('/',[MembershipController::class,'index'])->name('admin.membership.index');
            Route::get('/add',[MembershipController::class,'add'])->name('admin.membership.add');
            Route::post('/submit',[MembershipController::class,'submit'])->name('admin.membership.submit');
            Route::get('/edit/{id}',[MembershipController::class,'edit'])->name('admin.membership.edit');
            Route::POST('/update',[MembershipController::class,'update'])->name('admin.membership.update');
            Route::post('/delete',[MembershipController::class,'delete'])->name('admin.membership.delete');
        });


        // Route for Members
        Route::prefix('members')->group(function(){

            // user create
            Route::get('/',[MemberController::class,'members'])->name('admin.member.members');
            Route::get('/create',[MemberController::class,'membersCreate'])->name('admin.member.create');
            Route::POST('/store',[MemberController::class,'membersStore'])->name('admin.member.store');
            Route::POST('/get-sponsor-name', [MemberController::class,'getSponsor'])->name('admin.member.get.sponsor');
            Route::get('{id}/edit',[MemberController::class,'membersEdit'])->name('admin.member.edit');
            Route::POST('update',[MemberController::class,'membersUpdate'])->name('admin.member.update');
            Route::delete('{id}/destroy',[MemberController::class,'destroy'])->name('admin.member.members.destroy');

            // User Plan Create
            Route::get('/plans',[MemberController::class,'index'])->name('admin.member.index');
            Route::get('/{id}/plans-details',[MemberController::class,'planDetail'])->name('admin.member.plan.detail');
            Route::get('/{id}/invoice',[MemberController::class,'planInvoice'])->name('admin.member.plan.invoice');

            Route::get('/create-plan',[MemberController::class,'createMemberPlan'])->name('admin.member.create.plan');
            Route::POST('/store-plan',[MemberController::class,'StoreMemberPlan'])->name('admin.member.store.plan');

            Route::POST('/get-user-address',[MemberController::class,'getUserAddress'])->name('admin.member.get.user.address');
            Route::POST('/store-user-address',[MemberController::class,'storeUserAddress'])->name('admin.member.store.user.address');
            Route::POST('/get-membership-products',[MemberController::class,'getMembershipProducts'])->name('admin.member.get.products');
            Route::POST('/get-product-variation',[MemberController::class,'getProductVariation'])->name('admin.member.get.product.variation');

            // all user Tree View
            Route::get('/tree-view',[MemberController::class,'treeView'])->name('admin.member.tree.view');
            Route::POST('/search-members',[MemberController::class,'serchMembers'])->name('admin.member.search');

            // Change Status
            Route::get('wallet1-toggle/{id}', [MemberController::class, 'wallet1Toggle'])->name('admin.user.wallet1.toggle');
            Route::get('wallet2-toggle/{id}', [MemberController::class, 'wallet2Toggle'])->name('admin.user.wallet2.toggle');
            Route::get('recharge-toggle/{id}', [MemberController::class, 'rechargeToggle'])->name('admin.user.recharge.toggle');
        });

        // MLM Setting
        Route::prefix('mlm-setting')->group(function(){
            Route::get('/direct-bonus',[MlmSettingController::class,'directBonus'])->name('mlm.setting.direct.bonus');
            Route::get('/repurchase-bonus',[MlmSettingController::class,'repurchaseBonus'])->name('mlm.setting.repurchase.bonus');
            Route::POST('/store',[MlmSettingController::class,'store'])->name('mlm.setting.store');
        });

        // Report
        Route::prefix('mlm-report')->group(function(){
            Route::get('/direct',[MlmReportController::class,'direct'])->name('mlm.report.direct');
            Route::get('/view/{id}/{type}',[MlmReportController::class,'viewTransaction'])->name('mlm.report.view.transaction');
            Route::get('/repurchase',[MlmReportController::class,'repurchase'])->name('mlm.report.repurchase');
            Route::get('/payouts',[MlmReportController::class,'payouts'])->name('mlm.report.payouts');
            Route::get('/{id}/payouts-view',[MlmReportController::class,'payoutsView'])->name('mlm.report.payouts.view');


            Route::get('/member-claim',[MlmReportController::class,'memberClaim'])->name('mlm.report.member.claim');
            Route::get('/{id}/member-claim/view',[MlmReportController::class,'memberClaimView'])->name('mlm.report.member.claim.view');

            Route::get('/transactions',[MlmReportController::class,'transaction'])->name('mlm.report.transaction');
            Route::get('/mlm/report/transaction/view/{id}',[MlmReportController::class,'transactionView'])->name('mlm.report.transaction.view');

            Route::get('/direct-wallet-transactions',[MlmReportController::class,'directWalletTransaction'])->name('mlm.report.direct.wallet.transaction');
            Route::get('/mlm/report/direct-wallet-transaction/view/{id}',[MlmReportController::class,'directWalletTransactionView'])->name('mlm.report.direct.wallet.transaction.view');

        });

        // Report
        Route::prefix('payouts')->group(function(){
            Route::get('/',[PayoutsController::class,'index'])->name('admin.payouts.index');
            Route::post('/single', [PayoutsController::class, 'singlePay'])->name('admin.payout.singlePay');
            Route::post('/bulk', [PayoutsController::class, 'bulkPay'])->name('admin.payout.bulkPay');
            Route::get('/claim-request', [PayoutsController::class, 'claimRequest'])->name('admin.payout.claim.request');
            Route::post('/claim-request/submit', [PayoutsController::class, 'claimRequestSubmit'])->name('admin.payout.claim.request.submit');
            Route::post('/claim-request/rejected', [PayoutsController::class, 'claimRequestRejected'])->name('admin.payout.claim.request.rejected');

        });

        // MLM Dashboard
        Route::get('/mlm-dashboard',[MlmDashboardController::class,'index'])->name('mlm.dashboard');
    });

});

require __DIR__.'/auth.php';
