<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Api\Admin\CarController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Admin\BlogController;
use App\Http\Controllers\Api\Admin\ProdController;
use App\Http\Controllers\Api\TechnicianController;
use App\Http\Controllers\Api\Admin\OfferController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\WinchController;
use App\Http\Controllers\Vendors\VoucherController;
use App\Http\Controllers\Api\Admin\SilderController;
use App\Http\Controllers\Api\Vendors\AuthController;
use App\Http\Controllers\Api\Vendors\HomeController;
use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\User\OperationController;
use App\Http\Controllers\Api\Vendors\BranchController;
use App\Http\Controllers\Api\User\UserRequestController;
use App\Http\Controllers\Api\HomePage\HomepageController;
use App\Http\Controllers\Api\Vendor\OperationsController;
use App\Http\Controllers\Api\User\UpdateProfileController;
use App\Http\Controllers\Api\Google_Map\GoogleMapController;
use App\Http\Controllers\Api\Admin\MaintenanceCenterController;

// ================== Vendor Routes ==================
Route::prefix('vendor')->group(function () {
    // Vendor Authentication Routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('otp-forgot-password', [AuthController::class, 'otpForgotPassword']);
    Route::post('verify-phone', [AuthController::class, 'verifyPhone']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
    Route::post('resend-otp', [AuthController::class, 'resendOtp']);
    

    // Vendor Protected Routes (requires authentication)
    Route::middleware('auth:vendor')->group(function () {
        // Vendor Actions
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
        Route::post('update', [AuthController::class, 'update']);
        Route::delete('delete', [AuthController::class, 'destroy']);
        Route::post('update-status', [AuthController::class, 'updateVendorStatus']);
        Route::get('profile', [AuthController::class, 'showVendorProfile']);

        // Vendor Notifications
        Route::get('notafication', [HomeController::class, 'getVendorNotifications']);
        Route::delete('notafication/{id}', [HomeController::class, 'deleteVendorNotifications']);

        // Email & Phone Update
        Route::get('send-verify-email', [AuthController::class, 'sendOtpEmail']);
        Route::post('change-email', [AuthController::class, 'changeEmail']);
        Route::post('verify-change-email', [AuthController::class, 'verifyChangeEmail']);
        Route::post('verify-email', [AuthController::class, 'verifyEmail']);
        Route::post('change-phone', [AuthController::class, 'changePhoneUpdate']);
        Route::post('verify-phone-update', [AuthController::class, 'verifyPhoneUpdate']);

        // Branch Routes
        Route::get('make-main-breanch/{id}', [BranchController::class, 'makeMainBranch']);
        Route::apiResource('brances', BranchController::class);

        // Order Routes
        Route::apiResource('orders', OrderController::class);
        Route::put('/orders/{id}', [OrderController::class, 'update']);
        Route::post('/orders/offer', [OrderController::class, 'storeOfferOrder']);
        Route::post('/orders/cancel/{id}', [OrderController::class, 'cancelOrder']);

        // Offer Routes
        Route::get('/offers', [OfferController::class, 'index']);
        Route::get('/offers/{id}', [OfferController::class, 'show']);


        // Home Routes
        Route::get('home', [HomeController::class, 'index']);
        Route::get('dashboard', function () {
            return 'User Dashboard';
        });
        Route::get('vouchers', [VoucherController::class, 'index']);
        Route::post('search-voucher', [VoucherController::class, 'show']);
        Route::post('redeem-voucher', [VoucherController::class, 'redeem']);

        Route::post('scan-qr', [OperationsController::class, 'scanQrCode']);
        Route::get('wallet', [OperationsController::class, 'getWallet']);
        Route::get('transactions', [OperationsController::class, 'getTransactionHistory']);    
        
    });
});


// ================== User ==================

// ================== Blog Routes ==================
Route::apiResource('blogs', BlogController::class);

// ================== Slider Routes ==================
Route::get('slider', [SilderController::class, 'index']);

// ================== Winch Routes ==================
Route::post('winches', [WinchController::class, 'store']);

// ================== User Routes ==================
Route::prefix('user')->group(function () {
    // User Authentication Routes
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/logout', [UserController::class, 'logout']);
    Route::post('/forgot-password', [UserController::class, 'forgotPassword']);
    Route::post('/otp-forgot-password', [UserController::class, 'otpForgotPassword']);
    Route::post('/verify-phone', [UserController::class, 'otpCheck']);
    Route::post('/reset-password', [UserController::class, 'resetPassword']);
    Route::post('/resend-otp', [UserController::class, 'resendOtp']);
    Route::get('/points', [UserController::class, 'getUserPoints']);
	Route::get('/scanned-products', [OperationsController::class, 'getUserProducts']);
    // Email Update
    Route::post('change-email', [UserController::class, 'changeEmail']);
    Route::post('verify-change-email', [UserController::class, 'verifyChangeEmail']);
    Route::post('send-verify-email', [UserController::class, 'sendOtpEmail']);
    Route::post('verify-email', [UserController::class, 'verifyEmail']);
    
    //User requests
    Route::post('/user-requests', [UserRequestController::class, 'store']);
    Route::get('profile', [UserController::class, 'showUserProfile']);
    
    Route::get('/maintenance-centers', [MaintenanceCenterController::class, 'index']);
    Route::get('/maintenance-centers/{id}/time-slots', [MaintenanceCenterController::class, 'getTimeSlots']);
    
});
// ================== Update Profile Routes ==================
Route::prefix('update-profile')->group(function () {
    Route::prefix('user')->group(function () {
        // Profile Update Routes
        Route::post('/update', [UpdateProfileController::class, 'update']);
        Route::get('/sent-otp-email', [UpdateProfileController::class, 'sendOtpEmail']);
        Route::post('verifyEmail', [UpdateProfileController::class, 'verifyEmail']);
        Route::post('/changeEmail', [UpdateProfileController::class, 'changeEmail']);
        Route::post('/check-otp-update-email', [UpdateProfileController::class, 'checkUpdateEmail']);
        Route::post('/update-phone', [UpdateProfileController::class, 'updatePhone']);
        Route::post('/check-otp-update-phone', [UpdateProfileController::class, 'CheckOtpUpdate']);
        Route::post('/update-password', [UpdateProfileController::class, 'updatePassword']);
        Route::delete('/delete', [UpdateProfileController::class, 'destroy']);
    });
});
// ================== Favorite Routes ==================
Route::prefix('fav')->group(function () {
    Route::prefix('user')->group(function () {
        // Add and Remove Favorites
        Route::post('/favorites/{branchId}', [FavoriteController::class, 'addToFavorites']);
        Route::get('/favorites', [FavoriteController::class, 'getFavorites']);
    });
});
Route::post('qr-scan', [OperationController::class, 'qrSanc']);
Route::post('generate-voucher', [OperationController::class, 'generateVoucher']);
Route::get('user-voucher', [OperationController::class, 'index']);

// Blogs
Route::apiResource('blogs', BlogController::class);
Route::get('slider', [SilderController::class, 'index']);
Route::get('car', [CarController::class, 'index']);
Route::post('product/{page?}', [ProdController::class, 'index']);
Route::get('offers', [CategoryController::class, 'getProductsWithOffers']);

Route::get('category', [CategoryController::class, 'index']);
Route::apiResource('winches', WinchController::class);
Route::post('homePage', [HomepageController::class, 'Homepage']);
Route::post('nearby_branches', [HomepageController::class, 'getNearbyBranches']);
// ================== Additional Routes ==================
// Route::get('car', [CarController::class, 'index']);
// Route::get('product', [ProdController::class, 'index']);
// Route::get('category', [CategoryController::class, 'index']);
// Route::post('homePage', [HomepageController::class, 'Homepage']);
Route::get('getSetting', [HomepageController::class, 'getSettings']);
Route::post('searchBar', [HomepageController::class, 'searchServicesByName']);
Route::post('Search_location', [GoogleMapController::class, 'search']);

Route::group(['prefix' => 'technician'], function () {
    Route::post('login', [TechnicianController::class, 'login']);
    Route::post('register', [TechnicianController::class, 'register']);
    Route::post('qr-scan', [TechnicianController::class, 'scanQrCode']);
    Route::get('wallet', [TechnicianController::class, 'getWallet']);
    Route::get('transactions', [TechnicianController::class, 'getTransactionHistory']);
    Route::get('profile', [TechnicianController::class, 'profile']);
    Route::post('logout', [TechnicianController::class, 'logout']);
});
//test



Route::get('privacy', function () {
    try {
        $privacy = DB::table('privacy')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$privacy) {
            return response()->json([
                'status' => 404,
                'message' => 'No active privacy policy found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Privacy policy retrieved successfully',
            'data' => [
                'id' => $privacy->id,
                'title' => $privacy->title,
                'content' => $privacy->content,
                'version' => $privacy->version,
                'status' => $privacy->status,
                'created_at' => $privacy->created_at,
                'updated_at' => $privacy->updated_at,
            ],
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'An error occurred: ' . $e->getMessage(),
            'data' => null,
        ], 500);
    }
});
Route::get('help', function () {
    try {
        $help = DB::table('help')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$help) {
            return response()->json([
                'status' => 404,
                'message' => 'No active help guide found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Help guide retrieved successfully',
            'data' => [
                'id' => $help->id,
                'title' => $help->title,
                'content' => $help->content,
                'version' => $help->version,
                'status' => $help->status,
                'created_at' => $help->created_at,
                'updated_at' => $help->updated_at,
            ],
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'An error occurred: ' . $e->getMessage(),
            'data' => null,
        ], 500);
    }
});



Route::get('terms-conditions', function () {
    try {
        $htmlContent = '
        <h2>شروط وأحكام الضمان</h2>

        <h3>مدة الضمان:</h3>
        <ul>
            <li>تضمن شركه سيزر خلو هذا المنتج من عيوب الصناعة لمدة عام كامل من تاريخ الشراء.</li>
        </ul>

        <h3>نطاق الضمان:</h3>
        <ul>
            <li>يغطي هذا الضمان أي عيوب ناتجة عن خلل في مواد التصنيع أو عيوب في عملية الإنتاج.</li>
            <li>يقتصر الضمان على إصلاح أو استبدال المنتج أو أجزائه المعيبة فقط دون أي التزامات أخرى وفقًا لتقدير الشركة.</li>
        </ul>

        <h3>خدمات الضمان:</h3>
        <ul>
            <li>في حال ثبوت عيب الصناعة، يتم استبدال المنتج للعميل.</li>
            <li>قد يتم استبدال المنتج بمنتج مكافئ في حالة عدم توفر نفس الطراز.</li>
            <li>هذا الضمان يقتصر على المنتج فقط ولا يغطي أي تكاليف أخرى مثل أجور الفك والتركيب أو قطع الغيار الإضافية.</li>
            <li>لا تتحمل الشركة أي مسؤولية عن الأضرار المباشره او غير المباشرة أو التكاليف الإضافية التي قد تنتج عن تعطل المنتج.</li>
        </ul>

        <h3>بطلان الضمان:</h3>
        <ul>
            <li>يغطي الضمان عيوب التصنيع أو الانتاج فقط، ولا يشمل الأعطال الناتجة عن:
                <ul>
                    <li>التركيب الخاطئ، سوء الاستخدام، الإهمال أو التعديل غير المصرح به.</li>
                    <li>الحوادث أو التلف البيئي (مثل التعرض للمواد الكيميائية أو الظروف الجوية القاسية والفيضانات والكوارث الطبيعيه).</li>
                    <li>الاستخدام في سباقات السيارات أو تحميل المركبة بأوزان تتجاوز الحد المسموح به أو استخدام المركبه في الطرق الوعره والغير ممهده.</li>
                    <li>استخدام المركبة في غير الغرض المحدد من قبل الشركه المصنعه لها.</li>
                </ul>
            </li>
            <li>يبطل الضمان في الحالات التالية:
                <ul>
                    <li>عدم تسجيل المنتج في تطبيق سيزر للهاتف المحمول.</li>
                    <li>التلاعب بالرقم التسلسلي أو محاولة إصلاح المنتج من قِبَل جهة غير معتمدة.</li>
                    <li>أي محاولة لإصلاح المنتج دون الرجوع الى الشركة.</li>
                    <li>عدم اثبات تاريخ الشراء وعدم وجود ختم البائع على كلا من وثيقة إثبات الشراء وشهادة الضمان.</li>
                </ul>
            </li>
        </ul>

        <h3>إجراءات المطالبة بالضمان:</h3>
        <ul>
            <li>لسريان الضمان يجب على العميل أولاً تسجيل ضمان المنتج من خلال تطبيق سيزر للهاتف المحمول وذلك في خلال مده لا تتعدى 30 يوماً من تاريخ الشراء وإلا اعتبر الضمان لاغي.</li>
            <li>عند مواجهة مشكلة او خلل ناتج عن عيوب الصناعة يجب على العميل إخطار الشركة عبر تطبيق سيزر للهاتف المحمول، مع إرفاق نسخة من شهادة الضمان + وثيقة إثبات الشراء الأصلية + صور او فيديو توضح العيب.</li>
            <li>يتم احضار المنتج المعيب إلى البائع مع شهادة الضمان وإيصال الشراء.</li>
            <li>يتم فحص المنتج وموافاة العميل بنتائج الفحص بعد مراجعة المنتج من قبل الادارة الهندسية وذلك في خلال 5 ايام عمل وبحد أقصى 15 يوم عمل.</li>
        </ul>
        ';

        return response()->json([
            'status' => 200,
            'message' => 'Warranty terms retrieved successfully',
            'data' => [
                'title' => 'شروط وأحكام الضمان',
                'content' => $htmlContent,
            ],
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'An error occurred: ' . $e->getMessage(),
            'data' => null,
        ]);
    }
});
