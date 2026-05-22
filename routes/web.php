<?php
declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\AjaxController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\CompareController;
use App\Controllers\HomeController;
use App\Controllers\PcBuildController;
use App\Controllers\ProductController;
use App\Controllers\ReviewController;
use App\Controllers\WishlistController;
use App\Controllers\WarrantyController;
use App\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Controllers\Admin\ContentController as AdminContentController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Controllers\Admin\PlaceholderController as AdminPlaceholderController;
use App\Controllers\Admin\ProductDynamicController as AdminProductDynamicController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\ReviewController as AdminReviewController;
use App\Controllers\Admin\ReportController as AdminReportController;
use App\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Controllers\Admin\WarrantyController as AdminWarrantyController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/contact', [HomeController::class, 'contact']);
$router->post('/contact', [HomeController::class, 'storeContact']);
$router->get('/news', [HomeController::class, 'news']);

$router->get('/products', [ProductController::class, 'index']);
$router->get('/product', [ProductController::class, 'show']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);

$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'store']);
$router->post('/checkout/voucher', [CheckoutController::class, 'voucher']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'store']);
$router->get('/forgot-password', [AuthController::class, 'forgot']);
$router->post('/forgot-password', [AuthController::class, 'sendReset']);
$router->get('/reset-password', [AuthController::class, 'reset']);
$router->post('/reset-password', [AuthController::class, 'updatePassword']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/account/orders', [AccountController::class, 'orders']);
$router->get('/account/orders/show', [AccountController::class, 'showOrder']);
$router->post('/account/orders/cancel', [AccountController::class, 'cancelOrder']);
$router->get('/account/profile', [AccountController::class, 'profile']);
$router->post('/account/profile', [AccountController::class, 'updateProfile']);
$router->post('/account/change-password', [AccountController::class, 'changePassword']);
$router->get('/account/wishlist', [WishlistController::class, 'index']);
$router->post('/wishlist/toggle', [WishlistController::class, 'toggle']);
$router->post('/reviews/store', [ReviewController::class, 'store']);
$router->get('/ajax/search', [AjaxController::class, 'search']);
$router->get('/warranty', [WarrantyController::class, 'lookup']);
$router->get('/compare', [CompareController::class, 'index']);
$router->get('/build-pc', [PcBuildController::class, 'index']);
$router->post('/build-pc/save', [PcBuildController::class, 'save']);

$router->get('/admin', [DashboardController::class, 'index']);
$router->get('/admin/products', [AdminProductController::class, 'index']);
$router->get('/admin/products/create', [AdminProductController::class, 'create']);
$router->post('/admin/products/store', [AdminProductController::class, 'store']);
$router->get('/admin/products/edit', [AdminProductController::class, 'edit']);
$router->post('/admin/products/update', [AdminProductController::class, 'update']);
$router->post('/admin/products/delete', [AdminProductController::class, 'delete']);
$router->get('/admin/product-dynamic', [AdminProductDynamicController::class, 'index']);
$router->post('/admin/product-dynamic/spec/store', [AdminProductDynamicController::class, 'storeSpec']);
$router->post('/admin/product-dynamic/spec/delete', [AdminProductDynamicController::class, 'deleteSpec']);
$router->post('/admin/product-dynamic/image/upload', [AdminProductDynamicController::class, 'uploadImage']);
$router->post('/admin/product-dynamic/image/primary', [AdminProductDynamicController::class, 'primaryImage']);
$router->post('/admin/product-dynamic/image/delete', [AdminProductDynamicController::class, 'deleteImage']);
$router->post('/admin/product-dynamic/option-group/store', [AdminProductDynamicController::class, 'storeOptionGroup']);
$router->post('/admin/product-dynamic/option-group/delete', [AdminProductDynamicController::class, 'deleteOptionGroup']);
$router->post('/admin/product-dynamic/option-value/store', [AdminProductDynamicController::class, 'storeOptionValue']);
$router->post('/admin/product-dynamic/option-value/delete', [AdminProductDynamicController::class, 'deleteOptionValue']);
$router->post('/admin/product-dynamic/badge/assign', [AdminProductDynamicController::class, 'assignBadge']);
$router->post('/admin/product-dynamic/badge/remove', [AdminProductDynamicController::class, 'removeBadge']);

$router->get('/admin/categories', [AdminCategoryController::class, 'index']);
$router->post('/admin/categories/store', [AdminCategoryController::class, 'store']);
$router->post('/admin/categories/update', [AdminCategoryController::class, 'update']);
$router->post('/admin/categories/delete', [AdminCategoryController::class, 'delete']);

$router->get('/admin/orders', [AdminOrderController::class, 'index']);
$router->get('/admin/orders/show', [AdminOrderController::class, 'show']);
$router->post('/admin/orders/status', [AdminOrderController::class, 'updateStatus']);
$router->post('/admin/orders/payment/confirm', [AdminOrderController::class, 'confirmPayment']);
$router->post('/admin/orders/payment/reject', [AdminOrderController::class, 'rejectPayment']);
$router->get('/admin/users', [AdminUserController::class, 'index']);
$router->get('/admin/inventory', [AdminInventoryController::class, 'index']);
$router->post('/admin/inventory/store', [AdminInventoryController::class, 'store']);
$router->get('/admin/reviews', [AdminReviewController::class, 'index']);
$router->post('/admin/reviews/update', [AdminReviewController::class, 'update']);
$router->get('/admin/activity-logs', [AdminActivityLogController::class, 'index']);
$router->get('/admin/suppliers', [AdminSupplierController::class, 'index']);
$router->post('/admin/suppliers/store', [AdminSupplierController::class, 'store']);
$router->post('/admin/purchase-orders/store', [AdminSupplierController::class, 'purchase']);
$router->post('/admin/purchase-orders/receive', [AdminSupplierController::class, 'receive']);
$router->get('/admin/warranties', [AdminWarrantyController::class, 'index']);
$router->post('/admin/warranties/store', [AdminWarrantyController::class, 'store']);
$router->get('/admin/banners', [AdminContentController::class, 'banners']);
$router->post('/admin/banners/store', [AdminContentController::class, 'storeBanner']);
$router->post('/admin/banners/delete', [AdminContentController::class, 'deleteBanner']);
$router->get('/admin/service-features', [AdminContentController::class, 'serviceFeatures']);
$router->post('/admin/service-features/store', [AdminContentController::class, 'storeServiceFeature']);
$router->post('/admin/service-features/delete', [AdminContentController::class, 'deleteServiceFeature']);
$router->get('/admin/badges', [AdminContentController::class, 'badges']);
$router->post('/admin/badges/store', [AdminContentController::class, 'storeBadge']);
$router->post('/admin/badges/delete', [AdminContentController::class, 'deleteBadge']);
$router->get('/admin/flash-sales', [AdminContentController::class, 'flashSales']);
$router->post('/admin/flash-sales/store', [AdminContentController::class, 'storeFlashSale']);
$router->post('/admin/flash-sales/delete', [AdminContentController::class, 'deleteFlashSale']);
$router->post('/admin/flash-sales/item/store', [AdminContentController::class, 'storeFlashItem']);
$router->post('/admin/flash-sales/item/delete', [AdminContentController::class, 'deleteFlashItem']);
$router->get('/admin/reports/sales.csv', [AdminReportController::class, 'salesCsv']);
$router->get('/admin/module', [AdminPlaceholderController::class, 'show']);

$router->get('/admin/vouchers', [AdminVoucherController::class, 'index']);
$router->post('/admin/vouchers/store', [AdminVoucherController::class, 'store']);
$router->post('/admin/vouchers/delete', [AdminVoucherController::class, 'delete']);

return $router;
