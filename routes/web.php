<?php

use App\Http\Controllers\CartsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DiscuntCodeController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\RolePermisionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\permision;
use App\Models\role_permision;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\SearchController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\product;
use App\Models\User;
use App\Models\role_user;

Route::get('/permision',function(){
    for ($i=1; $i <46 ; $i++) { 
        role_permision::create([
            'role_id'=>3,
            'permision_id'=>$i,
        ]);
    }
});
Route::get('/test', function(){
    // Schema::table('packages', function (Blueprint $table) {
    //     $table->string('title')->nullable()->after('id');
    // });
    // Schema::table('carts', function (Blueprint $table) {
    //     $table->integer('product_variety_id')->nullable()->after('product_id');
    // });
    Schema::table('products', function(Blueprint $table){
        $table->dropColumn('brand');
        $table->integer('brand_id')->nullable()->after('description');
    });
    Schema::table('products', function(Blueprint $table){
        $table->dropColumn('publication');
        $table->integer('publication_id')->nullable()->after('description');
    });
});
Route::get('fttest', function(){
    Schema::table('products', function(Blueprint $table){
        $table->integer('user_id')->nullable()->after('writer');
    });
    Schema::table('carts', function (Blueprint $table) {
        $table->unsignedBigInteger('original_unit_price')->default(0);
        $table->unsignedBigInteger('final_unit_price')->default(0);
    });
});

Route::get('/', [SettingController::class, 'home'])->name('home');

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::get('/signup', [UserController::class, "create"])->name('signup');
Route::post('/check', [UserController::class, "checkAuth"])->name('checkAuth');
Route::get('/logout', [UserController::class, "logout"])->name('logout');

Route::get('/checkout', [CartsController::class, 'checkout'])->name('checkout');

Route::group([
    'prefix' => 'users',
    'controller' => UserController::class,
    'as' => 'user.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::post("/store", "store")->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::post("/check", "check")->name('check')->withoutMiddleware([AuthMiddleware::class]);
    Route::get("/logout", "logout")->name('logout');
    Route::get("/", "index")->name('list')->middleware(AdminMiddleware::class . ':list_user');
    Route::get("/panel/{user}", "panel")->name('panel');
    Route::get('/profile/{user?}', 'profile')->name('profile');
    Route::get('/adminUserCreate', 'adminUserCreate')->name('adminUserCreate')->middleware(AdminMiddleware::class . ':create_user');
    Route::post('/adminUserStore', 'adminUserStore')->name('adminUserStore')->middleware(AdminMiddleware::class . ':create_user');
    Route::get('/show/{user}', 'show')->name('show')->middleware(AdminMiddleware::class . ':show_user');
    Route::get("/edit/{user}", "edit")->name('edit')->middleware(AdminMiddleware::class . ':edit_user');
    Route::post("/update", "update")->name('update')->middleware(AdminMiddleware::class . ':edit_user');
    Route::get("/delete/{user}", "delete")->name('delete')->middleware(AdminMiddleware::class . ':delete_user');
    Route::get('/compelete', 'compelete_form')->name('compelete_form');
    Route::post('/save', 'save')->name('save');
    Route::get('/setting', 'setting')->name('setting');
    Route::post('/set', 'set')->name('set');
    route::post('/set_order', 'set_order')->name('set_order');
    Route::get('/create_user', 'create_user')->name('create_user');
    Route::post('/store_user', 'store_user')->name('store_user');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
});
Route::group([
    'prefix'=>'role',
    'as'=>'role.',
    'controller'=>RoleController::class,
    'middleware' => [AuthMiddleware::class]
],function(){
    Route::get('/create','create')->middleware(AdminMiddleware::class . ':create_role')->name('create');
    Route::post('/store','store')->middleware(AdminMiddleware::class . ':create_role')->name('store');
    Route::get('/list','list')->middleware(AdminMiddleware::class . ':list_role')->name('list');
    Route::post('/update','update')->middleware(AdminMiddleware::class . ':edit_role')->name('update');
    Route::get('/delete/{role}','delete')->middleware(AdminMiddleware::class . ':delete_role')->name('delete');
    Route::get('/getRole/{role}','getRole')->name('getRole')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/get/role/users/{role}','getUsers')->name('getUsers')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/get/role/permisions/{role}','getpermisions')->name('getpermisions')->withoutMiddleware([AuthMiddleware::class]);
});
// category routes
Route::group([
    'prefix' => 'category',
    'controller' => CategoryController::class,
    'as' => 'category.',
], function () {
    Route::get('/create', 'create')->name('create')->middleware(AdminMiddleware::class . ':create_category');
    Route::post('/store', 'store')->name('store')->middleware(AdminMiddleware::class . ':create_category');
    Route::get('/admin/list', 'adminIndex')->name('adminIndex')->middleware(AdminMiddleware::class . ':list_category');
    Route::post('/admin/show', 'adminShow')->name('adminShow')->middleware(AdminMiddleware::class . ':show_category');
    Route::post('/edit', 'edit')->name('edit')->middleware(AdminMiddleware::class . ':edit_category');
    Route::post('/update', 'update')->name('update')->middleware(AdminMiddleware::class . ':edit_category');
    Route::get('/delete/{id}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':delete_category');
    Route::get('/list', 'index')->withoutMiddleware(AdminMiddleware::class)->name('index');
    Route::get('/relatedProducts/{category}', 'relatedProducts')->withoutMiddleware(AdminMiddleware::class)->missing(function () {
        return to_route('missing');

    })->name('relatedProducts');
    Route::get('/show' , 'show')->name('show');
    Route::delete('/bulk-delete', 'bulkDelete')->name('bulkDelete');

    // Route::get('/show/{category}', 'show')->withoutMiddleware(AdminMiddleware::class)->missing(function () {
    //     return to_route('missing');
    // })->name('show');
    // Route::post('/showSubCategories', 'showSubCats')->withoutMiddleware(AdminMiddleware::class)->name('showSubCats');
    // Route::post('/admin/deleteAll', 'deleteAll')->name('deleteAll');
});


// product routes
Route::group([
    'prefix' => 'product',
    'controller' => ProductController::class,
    'as' => 'product.',
], function () {
    Route::get('/create', 'create')->name('create')->middleware(AdminMiddleware::class . ':create_product');
    Route::post('/store', 'store')->name('store')->middleware(AdminMiddleware::class . ':create_product');
    Route::get('/admin/list', 'adminIndex')->name('adminIndex')->middleware(AdminMiddleware::class . ':list_product');
    Route::post('/edit', 'edit')->name('edit')->middleware(AdminMiddleware::class . ':edit_product');
    Route::post('/update', 'update')->name('update')->middleware(AdminMiddleware::class . ':edit_product');
    Route::get('/delete/{id}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':delete_product');
    Route::get('/show/{product}', 'show')->withoutMiddleware(AdminMiddleware::class)->missing(function () {
        return to_route('missing');
    })->name('show');
    Route::get('/list', 'index')->withoutMiddleware(AdminMiddleware::class)->name('index');
    Route::post('/filterRelatedProducts', 'filter')->withoutMiddleware(AdminMiddleware::class)->name('filter');
    Route::post('/search', 'search')->withoutMiddleware(AdminMiddleware::class)->name('search');
    Route::post('/searchResult', 'searchResult')->withoutMiddleware(AdminMiddleware::class)->name('searchResult');
    // Route::get('/admin/show/{product}', 'adminShow')->missing(function () {
    //     return to_route('missing');
    // })->name('adminShow');
    Route::post('/admin/deleteAll', 'deleteAll')->name('deleteAll');
});

Route::group([
    'prefix'=>'setting',
    'controller'=>SettingController::class,
    'as'=>'setting.'

], function(){
    Route::get('/headerSettings', 'headerSettings')->name('headerSettings')->middleware(AdminMiddleware::class .':hero_header_setting');
    Route::post('/storeHeaderSetting', 'storeHeaderSetting')->name('storeHeaderSetting')->middleware(AdminMiddleware::class . ':hero_header_setting');
    Route::get('/bannerSettings', 'bannerSettings')->name('bannerSettings')->middleware(AdminMiddleware::class . ':banner_setting');
    Route::post('/storeBanners', 'storeBanners')->name('storeBanners')->middleware(AdminMiddleware::class . ':banner_setting');
    Route::get('/cardSettings', 'cardSettings')->name('cardSettings')->middleware(AdminMiddleware::class . ':card_setteng');
    Route::post('/cardStore', 'cardStore')->name('cardStore')->middleware(AdminMiddleware::class . ':card_setteng');
    Route::get('/serviceSettings', 'serviceSettings')->name('serviceSettings')->middleware(AdminMiddleware::class . ':servise_setting');
    Route::post('/serviceStore', 'serviceStore')->name('serviceStore')->middleware(AdminMiddleware::class . ':servise_setting');
    Route::get('/footerSettings', 'footerSettings')->name('footerSettings')->middleware(AdminMiddleware::class . ':footer_setting');
    Route::post('/footerStore', 'footerStore')->name('footerStore')->middleware(AdminMiddleware::class . ':footer_setting');
    Route::get('/packSetting', 'packSetting')->name('packSetting')->middleware(AdminMiddleware::class . ':package_setting');
    Route::post('/storePackSetting', 'storePackSetting')->name('storePackSetting')->middleware(AdminMiddleware::class . ':package_setting');
});

Route::group([
    'prefix'=>'search',
    'controller'=>SearchController::class,
    'as'=>'search.'
], function(){
    // Route::post('/', 'search')->name('search');
    Route::get('/', 'page')->name('page');
});

Route::group([
    'prefix'=>'cart',
    'controller'=>CartsController::class,
    'as'=>'cart.'
], function(){
    Route::get('/', 'list')->name('list');
});

// aboutUs
Route::group([
    'prefix' => 'aboutUs',
    'controller' => AboutUsController::class,
    'as' => 'aboutUs.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::get('/create_edit/{aboutUs?}', 'create_edit')->name('create_edit')->middleware(AdminMiddleware::class . ':aboutUs');
    Route::post('/updateOrcreate', 'updateOrcreate')->name('updateOrcreate')->middleware(AdminMiddleware::class . ':aboutUs');
    Route::get('/aboutUs', 'index')->name('list')->middleware(AdminMiddleware::class . ':aboutUs');
    Route::get('/delete/{aboutUs}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':aboutUs');
    Route::get('/clientList', 'clientList')->name('clientList')->withoutMiddleware([AuthMiddleware::class]);
});

///contactUs
Route::group([
    'prefix' => 'contactUs',
    'controller' => contactUsController::class,
    'as' => 'contactUs.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::get('/create', 'create')->name('create')->withoutMiddleware([AuthMiddleware::class]);
    Route::post('/store', 'store')->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/myMessage', 'myMessage')->name('myMessage');
    Route::get('/contactUs', 'index')->name('list')->middleware(AdminMiddleware::class . ':cuntactUs');
    Route::get('/single/{contactUs}', 'single')->name('single')->middleware(AdminMiddleware::class . ':cuntactUs');
    Route::get('/clientSingle/{contactUs}', 'clientSingle')->name('show');
    Route::get('/edit/{contactUs}', 'edit')->name('edit');
    Route::post('/update', 'update')->name('update');
    Route::get('/delete/{contactUs}', 'delete')->name('delete');
    Route::post('/deleteAll', 'deleteAll')->name('deleteAll');
});

Route::group([
    'prefix'=>'order',
    'controller'=>OrdersController::class,
    'middleware'=>AuthMiddleware::class,
    'as'=>'order.'
], function(){
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/index', 'index')->name('index');
    Route::get('/userOrders', 'userOrders')->name('userOrders');
});

Route::group([
    'prefix'=>'pack',
    'controller'=>PackController::class,
    'middleware'=>[AuthMiddleware::class],
    'as'=>'pack.'
], function(){
    Route::get('/create', 'create')->name('create')->middleware(AdminMiddleware::class . ':create_package');
    Route::Post('/store', 'store')->name('store')->middleware(AdminMiddleware::class . ':create_package');
    Route::get('/edit/{pack}', 'edit')->name('edit')->middleware(AdminMiddleware::class . ':edit_package');
    Route::post('/update/{pack}', 'update')->name('update')->middleware(AdminMiddleware::class . ':edit_package');
    Route::get('/delete/{pack}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':delete_package');
    Route::get('/', 'index')->name('index')->middleware(AdminMiddleware::class . ':list_package');
    Route::get('/list', 'list')->name('list')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/single/{pack}', 'single')->name('single')->withoutMiddleware([AuthMiddleware::class]);
});
Route::group([
    'prefix'=>'brand',
    'controller'=>BrandController::class,
    'middleware'=>[AuthMiddleware::class],
    'as'=>'brand.'
], function(){
    Route::get('/create', 'create')->name('create')->middleware(AdminMiddleware::class . ':create_brand');
    Route::Post('/store', 'store')->name('store')->middleware(AdminMiddleware::class . ':create_brand');
    Route::get('/list', 'list')->name('list')->middleware(AdminMiddleware::class . ':list_brand');
    Route::get('/edit/{brand}', 'edit')->name('edit')->middleware(AdminMiddleware::class . ':edit_brand');
    Route::post('/update/{brand}', 'update')->name('update')->middleware(AdminMiddleware::class . ':edit_brand');
    Route::get('/delete/{brand}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':delete_brand');
    Route::get('/single/{brand}', 'single')->name('single')->middleware(AdminMiddleware::class . ':show_brand');
});
Route::group([
    'prefix'=>'publication',
    'controller'=>PublicationController::class,
    'middleware'=>[AuthMiddleware::class],
    'as'=>'publication.'
], function(){
    Route::get('/create', 'create')->name('create')->middleware(AdminMiddleware::class . ':create_publication');
    Route::Post('/store', 'store')->name('store')->middleware(AdminMiddleware::class . ':create_publication');
    Route::get('/list', 'list')->name('list')->middleware(AdminMiddleware::class . ':list_publication');
    Route::get('/edit/{publication}', 'edit')->name('edit')->middleware(AdminMiddleware::class . ':edit_publication');
    Route::post('/update/{publication}', 'update')->name('update')->middleware(AdminMiddleware::class . ':edit_publication');
    Route::get('/delete/{publication}', 'delete')->name('delete')->middleware(AdminMiddleware::class . ':delete_publication');
    Route::get('/single/{publication}', 'single')->name('single')->middleware(AdminMiddleware::class . ':create_publication');
});
route::group([
    'prefix'=>'discuntCode',
    'as'=>'discuntCode.',
    'controller'=>DiscuntCodeController::class,
    'middleware'=>[AuthMiddleware::class],
],function(){
    Route::get('/create','create')->name('create');
    Route::post('/store','store')->name('store');
    Route::get('/list','list')->name('list');
    Route::get('/edit/{discuntCode}','edit')->name('edit');
    Route::post('/update/{discuntCode}','update')->name('update');
    Route::get('/delete/{discuntCode}','delete')->name('delete');
    Route::post('/checkCode','checkCode')->name('checkCode')->withoutMiddleware([AuthMiddleware::class]);
});

// ->middleware(AdminMiddleware::class . ':create_discuntCode')
// ->middleware(AdminMiddleware::class . ':create_discuntCode')
// ->middleware(AdminMiddleware::class . ':list_discuntCode')
// ->middleware(AdminMiddleware::class . ':edit_discuntCode')
// ->middleware(AdminMiddleware::class . ':edit_discuntCode')
// ->middleware(AdminMiddleware::class . ':delete_discuntCode')
